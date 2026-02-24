<?php

namespace App\Http\Controllers;

use App\Models\Encherissement;
use App\Models\DisposalArticle;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        // if already authenticated, send them to their space
        if (Auth::check()) {
            return redirect()->route('account');
        }
        return view('auth.login');
    }

    /**
     * Handle a login request to the application.
     */
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('account'));
        }

        return back()->withErrors([
            'email' => 'Ces identifiants ne correspondent pas à nos enregistrements.',
        ])->withInput($request->only('email'));
    }

    /**
     * Show registration form.
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Handle registration request.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = \App\Models\User::create([
            'name' => $data['name'],
            'prenom' => $data['prenom'],
            'role_id' => 2,
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('account');
    }

    /**
     * Display the account dashboard for authenticated user.
     */
    public function dashboard()
    {
        $user = Auth::user();
        $offersCount = Encherissement::where('user_id', $user->id)->count();

        return view('auth.dashboard', compact('user', 'offersCount'));
    }

    /**
     * Display the authenticated user's disposal offers.
     */
    public function myOffers()
    {
        $user = Auth::user();

        $offers = Encherissement::with('article')
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->paginate(15);

        return view('auth.offers', compact('user', 'offers'));
    }

    /**
     * Display bidders ranking by article (top 3), restricted to a specific account.
     */
    public function articleRankings()
    {
        $user = Auth::user();

        if (strtolower((string) $user->email) !== 'julius.kouame@rescue.org') {
            abort(403);
        }

        $classements = DisposalArticle::with([
                'lot',
                'encherissements' => function ($query) {
                    $query->orderByDesc('encherisseur_offre')
                          ->orderBy('created_at');
                },
            ])
            ->whereHas('encherissements')
            ->orderByDesc('id')
            ->get()
            ->map(function ($article) {
                return [
                    'article' => $article,
                    'top_encherisseurs' => $article->encherissements->take(3),
                ];
            })
            ->filter(function ($item) {
                return $item['top_encherisseurs']->isNotEmpty();
            })
            ->values();

        return view('auth.article-rankings', compact('user', 'classements'));
    }

    /**
     * Download full bidders ranking by article in CSV format.
     */
    public function downloadArticleRankings()
    {
        $user = Auth::user();

        if (strtolower((string) $user->email) !== 'julius.kouame@rescue.org') {
            abort(403);
        }

        $encherissements = Encherissement::with(['article.lot'])
            ->whereHas('article')
            ->orderBy('disposal_articles_id')
            ->orderByDesc('encherisseur_offre')
            ->orderBy('created_at')
            ->get();

        $filename = 'classements-articles-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($encherissements) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Article',
                'Lot',
                'Rang',
                'Nom',
                'Prenom',
                'Telephone',
                'Offre (FCFA)',
                'Date offre',
            ], ';');

            $currentArticleId = null;
            $rank = 0;

            foreach ($encherissements as $enchere) {
                if ($currentArticleId !== $enchere->disposal_articles_id) {
                    $currentArticleId = $enchere->disposal_articles_id;
                    $rank = 1;
                } else {
                    $rank++;
                }

                fputcsv($handle, [
                    optional($enchere->article)->nom,
                    optional(optional($enchere->article)->lot)->name,
                    $rank,
                    $enchere->encherisseur_nom,
                    $enchere->encherisseur_prenom,
                    $enchere->encherisseur_contact,
                    (float) $enchere->encherisseur_offre,
                    optional($enchere->created_at)->format('d/m/Y H:i'),
                ], ';');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Download top 3 bidders by article as PDF.
     */
    public function downloadArticleRankingsPdf()
    {
        $user = Auth::user();

        if (strtolower((string) $user->email) !== 'julius.kouame@rescue.org') {
            abort(403);
        }

        $classements = DisposalArticle::with([
                'lot',
                'encherissements' => function ($query) {
                    $query->orderByDesc('encherisseur_offre')
                        ->orderBy('created_at');
                },
            ])
            ->whereHas('encherissements')
            ->orderByDesc('id')
            ->get()
            ->map(function ($article) {
                return [
                    'article' => $article,
                    'top_encherisseurs' => $article->encherissements->take(3),
                ];
            })
            ->filter(function ($item) {
                return $item['top_encherisseurs']->isNotEmpty();
            })
            ->values();

        $pdf = Pdf::loadView('auth.article-rankings-pdf', [
            'classements' => $classements,
            'generatedAt' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('classements-articles-top3-' . now()->format('Ymd-His') . '.pdf');
    }

    /**
     * Display documents/information verification checklist.
     */
    public function documents()
    {
        $user = Auth::user();

        $documents = [
            [
                'label' => 'Nom',
                'value' => $user->name,
                'status' => !empty($user->name),
            ],
            [
                'label' => 'Prénom',
                'value' => $user->prenom,
                'status' => !empty($user->prenom),
            ],
            [
                'label' => 'E-mail',
                'value' => $user->email,
                'status' => !empty($user->email),
            ],
            [
                'label' => 'Téléphone',
                'value' => $user->phone,
                'status' => !empty($user->phone),
            ],
            [
                'label' => 'Numéro CNI',
                'value' => $user->cni_number,
                'status' => !empty($user->cni_number),
            ],
        ];

        $missingCount = collect($documents)->where('status', false)->count();

        return view('auth.documents', compact('user', 'documents', 'missingCount'));
    }

    /**
     * Display user alerts screen.
     */
    public function alerts()
    {
        $user = Auth::user();

        $offersCount = Encherissement::where('user_id', $user->id)->count();

        $alerts = [];

        if (empty($user->phone) || empty($user->cni_number)) {
            $alerts[] = [
                'type' => 'warning',
                'title' => 'Profil incomplet',
                'message' => 'Ajoutez votre téléphone et votre numéro CNI pour faciliter la validation de vos offres.',
                'action_label' => 'Compléter mon profil',
                'action_url' => route('profile.edit'),
            ];
        }

        if ($offersCount === 0) {
            $alerts[] = [
                'type' => 'info',
                'title' => 'Aucune offre soumise',
                'message' => 'Vous n\'avez pas encore soumis d\'offre de Disposal.',
                'action_label' => 'Voir les catégories de Disposal',
                'action_url' => route('disposal-categorie.index'),
            ];
        }

        if (empty($alerts)) {
            $alerts[] = [
                'type' => 'success',
                'title' => 'Aucune alerte critique',
                'message' => 'Votre espace est à jour pour le moment.',
                'action_label' => 'Voir mes offres de Disposal',
                'action_url' => route('account.offers'),
            ];
        }

        return view('auth.alerts', compact('user', 'alerts'));
    }

    /**
     * Display daily action plan for user.
     */
    public function dailyActions()
    {
        $user = Auth::user();

        $offersCount = Encherissement::where('user_id', $user->id)->count();

        $actions = [
            [
                'title' => 'Vérifier vos informations personnelles',
                'done' => !empty($user->name) && !empty($user->prenom) && !empty($user->email),
                'cta_label' => 'Modifier mon profil',
                'cta_url' => route('profile.edit'),
            ],
            [
                'title' => 'Compléter vos coordonnées obligatoires',
                'done' => !empty($user->phone) && !empty($user->cni_number),
                'cta_label' => 'Compléter mon profil',
                'cta_url' => route('profile.edit'),
            ],
            [
                'title' => 'Consulter vos offres de Disposal',
                'done' => $offersCount > 0,
                'cta_label' => 'Voir mes offres',
                'cta_url' => route('account.offers'),
            ],
            [
                'title' => 'Explorer de nouveaux articles Disposal',
                'done' => false,
                'cta_label' => 'Voir les catégories',
                'cta_url' => route('disposal-categorie.index'),
            ],
        ];

        return view('auth.actions', compact('user', 'actions'));
    }

    /**
     * Show the form for editing the authenticated user's profile.
     */
    public function showProfileForm()
    {
        $user = Auth::user();
        return view('auth.profile', compact('user'));
    }

    /**
     * Update the authenticated user's profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'phone' => ['required', 'string', 'max:30'],
            'cni_number' => ['nullable', 'string', 'max:100'],
        ]);

        $user->name = $data['name'];
        $user->prenom = $data['prenom'];
        $user->email = $data['email'];
        $user->phone = $data['phone'];
        $user->cni_number = $data['cni_number'] ?? $user->cni_number;

        // profile photo handling removed

        // Password is handled in a separate form (see updatePassword)
        $user->save();

        return back()->with('status', 'Profil mis à jour avec succès.');
    }

    /**
     * Update user's password (separate form).
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (!Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
        }

        $user->password = bcrypt($data['password']);
        $user->save();

        return back()->with('status_password', 'Mot de passe mis à jour avec succès.');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}

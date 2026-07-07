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
    private const ALLOWED_PERSONAL_EMAIL = 'juliuskouame@gmail.com';
    private const BLOCKED_REGISTRATION_EMAILS = [
        'mohamed.kadjo@rescue.org',
        'climbieryanickl.henri@rescue.org',
        'parfait.dion@rescue.org',
        'henribanny.attiey@rescue.org',
        'elvire.yapo@rescue.org',
        'patricecomoe.boa@rescue.org',
        'rodrigue.kamonou@rescue.org',
        'marielionella.ouedraogo@rescue.org',
        'samantha.zouankouan@rescue.org',
        'alexandra.don@rescue.org',
        'henry.fayiah@rescue.org',
        'abraham.kamara@rescue.org',
        'alice.crochet@rescue.org',
        'nina.taka@rescue.org',
        'desire.zongo@rescue.org',
    ];

    private function isAllowedEmail(string $email): bool
    {
        $email = strtolower(trim($email));

        return str_ends_with($email, '@rescue.org')
            || $email === self::ALLOWED_PERSONAL_EMAIL;
    }

    private function isBlockedRegistrationEmail(string $email): bool
    {
        return in_array(strtolower(trim($email)), self::BLOCKED_REGISTRATION_EMAILS, true);
    }

    private function canViewArticleRankings(?string $email): bool
    {
        return in_array(strtolower(trim((string) $email)), [
            'julius.kouame@rescue.org',
            'aichaceline.bamba@rescue.org',
        ], true);
    }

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
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! $this->isAllowedEmail($credentials['email'])) {
            return back()->withErrors([
                'email' => 'La connexion est réservée aux adresses @rescue.org, sauf l’adresse autorisée.',
            ])->withInput($request->only('email'));
        }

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

        if (! $this->isAllowedEmail($data['email'])) {
            return back()->withErrors([
                'email' => 'L’inscription est réservée aux adresses des utilisateurs de IRC.',
            ])->withInput($request->except('password', 'password_confirmation'));
        }

        if ($this->isBlockedRegistrationEmail($data['email'])) {
            return back()->withErrors([
                'email' => 'Cette adresse e-mail n\'est pas autorisée à s\'inscrire.',
            ])->withInput($request->except('password', 'password_confirmation'));
        }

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

        if (! $this->canViewArticleRankings($user->email)) {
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

        if (! $this->canViewArticleRankings($user->email)) {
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

        if (! $this->canViewArticleRankings($user->email)) {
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

        if (empty($user->phone)) {
            $alerts[] = [
                'type' => 'warning',
                'title' => 'Profil incomplet',
                'message' => 'Ajoutez votre téléphone pour faciliter la validation de vos offres.',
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
                'done' => !empty($user->phone),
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
        ]);

        if (! $this->isAllowedEmail($data['email'])) {
            return back()->withErrors([
                'email' => 'L’adresse e-mail doit se terminer par @rescue.org, sauf l’adresse autorisée.',
            ])->withInput();
        }

        $user->name = $data['name'];
        $user->prenom = $data['prenom'];
        $user->email = $data['email'];
        $user->phone = $data['phone'];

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

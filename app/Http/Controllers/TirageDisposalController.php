<?php

namespace App\Http\Controllers;

use App\Models\DisposalArticle;
use App\Models\Staff;
use App\Models\TirageDisposal;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TirageDisposalController extends Controller
{
    private const LOT_IDS = [3, 4, 5, 6];

    public function index(Request $request)
    {
        $this->authorizeAccess();

        $ordreTri = $this->ordreTriFromRequest($request);
        $articlesCount = $this->articlesQuery($ordreTri)->count();
        $staffsCount = Staff::count();
        $results = $this->resultsQuery()->get();
        $drawnArticlesCount = TirageDisposal::whereIn('disposal_article_id', $this->articlesQuery($ordreTri)->select('id'))->count();

        return view('tirage.disposal', [
            'pageTitle' => 'Tirage au sort Disposal',
            'articlesCount' => $articlesCount,
            'staffsCount' => $staffsCount,
            'results' => $results,
            'remainingArticles' => max(0, $articlesCount - $drawnArticlesCount),
            'ordreTri' => $ordreTri,
        ]);
    }

    public function draw(Request $request)
    {
        $this->authorizeAccess();

        try {
            $ordreTri = $this->ordreTriFromRequest($request);

            $drawnCount = DB::transaction(function () use ($ordreTri) {
                $articles = $this->articlesQuery($ordreTri)
                    ->whereNotIn('id', TirageDisposal::select('disposal_article_id'))
                    ->orderBy('disposal_lots_id')
                    ->orderBy('id')
                    ->get();

                if ($articles->isEmpty()) {
                    return 0;
                }

                $staffs = Staff::whereNotIn('id', TirageDisposal::select('staff_id'))
                    ->inRandomOrder()
                    ->limit($articles->count())
                    ->get();

                if ($staffs->isEmpty()) {
                    throw new \RuntimeException('Aucun staff disponible pour effectuer le tirage.');
                }

                $articles = $articles->take($staffs->count())->values();
                $now = now();

                foreach ($articles as $index => $article) {
                    TirageDisposal::create([
                        'disposal_article_id' => $article->id,
                        'staff_id' => $staffs[$index]->id,
                        'drawn_at' => $now,
                    ]);
                }

                return $articles->count();
            });
        } catch (\RuntimeException $exception) {
            return redirect()
                ->route('tirage-disposal.index', $this->ordreTriRedirectParams($request))
                ->withErrors([$exception->getMessage()]);
        }

        if ($drawnCount > 0) {
            $message = $drawnCount . ' attribution(s) effectuee(s) avec succes.';
        } else {
            $message = $ordreTri === null
                ? 'Tous les articles eligibles ont deja ete tires.'
                : 'Tous les articles avec ordre_tri = ' . $ordreTri . ' ont deja ete tires.';
        }

        return redirect()
            ->route('tirage-disposal.index', $this->ordreTriRedirectParams($request))
            ->with('status', $message);
    }

    public function reset(Request $request)
    {
        $this->authorizeAccess();

        TirageDisposal::truncate();

        return redirect()
            ->route('tirage-disposal.index')
            ->with('status', 'Le tirage a ete reinitialise.');
    }

    public function download()
    {
        $this->authorizeAccess();

        $filename = 'liste-tirage-disposal-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');

            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, [
                'N',
                'Lot',
                'Article',
                'No actif',
                'No serie',
                'Matricule',
                'Nom',
                'Prenoms',
                'Date tirage',
            ], ';');

            $lineNumber = 1;

            $this->resultsQuery()->chunk(200, function ($results) use ($handle, &$lineNumber) {
                foreach ($results as $result) {
                    fputcsv($handle, [
                        $lineNumber,
                        optional(optional($result->article)->lot)->name,
                        optional($result->article)->nom,
                        optional($result->article)->numero_actif,
                        optional($result->article)->numero_serie,
                        optional($result->staff)->matricule,
                        optional($result->staff)->nom,
                        optional($result->staff)->prenom,
                        optional($result->drawn_at)->format('d/m/Y H:i'),
                    ], ';');

                    $lineNumber++;
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function downloadPdf()
    {
        $this->authorizeAccess();

        $results = $this->resultsQuery()->get();

        $pdf = Pdf::loadView('tirage.disposal-pdf', [
            'results' => $results,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('liste-tirage-disposal-' . now()->format('Ymd-His') . '.pdf');
    }

    private function resultsQuery()
    {
        return TirageDisposal::with(['staff', 'article.lot'])
            ->join('disposal_articles', 'tirage_disposals.disposal_article_id', '=', 'disposal_articles.id')
            ->orderBy('disposal_articles.disposal_lots_id')
            ->orderBy('disposal_articles.id')
            ->select('tirage_disposals.*');
    }

    private function articlesQuery(?int $ordreTri = null)
    {
        $query = DisposalArticle::whereIn('disposal_lots_id', self::LOT_IDS);

        if ($ordreTri !== null) {
            $query->where('ordre_tri', $ordreTri);
        }

        return $query;
    }

    private function ordreTriFromRequest(Request $request): ?int
    {
        $validated = $request->validate([
            'ordre_tri' => ['nullable', 'integer', 'min:0'],
        ]);

        return isset($validated['ordre_tri']) && $validated['ordre_tri'] !== ''
            ? (int) $validated['ordre_tri']
            : null;
    }

    private function ordreTriRedirectParams(Request $request): array
    {
        $ordreTri = $this->ordreTriFromRequest($request);

        return $ordreTri === null ? [] : ['ordre_tri' => $ordreTri];
    }

    private function authorizeAccess(): void
    {
        if (strtolower((string) Auth::user()->email) !== 'julius.kouame@rescue.org') {
            abort(403);
        }
    }
}

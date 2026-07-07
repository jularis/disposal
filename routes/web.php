<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactsController;
use App\Http\Controllers\PartenairesController;
use App\Http\Controllers\ZonesController;
use App\Http\Controllers\PresentationController;
use App\Http\Controllers\FormationsController;
use App\Http\Controllers\ActualitesController;
use App\Http\Controllers\GaleriesController;
use App\Http\Controllers\OpportuniteController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\RechercheController;
use App\Http\Controllers\OutilsController;
use App\Http\Controllers\EnrollController;
use App\Http\Controllers\EntrepriseenergiesController;
use App\Http\Controllers\CvthequesController;
use App\Http\Controllers\DisposalController;
use App\Http\Controllers\TirageDisposalController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/', [DisposalController::class, 'index'])->name('home');

Route::get('sitemap', [HomeController::class, 'sitemap']);

Route::resource('contacts', ContactsController::class);

Route::get('presentation/partenaires', [PartenairesController::class, 'index']);
Route::get('presentation/zones-dintervention', [ZonesController::class, 'index']);

Route::resource('presentation', PresentationController::class);
Route::resource('formations', FormationsController::class);
Route::resource('actualites', ActualitesController::class);
Route::resource('galeries', GaleriesController::class);
Route::resource('opportunite', OpportuniteController::class);
Route::resource('agenda', AgendaController::class);
Route::resource('recherche', RechercheController::class);
Route::resource('outils', OutilsController::class);

Route::get('enroll/enregistrement', [EnrollController::class, 'enregistrement']);
Route::get('enroll/verifage/{slug}', [EnrollController::class, 'verifage']);
Route::get('enroll/message', [EnrollController::class, 'showMessage']);
Route::resource('enroll', EnrollController::class);

Route::resource('entreprises-energies', EntrepriseenergiesController::class);
Route::resource('cvtheques', CvthequesController::class);

Route::post('encherisseur/postule', [DisposalController::class, 'storeOffre'])
    ->middleware('auth')
    ->name('encherisseur.offre');

Route::get('disposal-categorie/{id}/{slug}', [DisposalController::class, 'detail']);
Route::resource('disposal-categorie', DisposalController::class);

Route::middleware('auth')->group(function () {
    Route::get('tirage-disposal', [TirageDisposalController::class, 'index'])->name('tirage-disposal.index');
    Route::get('tirage-disposal/telecharger', [TirageDisposalController::class, 'download'])->name('tirage-disposal.download');
    Route::get('tirage-disposal/telecharger-pdf', [TirageDisposalController::class, 'downloadPdf'])->name('tirage-disposal.download-pdf');
    Route::post('tirage-disposal', [TirageDisposalController::class, 'draw'])->name('tirage-disposal.draw');
    Route::post('tirage-disposal/reset', [TirageDisposalController::class, 'reset'])->name('tirage-disposal.reset');
});


Route::get('login', [\App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [\App\Http\Controllers\AuthController::class, 'login']);

// registration
Route::get('register', [\App\Http\Controllers\AuthController::class, 'showRegisterForm'])->name('register');
Route::post('register', [\App\Http\Controllers\AuthController::class, 'register']);

// authenticated user area
Route::get('account', [\App\Http\Controllers\AuthController::class, 'dashboard'])
    ->middleware('auth')
    ->name('account');

// profile editing
Route::group(['middleware' => 'auth'], function () {
    Route::get('account/profile', [\App\Http\Controllers\AuthController::class, 'showProfileForm'])->name('profile.edit');
    Route::get('account/offres', [\App\Http\Controllers\AuthController::class, 'myOffers'])->name('account.offers');
    Route::get('account/classements-articles', [\App\Http\Controllers\AuthController::class, 'articleRankings'])->name('account.article-rankings');
    Route::get('account/classements-articles/telecharger', [\App\Http\Controllers\AuthController::class, 'downloadArticleRankings'])->name('account.article-rankings.download');
    Route::get('account/classements-articles/telecharger-pdf', [\App\Http\Controllers\AuthController::class, 'downloadArticleRankingsPdf'])->name('account.article-rankings.download-pdf');
    Route::get('account/documents', [\App\Http\Controllers\AuthController::class, 'documents'])->name('account.documents');
    Route::get('account/alertes', [\App\Http\Controllers\AuthController::class, 'alerts'])->name('account.alerts');
    Route::get('account/actions', [\App\Http\Controllers\AuthController::class, 'dailyActions'])->name('account.actions');
    Route::post('account/profile', [\App\Http\Controllers\AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('account/password', [\App\Http\Controllers\AuthController::class, 'updatePassword'])->name('profile.password');
});

// logout can be triggered via GET or POST for simplicity
Route::get('logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
Route::post('logout', [\App\Http\Controllers\AuthController::class, 'logout']);

Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});

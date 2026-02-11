<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\CmsFrontendController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserApplicationController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ApplicationTrackingController;
use App\Http\Controllers\Client\ApplicationDocumentController;
use App\Http\Controllers\Client\PaymentController;
use App\Http\Controllers\Client\AppointmentController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CenterController;

/*
|--------------------------------------------------------------------------
| ADMIN (Filament / back-office)
|--------------------------------------------------------------------------
*/
Route::middleware(['web', 'auth', 'verified'])
    ->prefix('administrator')
    ->name('admin.')
    ->group(function () {

        Route::get('/reports/applications', [ReportController::class, 'applications'])
            ->name('reports.applications');

        Route::get('/reports/applications/export/{format?}', [ReportController::class, 'exportApplications'])
            ->whereIn('format', ['xlsx', 'csv'])
            ->name('reports.applications.export');
    });

/*
|--------------------------------------------------------------------------
| FRONTEND (Public)
|--------------------------------------------------------------------------
*/
Route::middleware('web')->group(function () {

    // Home & CMS
    Route::get('/', [CmsFrontendController::class, 'home'])->name('front.home');

    Route::get('/page/{slug}', [CmsFrontendController::class, 'page'])->name('front.page');
    Route::get('/article/{slug}', [CmsFrontendController::class, 'article'])->name('front.article');

    // CMS Sections (IMPORTANT: passer $request)
    Route::get('/visa/demande', [CmsFrontendController::class, 'visaRequestForm'])
    ->name('visa.request.create');

    Route::get('/visa/types', function (Request $request, CmsFrontendController $ctrl) {
        return $ctrl->section($request, 'visa-types');
    })->name('front.visa.types');

    Route::get('/visa/types/{type}', function (Request $request, CmsFrontendController $ctrl, string $type) {
        // Pour l’instant on réutilise la section générique, tu adapteras plus tard
        return $ctrl->section($request, 'visa-types');
    })->name('front.visa.types.show');

    Route::get('/visa/preparer', function (Request $request, CmsFrontendController $ctrl) {
        return $ctrl->section($request, 'preparer-dossier');
    })->name('front.visa.preparer');

    Route::get('/appointments/reservation', function (Request $request, CmsFrontendController $ctrl) {
        return $ctrl->section($request, 'prendre-rdv');
    })->name('front.appointments.reservation');

    Route::get('/aide', function (Request $request, CmsFrontendController $ctrl) {
        return $ctrl->section($request, 'aide-faq');
    })->name('front.aide');

    // Centres (si tu as un controller dédié)
    Route::get('/centres', [CenterController::class, 'index'])->name('front.centres');

    /*
    |--------------------------------------------------------------------------
    | SUIVI PUBLIC (IMPORTANT: garder ces noms car ton menu les utilise)
    |--------------------------------------------------------------------------
    */
    Route::get('/applications/suivi', [ApplicationTrackingController::class, 'publicIndex'])
        ->name('front.applications.suivi');

    Route::post('/applications/suivi', [ApplicationTrackingController::class, 'publicTrack'])
        ->name('front.applications.suivi.check');

    /*
    |--------------------------------------------------------------------------
    | API publiques (si tu en as besoin)
    |--------------------------------------------------------------------------
    */
    Route::get('/api/countries', [CountryController::class, 'index'])->name('api.countries');
    Route::get('/api/countries/{country}/visa-types', [CountryController::class, 'visaTypes'])->name('api.countries.visa-types');
});

/*
|--------------------------------------------------------------------------
| CONTACT
|--------------------------------------------------------------------------
*/
Route::middleware('web')->group(function () {
    Route::get('/contact', [ContactController::class, 'showForm'])->name('contact.show');
    Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
});

/*
|--------------------------------------------------------------------------
| AUTH (Mon compte)
|--------------------------------------------------------------------------
*/
Route::middleware('web')->group(function () {

    // Page unique “Mon compte” (form login/register)
    Route::get('/mon-compte', [AccountController::class, 'showAuthForm'])
        ->middleware('guest')
        ->name('account.show');

    // Ces 2 GET évitent tes erreurs "MethodNotAllowed" si quelqu'un tape l'URL
    Route::get('/mon-compte/login', fn () => redirect()->route('account.show'))->name('account.login.form');
    Route::get('/mon-compte/register', fn () => redirect()->route('account.show'))->name('account.register.form');

    // Laravel auth middleware redirige vers route('login')
    Route::get('/login', fn () => redirect()->route('account.show'))->name('login');

    // Actions (POST)
    Route::post('/mon-compte/register', [AccountController::class, 'register'])
        ->middleware('guest')
        ->name('account.register');

    Route::post('/mon-compte/login', [AccountController::class, 'login'])
        ->middleware('guest')
        ->name('account.login');

    Route::post('/logout', [AccountController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');
});

/*
|--------------------------------------------------------------------------
| ESPACE USAGER (protégé)
|--------------------------------------------------------------------------
*/
Route::middleware(['web', 'auth'])
    ->prefix('mon-espace')
    ->name('user.')
    ->group(function () {

        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

        // Liste & détails
        Route::get('/demandes', [UserApplicationController::class, 'index'])->name('applications.index');
        Route::get('/demandes/{application}', [UserApplicationController::class, 'show'])->name('applications.show');

        // Nouvelle demande (AUTH)
        Route::get('/demande/nouvelle', [UserApplicationController::class, 'create'])->name('applications.create');
        Route::post('/demande/nouvelle', [UserApplicationController::class, 'store'])->name('applications.store');

        // Workflow par étapes
        Route::prefix('/demande/{application}')->group(function () {

            Route::get('/etape-1', [UserApplicationController::class, 'step1'])->name('applications.step1');
            Route::post('/etape-1', [UserApplicationController::class, 'updateStep1'])->name('applications.updateStep1');

            // (les autres étapes peuvent rester, mais n'active-les que quand les controllers existent)
            // Route::get('/etape-2', ...);
            // Route::get('/etape-3', ...);
            // Route::get('/etape-4', ...);

            Route::get('/suivi', [ApplicationTrackingController::class, 'show'])->name('applications.tracking');
        });
    });

// /mon-espace -> /mon-espace/dashboard
Route::get('/mon-espace', fn () => redirect()->route('user.dashboard'))->middleware('auth');

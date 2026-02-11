<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\CmsFrontendController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AccountController;

use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserApplicationController;
use App\Http\Controllers\ApplicationTrackingController;

use App\Http\Controllers\CountryController;
use App\Http\Controllers\Front\VisaTypeController;

/*
|--------------------------------------------------------------------------
| ROUTES - VizaFlow (Laravel 12)
|--------------------------------------------------------------------------
| Objectifs:
| - Routes FRONT (public) cohérentes (naming: front.*)
| - Zéro doublon / zéro route écrasée
| - Correction bug: Route [front.centres] not defined
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| 1) FRONTEND (Public)
|--------------------------------------------------------------------------
| - Toutes les routes "pages publiques" ici
| - Naming stable: front.*
| - IMPORTANT: si une view appelle route('front.centres'), elle doit exister.
*/
Route::middleware(['web'])->group(function () {

    // Home
    Route::get('/', [CmsFrontendController::class, 'home'])->name('front.home');

    // Pages / Articles (CMS)
    Route::get('/page/{slug}', [CmsFrontendController::class, 'page'])->name('front.page');
    Route::get('/article/{slug}', [CmsFrontendController::class, 'article'])->name('front.article');
	
	// Centres partenaires (fix : nouvelle route pour matcher le menu)
    Route::get('/centres-partenaires', [CmsFrontendController::class, 'centresPartenaires'])->name('front.centres-partenaires');

    // Autres routes existantes...
    Route::get('/centres', [CmsFrontendController::class, 'centres'])->name('front.centres'); // Garde si besoin

    // Demande de visa (landing / formulaire)
    Route::get('/visa/demande', [CmsFrontendController::class, 'visaRequestForm'])
        ->name('front.visa.demande');

    /*
    |--------------------------------------------------------------------------
    | Visa Types (pages WOW)
    |--------------------------------------------------------------------------
    */
    Route::get('/visa/types/{type}', [VisaTypeController::class, 'show'])
        ->whereIn('type', ['court-sejour', 'long-sejour', 'famille'])
        ->name('front.visa.types.show');

    // Optionnel: page index listant tous les types
    Route::get('/visa/types', function (Request $request) {
        return app(CmsFrontendController::class)->section($request, 'visa-types');
    })->name('front.visa.types');

    /*
    |--------------------------------------------------------------------------
    | Sections CMS (contenu DB, même template)
    |--------------------------------------------------------------------------
    */
    Route::get('/visa/preparer', [CmsFrontendController::class, 'section'])
        ->name('front.visa.preparer')
        ->defaults('slug', 'preparer-dossier');

    Route::get('/appointments/reservation', [CmsFrontendController::class, 'section'])
        ->name('front.appointments.reservation')
        ->defaults('slug', 'prendre-rdv');

    /*Route::get('/applications/suivi', [CmsFrontendController::class, 'section'])
        ->name('front.applications.suivi')
        ->defaults('slug', 'suivi');*/
		
	// Suivi public
	Route::get('/applications/suivi', [ApplicationTrackingController::class, 'publicIndex'])->name('front.applications.suivi');
	Route::post('/applications/suivi', [ApplicationTrackingController::class, 'publicTrack'])->name('front.applications.suivi.check');

    // ✅ FIX BUG (route utilisée par les menus / frontend.blade.php)
    Route::get('/centres-partenaires', [CmsFrontendController::class, 'section'])
        ->name('front.centres')
        ->defaults('slug', 'centres-partenaires');

    /*
    |--------------------------------------------------------------------------
    | Aide (FAQ)
    |--------------------------------------------------------------------------
    */
    Route::get('/aide', fn () => view('front.help'))->name('front.aide');

    /*
    |--------------------------------------------------------------------------
    | API utilitaires (AJAX)
    |--------------------------------------------------------------------------
    */
    Route::get('/api/countries', [CountryController::class, 'index'])->name('api.countries');
    Route::get('/api/countries/{country_id}/visa-types', [CountryController::class, 'visaTypes'])
        ->name('api.countries.visa-types');
});


/*
|--------------------------------------------------------------------------
| 2) CONTACT
|--------------------------------------------------------------------------
*/
Route::middleware(['web'])->group(function () {
    Route::get('/contact', [ContactController::class, 'showForm'])->name('contact.show');
    Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
});


/*
|--------------------------------------------------------------------------
| 3) AUTH (Mon compte)
|--------------------------------------------------------------------------
*/
Route::middleware(['web'])->group(function () {

    Route::get('/mon-compte', [AccountController::class, 'showAuthForm'])
        ->middleware('guest')
        ->name('account.show');

    Route::get('/mon-compte/login', fn () => redirect()->route('account.show'))->name('account.login.form');
    Route::get('/mon-compte/register', fn () => redirect()->route('account.show'))->name('account.register.form');

    // compat
    Route::get('/login', fn () => redirect()->route('account.show'))->name('login');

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
| 4) ESPACE USAGER (Protégé)
|--------------------------------------------------------------------------
*/
Route::middleware(['web', 'auth'])
    ->prefix('mon-espace')
    ->name('user.')
    ->group(function () {

        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

        // Dossiers
        Route::get('/demandes', [UserApplicationController::class, 'index'])->name('applications.index');
        Route::get('/demandes/{application}', [UserApplicationController::class, 'show'])->name('applications.show');

        // Nouvelle demande
        Route::get('/demande/nouvelle', [UserApplicationController::class, 'create'])->name('applications.create');
        Route::post('/demande/nouvelle', [UserApplicationController::class, 'store'])->name('applications.store');

        /*
        | Wizard (TLSContact-like)
        */
        Route::get('/demande/{application}/formulaire', [UserApplicationController::class, 'wizard'])
            ->name('applications.wizard');

        Route::put('/demande/{application}/formulaire', [UserApplicationController::class, 'updateWizard'])
            ->name('applications.wizard.update');

        Route::post('/demande/{application}/formulaire/autosave', [UserApplicationController::class, 'autosaveWizard'])
            ->name('applications.wizard.autosave');

        /*
        | Compat: anciennes routes step1..step5
        */
        Route::get('/demande/{application}/etape-1', fn ($application) =>
            redirect()->route('user.applications.wizard', ['application' => $application, 'step' => 1])
        )->name('applications.step1');

        Route::get('/demande/{application}/etape-2', fn ($application) =>
            redirect()->route('user.applications.wizard', ['application' => $application, 'step' => 2])
        )->name('applications.step2');

        Route::get('/demande/{application}/etape-3', fn ($application) =>
            redirect()->route('user.applications.wizard', ['application' => $application, 'step' => 3])
        )->name('applications.step3');

        Route::get('/demande/{application}/etape-4', fn ($application) =>
            redirect()->route('user.applications.wizard', ['application' => $application, 'step' => 4])
        )->name('applications.step4');

        Route::get('/demande/{application}/etape-5', fn ($application) =>
            redirect()->route('user.applications.wizard', ['application' => $application, 'step' => 5])
        )->name('applications.step5');

        // Suivi interne
        Route::get('/demande/{application}/suivi', [ApplicationTrackingController::class, 'show'])
            ->name('applications.tracking');
    });

// Convenience redirect
Route::get('/mon-espace', fn () => redirect()->route('user.dashboard'))->middleware('auth');


/*
|--------------------------------------------------------------------------
| ✅ A exécuter après modification
|--------------------------------------------------------------------------
| php artisan route:clear
| php artisan cache:clear
| php artisan config:clear
|
| Vérifie:
| php artisan route:list | find "front.centres"
|--------------------------------------------------------------------------
*/
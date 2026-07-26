<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\PortController;
use App\Http\Controllers\PortLocationController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShipmentPlanningController;

// ── Root ────────────────────────────────────────────────────────────────
Route::get('/', fn () => redirect('/login'));

// ── Language Switcher (no auth required) ────────────────────────────────
Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

// ── Guest-only: login & register ────────────────────────────────────────
Route::middleware(['guest'])->group(function () {
    Route::get('/login',    [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->name('register.store');
});

// Logout (needs auth)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ── User Dashboard — auth only (ensure_user disabled until admin sprint) ────
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/country-data', [DashboardController::class, 'countryData'])->name('dashboard.country-data');
    Route::get('/dashboard/country-risk/{countryId}', [DashboardController::class, 'countryRisk'])->name('dashboard.country-risk');

    // Countries — read-only intelligence
    Route::get('/countries', [CountryController::class, 'index'])->name('countries.index');
    Route::get('/countries/{country}', [CountryController::class, 'show'])->name('countries.show');

    // Ports — read-only intelligence
    Route::get('/ports', [PortController::class, 'index'])->name('ports.index');
    Route::get('/ports/by-country/{countryId}', [PortController::class, 'byCountry'])->name('ports.by-country');
    Route::get('/ports/{port}', [PortController::class, 'show'])->name('ports.show');
    Route::get('/port-locations', [PortLocationController::class, 'index'])->name('port-location.index');

    // Shipments — read-only + planning
    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])->name('shipments.show');
    Route::get('/shipments/plan/ports/{countryId}', [ShipmentPlanningController::class, 'portsByCountry'])->name('shipments.plan.ports');
    Route::post('/shipments/plan/generate', [ShipmentPlanningController::class, 'plan'])->name('shipments.plan.generate');

    // Weather Monitoring
    Route::get('/weather', [WeatherController::class, 'index'])->name('weather.index');

    // Currency Impact + Comparison
    Route::get('/currency', [CurrencyController::class, 'index'])->name('currency.index');
    Route::get('/currency/compare', [CurrencyController::class, 'compare'])->name('currency.compare');
    Route::post('/currency/compare', [CurrencyController::class, 'doCompare'])->name('currency.do-compare');

    // News Intelligence
    Route::get('/news', [NewsController::class, 'index'])->name('news.index');
    Route::post('/news/sync', [NewsController::class, 'sync'])->name('news.sync');

    // Analysis Articles (User)
    Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

    // Country Comparison
    Route::get('/country-comparison', [\App\Http\Controllers\CountryComparisonController::class, 'index'])->name('country-comparison.index');
    Route::get('/country-comparison/data', [\App\Http\Controllers\CountryComparisonController::class, 'data'])->name('country-comparison.data');

    // Favorite Monitoring
    Route::get('/favorite-monitoring', [\App\Http\Controllers\FavoriteMonitoringController::class, 'index'])->name('favorite-monitoring.index');
    Route::get('/favorite-monitoring/status', [\App\Http\Controllers\FavoriteMonitoringController::class, 'status'])->name('favorite-monitoring.status');
    Route::post('/favorite-monitoring', [\App\Http\Controllers\FavoriteMonitoringController::class, 'store'])->name('favorite-monitoring.store');
    Route::post('/favorite-monitoring/dashboard', [\App\Http\Controllers\FavoriteMonitoringController::class, 'storeFromDashboard'])->name('favorite-monitoring.store-dashboard');
    Route::delete('/favorite-monitoring/{country}', [\App\Http\Controllers\FavoriteMonitoringController::class, 'destroy'])->name('favorite-monitoring.destroy');
});

// ── Admin routes ────────────────────────────────────────────────────────
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // User Management
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->except(['show']);

    // Port Management
    Route::resource('ports', \App\Http\Controllers\Admin\PortController::class)->except(['show']);

    // Analysis Articles
    Route::resource('articles', \App\Http\Controllers\Admin\ArticleController::class)->except(['show']);
});
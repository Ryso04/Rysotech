<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\QuoteRequestController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\SitemapController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/a-propos', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/portfolio/{slug}', [PageController::class, 'project'])->name('project');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::get('/devis', [QuoteController::class, 'create'])->name('quote');
Route::post('/devis', [QuoteController::class, 'store'])->middleware('throttle:5,1')->name('quote.store');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Administration
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('services', ServiceController::class)->except('show');
        Route::patch('services/{service}/toggle', [ServiceController::class, 'toggle'])->name('services.toggle');
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('projects', ProjectController::class)->except('show');
        Route::patch('projects/{project}/toggle', [ProjectController::class, 'toggle'])->name('projects.toggle');
        Route::resource('messages', MessageController::class)->only(['index', 'show', 'destroy']);
        Route::patch('messages/{message}/read', [MessageController::class, 'toggleRead'])->name('messages.read');
        Route::resource('quote-requests', QuoteRequestController::class)->only(['index', 'show']);
        Route::patch('quote-requests/{quote_request}/status', [QuoteRequestController::class, 'updateStatus'])->name('quote-requests.status');
        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    });

    if (app()->isLocal()) {
    Route::get('/apercu-email/message', fn () => new \App\Mail\NewMessageNotification(\App\Models\Message::latest()->firstOrFail()));
    Route::get('/apercu-email/devis', fn () => new \App\Mail\NewQuoteNotification(\App\Models\QuoteRequest::latest()->firstOrFail()));
}
});
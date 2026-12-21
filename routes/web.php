<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ListingController as AdminListingController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Area pubblica
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/annunci', [ListingController::class, 'index'])->name('listings.index');
Route::get('/annunci/{listing}', [ListingController::class, 'show'])->name('listings.show');
Route::get('/venditore/{user}', [PublicProfileController::class, 'show'])->name('sellers.show');

Route::get('/chi-siamo', [PageController::class, 'about'])->name('pages.about');
Route::get('/come-funziona', [PageController::class, 'how'])->name('pages.how');
Route::get('/comprare-in-sicurezza', [PageController::class, 'safety'])->name('pages.safety');
Route::get('/contatti', [PageController::class, 'contact'])->name('pages.contact');

/*
|--------------------------------------------------------------------------
| Autenticazione
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/accedi', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/accedi', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/registrati', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/registrati', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::post('/esci', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Area utente autenticato
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Annunci
    Route::get('/pubblica', [ListingController::class, 'create'])->name('listings.create');
    Route::post('/annunci', [ListingController::class, 'store'])->name('listings.store');
    Route::get('/i-miei-annunci', [ListingController::class, 'mine'])->name('listings.mine');
    Route::get('/annunci/{listing}/modifica', [ListingController::class, 'edit'])->name('listings.edit');
    Route::put('/annunci/{listing}', [ListingController::class, 'update'])->name('listings.update');
    Route::delete('/annunci/{listing}', [ListingController::class, 'destroy'])->name('listings.destroy');
    Route::patch('/annunci/{listing}/stato', [ListingController::class, 'status'])->name('listings.status');
    Route::patch('/annunci/{listing}/vetrina', [ListingController::class, 'feature'])->name('listings.feature');
    Route::delete('/annunci/{listing}/immagini/{image}', [ListingController::class, 'destroyImage'])->name('listings.images.destroy');

    // Preferiti
    Route::get('/preferiti', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/annunci/{listing}/preferito', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // Messaggi
    Route::get('/messaggi', [ConversationController::class, 'index'])->name('conversations.index');
    Route::post('/annunci/{listing}/contatta', [ConversationController::class, 'start'])->name('conversations.start');
    Route::get('/messaggi/{conversation}', [ConversationController::class, 'show'])->name('conversations.show');
    Route::post('/messaggi/{conversation}', [ConversationController::class, 'reply'])->name('conversations.reply');

    // Profilo e impostazioni
    Route::get('/profilo', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profilo', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profilo/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Notifiche
    Route::get('/notifiche', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifiche/letto-tutte', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::post('/notifiche/{id}/letta', [NotificationController::class, 'read'])->name('notifications.read');

    // Segnalazioni e recensioni
    Route::post('/annunci/{listing}/segnala', [ReportController::class, 'store'])->name('reports.store');
    Route::post('/venditore/{user}/recensione', [ReviewController::class, 'store'])->name('reviews.store');
});

/*
|--------------------------------------------------------------------------
| Area amministratore
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'active', 'admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/annunci', [AdminListingController::class, 'index'])->name('listings.index');
    Route::patch('/annunci/{listing}/stato', [AdminListingController::class, 'updateStatus'])->name('listings.status');
    Route::patch('/annunci/{listing}/vetrina', [AdminListingController::class, 'toggleFeatured'])->name('listings.feature');
    Route::delete('/annunci/{listing}', [AdminListingController::class, 'destroy'])->name('listings.destroy');

    Route::get('/utenti', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/utenti/{user}/admin', [AdminUserController::class, 'toggleAdmin'])->name('users.admin');
    Route::patch('/utenti/{user}/blocco', [AdminUserController::class, 'toggleBlock'])->name('users.block');
    Route::delete('/utenti/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('/categorie', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categorie', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categorie/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categorie/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/segnalazioni', [AdminReportController::class, 'index'])->name('reports.index');
    Route::patch('/segnalazioni/{report}', [AdminReportController::class, 'update'])->name('reports.update');
    Route::delete('/segnalazioni/{report}', [AdminReportController::class, 'destroy'])->name('reports.destroy');

    Route::get('/recensioni', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/recensioni/{review}/visibilita', [AdminReviewController::class, 'toggleVisibility'])->name('reviews.visibility');
    Route::delete('/recensioni/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::get('/messaggi', [AdminMessageController::class, 'index'])->name('messages.index');
});

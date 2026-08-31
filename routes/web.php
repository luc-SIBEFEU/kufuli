<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ClientController as AdminClientController;
use App\Http\Controllers\Client\ProfileController;
use App\Http\Controllers\Client\OrderController as ClientOrderController;
use App\Http\Controllers\Client\PaymentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques (visiteurs)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/a-propos', [HomeController::class, 'about'])->name('about');

Route::get('/actualites', [EventController::class, 'index'])->name('events.index');
Route::get('/actualites/{event}', [EventController::class, 'show'])->name('events.show');

Route::get('/produits', [ProductController::class, 'index'])->name('products.index');
Route::get('/produits/{product}', [ProductController::class, 'show'])->name('products.show');
Route::post('/produits/{product}/commentaires', [ProductController::class, 'storeComment'])->name('products.comments.store');

/*
|--------------------------------------------------------------------------
| Panier (session, accessible aux visiteurs comme aux clients connectés)
|--------------------------------------------------------------------------
*/
Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
Route::post('/panier/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/panier/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/panier/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/panier', [CartController::class, 'clear'])->name('cart.clear');

/*
|--------------------------------------------------------------------------
| Authentification
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login']);
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register']);
});
Route::post('/deconnexion', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Vérification d'adresse email (auth requis, mais pas encore "verified")
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/verification-email', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/verification-email/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware('signed')->name('verification.verify');
    Route::post('/verification-email/renvoyer', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')->name('verification.resend');
});

/*
|--------------------------------------------------------------------------
| Espace client (auth + email vérifié + statut actif requis)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'active.client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/commandes', [ClientOrderController::class, 'index'])->name('orders.index');
    Route::get('/commandes/nouvelle', [ClientOrderController::class, 'create'])->name('orders.create');
    Route::post('/commandes', [ClientOrderController::class, 'store'])->name('orders.store');
    Route::get('/commandes/{order}', [ClientOrderController::class, 'show'])->name('orders.show');
    Route::patch('/commandes/{order}/archiver', [ClientOrderController::class, 'archive'])->name('orders.archive');
    Route::patch('/commandes/{order}/desarchiver', [ClientOrderController::class, 'unarchive'])->name('orders.unarchive');

    Route::get('/commandes/{order}/payer', [PaymentController::class, 'show'])->name('orders.pay');
    Route::post('/commandes/{order}/payer', [PaymentController::class, 'initiate'])->name('orders.pay.submit');

    Route::get('/commandes/{order}/payer/verifier', [PaymentController::class, 'checkStatus'])->name('orders.pay.check');
});

// Webhook Aangaraa Pay (hors auth, appelé par le serveur de paiement)
Route::post('/commandes/{order}/payment/callback', [PaymentController::class, 'callback'])->name('client.orders.payment.callback');

/*
|--------------------------------------------------------------------------
| Back-office Admin (auth + rôle admin requis)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'is.admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('produits', AdminProductController::class)->parameters(['produits' => 'product'])->except(['show'])->names([
        'index' => 'products.index', 'create' => 'products.create', 'store' => 'products.store',
        'edit' => 'products.edit', 'update' => 'products.update', 'destroy' => 'products.destroy',
    ]);

    Route::resource('evenements', AdminEventController::class)->parameters(['evenements' => 'event'])->except(['show'])->names([
        'index' => 'events.index', 'create' => 'events.create', 'store' => 'events.store',
        'edit' => 'events.edit', 'update' => 'events.update', 'destroy' => 'events.destroy',
    ]);

    Route::get('/commentaires', [AdminCommentController::class, 'index'])->name('comments.index');
    Route::delete('/commentaires/{comment}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');
    Route::patch('/commentaires/{comment}/toggle', [AdminCommentController::class, 'toggle'])->name('comments.toggle');

    Route::get('/commandes', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/commandes/{order}/statut', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

    Route::get('/clients', [AdminClientController::class, 'index'])->name('clients.index');
    Route::patch('/clients/{client}/toggle-suspension', [AdminClientController::class, 'toggleSuspend'])->name('clients.toggleSuspend');
});

<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/boutique', [ShopController::class, 'index'])->name('shop');
Route::get('/products', [ShopController::class, 'index'])->name('products.index');
Route::get('/contact', [ContactController::class, 'contact'])->name('contact');
Route::get('/about', [AboutController::class, 'about'])->name('about');

Route::get('/dashboard', [UserController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Routes pour les catégories
    Route::get('/addcategory', [AdminController::class, 'addCategory'])->name('admin.addcategory');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::get('/categories/{id}/edit', [AdminController::class, 'editCategory']);
    Route::put('/categories/{id}', [AdminController::class, 'updateCategory']);
    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory']);
    Route::post('/categories/reset-ids', [AdminController::class, 'resetIds']);

    // Routes pour les produits
    Route::get('/addproduct', [ProductController::class, 'addproduct'])->name('admin.addproduct');
    Route::post('/addproduct', [ProductController::class, 'store'])->name('admin.addproduct.store');
    Route::get('/admin/products/{id}/edit', [ProductController::class, 'edit'])->name('admin.edit');
    Route::put('/admin/products/{id}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/admin/products/{id}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

    Route::get('/panier', [PanierController::class, 'panier'])->name('user.panier');
    
    // CORRECTION : Une seule route pour mes-commandes
    Route::get('/mes-commandes', [OrderController::class, 'mesCommandes'])->name('mes-commandes');
    
    // Passer une commande (AJAX)
    Route::post('/order/passer', [OrderController::class, 'passerCommande'])->name('order.passer');

    Route::get('/admin/commandes', [OrderController::class, 'index'])->name('admin.commandes');

Route::get('/admin/clients', [UserController::class, 'list'])->name('admin.clients');
Route::delete('/admin/clients/{id}', [UserController::class, 'destroy'])->name('admin.clients.destroy');
Route::get('/admin/clients/{id}', [UserController::class, 'show'])->name('admin.clients.show');
Route::get('/admin/clients/{id}/edit', [UserController::class, 'edit'])->name('admin.clients.edit');
Route::put('/admin/clients/{id}', [UserController::class, 'update'])->name('admin.clients.update');
});

require __DIR__.'/auth.php';
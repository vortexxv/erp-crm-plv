<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('products', \App\Http\Controllers\ProductController::class);
    Route::resource('clients', \App\Http\Controllers\ClientController::class);
    Route::resource('quotations', \App\Http\Controllers\QuotationController::class);
    Route::resource('sales_orders', \App\Http\Controllers\SalesOrderController::class);
    Route::resource('manufacturing_orders', \App\Http\Controllers\ManufacturingOrderController::class);
    Route::post('/manufacturing_orders/{id}/consumption', [\App\Http\Controllers\ManufacturingOrderController::class, 'logConsumption'])->name('manufacturing_orders.consumption');
    Route::resource('stock', \App\Http\Controllers\StockMoveController::class);
    Route::resource('invoices', \App\Http\Controllers\InvoiceController::class);
    Route::get('/invoices/{invoice}/download', [\App\Http\Controllers\InvoiceController::class, 'download'])->name('invoices.download');
    Route::resource('document_templates', \App\Http\Controllers\DocumentTemplateController::class);
    Route::resource('petty_cash_accounts', \App\Http\Controllers\PettyCashAccountController::class);
    Route::resource('petty_cash', \App\Http\Controllers\PettyCashController::class);
    Route::resource('interventions', \App\Http\Controllers\InterventionController::class);
});

Route::get('/language/{locale}', [\App\Http\Controllers\LanguageController::class, 'switch'])->name('language.switch');

require __DIR__ . '/auth.php';

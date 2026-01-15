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
    Route::get('/quotations/{quotation}/download', [\App\Http\Controllers\QuotationController::class, 'download'])->name('quotations.download');
    Route::resource('sales_orders', \App\Http\Controllers\SalesOrderController::class);
    Route::get('/sales_orders/{order}/download', [\App\Http\Controllers\SalesOrderController::class, 'download'])->name('sales_orders.download');
    Route::get('/production/agent', [\App\Http\Controllers\ManufacturingOrderController::class, 'agentDashboard'])->name('manufacturing_orders.agent');
    Route::post('/production/agent/consumption', [\App\Http\Controllers\ManufacturingOrderController::class, 'storeAgentConsumption'])->name('manufacturing_orders.agent.store');
    Route::resource('manufacturing_orders', \App\Http\Controllers\ManufacturingOrderController::class);
    Route::post('/manufacturing_orders/{id}/consumption', [\App\Http\Controllers\ManufacturingOrderController::class, 'logConsumption'])->name('manufacturing_orders.consumption');
    Route::post('/manufacturing_orders/{id}/expense', [\App\Http\Controllers\ManufacturingOrderController::class, 'storeExpense'])->name('manufacturing_orders.storeExpense');
    Route::resource('stock', \App\Http\Controllers\StockMoveController::class);
    Route::get('/stock/{id}/download', [\App\Http\Controllers\StockMoveController::class, 'downloadPdf'])->name('stock.download');
    Route::resource('invoices', \App\Http\Controllers\InvoiceController::class);
    Route::get('/invoices/{invoice}/download', [\App\Http\Controllers\InvoiceController::class, 'download'])->name('invoices.download');
    Route::post('document_templates/preview', [\App\Http\Controllers\DocumentTemplateController::class, 'preview'])->name('document_templates.preview');
    Route::resource('document_templates', \App\Http\Controllers\DocumentTemplateController::class);
    Route::resource('petty_cash_accounts', \App\Http\Controllers\PettyCashAccountController::class);
    Route::resource('petty_cash', \App\Http\Controllers\PettyCashController::class);
    Route::resource('interventions', \App\Http\Controllers\InterventionController::class);

    // Suppliers and Purchases
    Route::resource('suppliers', \App\Http\Controllers\SupplierController::class);
    Route::resource('purchases', \App\Http\Controllers\PurchaseController::class);
    Route::post('/purchases/{purchase}/payment', [\App\Http\Controllers\PurchaseController::class, 'recordPayment'])->name('purchases.payment');

    // Debt Management Dashboard
    Route::get('/debts', [\App\Http\Controllers\DebtController::class, 'index'])->name('debts.index');
    Route::get('/debts/client/{client}', [\App\Http\Controllers\DebtController::class, 'clientHistory'])->name('debts.client');
    Route::get('/debts/supplier/{supplier}', [\App\Http\Controllers\DebtController::class, 'supplierHistory'])->name('debts.supplier');
    Route::get('/debts/client/{client}/download', [\App\Http\Controllers\DebtController::class, 'downloadClientStatement'])->name('debts.client.download');
    Route::get('/debts/supplier/{supplier}/download', [\App\Http\Controllers\DebtController::class, 'downloadSupplierStatement'])->name('debts.supplier.download');

    // Admin Routes for User Management
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('settings', [\App\Http\Controllers\UserManagementController::class, 'settings'])->name('settings');
        Route::post('settings/company', [\App\Http\Controllers\UserManagementController::class, 'updateCompanySettings'])->name('settings.updateCompany');
        Route::resource('users', \App\Http\Controllers\UserManagementController::class);
        Route::get('roles', [\App\Http\Controllers\UserManagementController::class, 'roles'])->name('roles.index');
        Route::post('roles', [\App\Http\Controllers\UserManagementController::class, 'storeRole'])->name('roles.store');
        Route::put('roles/{role}', [\App\Http\Controllers\UserManagementController::class, 'updateRole'])->name('roles.update');
        Route::delete('roles/{role}', [\App\Http\Controllers\UserManagementController::class, 'destroyRole'])->name('roles.destroy');
    });
});

Route::get('/language/{locale}', [\App\Http\Controllers\LanguageController::class, 'switch'])->name('language.switch');

require __DIR__ . '/auth.php';

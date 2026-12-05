<?php

use App\Http\Controllers\{AjaxController, CategoryController, ClientController, DashboardController, InvoiceController, MaterialController, OrderController, PaymentController, PesapalController, ProductController, ReportController, UserController};
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

// Pesapal calls these itself, so no login required; both only read the status from Pesapal and settle it once.
Route::get('pesapal/callback', [PesapalController::class, 'callback'])->name('pesapal.callback');
Route::get('pesapal/ipn', [PesapalController::class, 'ipn'])->name('pesapal.ipn');

$only = fn (string $roles) => EnsureRole::class.':'.$roles;

Route::middleware('auth')->group(function () use ($only) {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    // Admin only: staff, catalogue, stock
    Route::middleware($only('admin'))->group(function () {
        Route::resource('users', UserController::class)->except('show');
        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('products', ProductController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('materials', MaterialController::class)->only(['index', 'store', 'update', 'destroy']);
    });

    // Admin + sales: clients, order entry, scheduling, AJAX availability check
    Route::middleware($only('admin,sales'))->group(function () {
        Route::resource('clients', ClientController::class)->except('show');
        Route::get('workload', [OrderController::class, 'workload'])->name('workload');
        Route::get('orders/create', [OrderController::class, 'create'])->name('orders.create');
        Route::post('orders', [OrderController::class, 'store'])->name('orders.store');
        Route::get('orders/{order}/edit', [OrderController::class, 'edit'])->name('orders.edit');
        Route::put('orders/{order}', [OrderController::class, 'update'])->name('orders.update');
        Route::get('ajax/availability', [AjaxController::class, 'availability'])->name('ajax.availability');
    });

    // Orders: every role, scoped to what they may see (Order::scopeVisibleTo)
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('revisions/{revision}/download', [OrderController::class, 'download'])->name('revisions.download');
    Route::patch('orders/{order}/status', [OrderController::class, 'status'])->middleware($only('admin,sales,designer,craftsman'))->name('orders.status');
    Route::post('orders/{order}/revisions', [OrderController::class, 'revise'])->middleware($only('admin,sales,designer'))->name('orders.revise');

    // Billing
    Route::middleware($only('admin,accountant,client'))->group(function () {
        Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
        Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');
        Route::get('payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
        Route::post('invoices/{invoice}/pay', [PesapalController::class, 'pay'])->name('pesapal.pay');
        Route::get('online-payments/{onlinePayment}/check', [PesapalController::class, 'check'])->name('pesapal.check');
    });
    Route::middleware($only('admin,accountant'))->group(function () {
        Route::post('orders/{order}/invoice', [InvoiceController::class, 'store'])->name('invoices.store');
        Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::post('invoices/{invoice}/payments', [PaymentController::class, 'store'])->name('payments.store');
    });

    // Reports
    Route::middleware($only('admin,sales,accountant'))->group(function () {
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/{type}/{format}', [ReportController::class, 'export'])
            ->whereIn('type', ['daily-sales', 'pipeline', 'unpaid'])
            ->whereIn('format', ['html', 'pdf', 'csv'])
            ->name('reports.export');
    });
});

require __DIR__.'/auth.php';

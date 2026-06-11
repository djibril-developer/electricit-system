<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MeterController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Customers
    Route::resource('customers', CustomerController::class);

    // Customer Notification Settings
    Route::get('/customers/{customer}/notifications', [NotificationController::class, 'settings'])->name('customers.notifications.settings');
    Route::put('/customers/{customer}/notifications', [NotificationController::class, 'updateSettings'])->name('customers.notifications.update');

    // Meters
    Route::get('/meters', [MeterController::class, 'index'])->name('meters.index');
    Route::get('/meters/create', [MeterController::class, 'create'])->name('meters.create');
    Route::post('/meters', [MeterController::class, 'store'])->name('meters.store');
    Route::get('/meters/customer-info/{customer}', [MeterController::class, 'getCustomerInfo'])->name('meters.customer-info');

    // Bills
    Route::get('/bills', [BillController::class, 'index'])->name('bills.index');
    Route::get('/bills/create', [BillController::class, 'create'])->name('bills.create');
    Route::post('/bills', [BillController::class, 'store'])->name('bills.store');
    Route::get('/bills/{bill}', [BillController::class, 'show'])->name('bills.show');
    Route::get('/bills/customer-info/{customer}', [BillController::class, 'getCustomerMeterInfo'])->name('bills.customer-info');

    // Invoice PDF & Print
    Route::get('/bills/{bill}/pdf', [InvoiceController::class, 'pdf'])->name('bills.pdf');
    Route::get('/bills/{bill}/print', [InvoiceController::class, 'print'])->name('bills.print');

    // Bill Reminders
    Route::post('/bills/{bill}/send-reminder', [NotificationController::class, 'sendBillReminder'])->name('bills.send-reminder');

    // Payments
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/payments/bill-info/{bill}', [PaymentController::class, 'getBillInfo'])->name('payments.bill-info');

    // Reports
    Route::get('/reports/revenue', [ReportController::class, 'revenue'])->name('reports.revenue');
    Route::get('/reports/billing', [ReportController::class, 'billing'])->name('reports.billing');
    Route::get('/reports/payments', [ReportController::class, 'payments'])->name('reports.payments');

    // Notifications History
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');

    // Settings (admin only)
    Route::middleware('admin')->group(function () {
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });
});

require __DIR__.'/auth.php';

<?php

use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PackageDepartureController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InboxController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PackageRecommendationController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\Admin\RequirementController;
use App\Http\Controllers\Admin\PackageOrderController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\ManasikController;
use App\Http\Controllers\NotificationResponseController;
use Illuminate\Support\Facades\Route;

// Arahkan pengunjung langsung ke halaman login.
Route::redirect('/', '/login');

Route::get('/dashboard', DashboardController::class)
    ->middleware('auth')
    ->name('dashboard');

Route::view('/panduan-doa-umroh', 'umrah-prayers')
    ->middleware('auth')
    ->name('umrah-prayers');

Route::middleware('auth')->get('/jamaah/paket', \App\Http\Controllers\PackageBrowseController::class)->name('packages.browse');
Route::middleware('auth')->get('/jamaah/pendaftaran', [OrderController::class, 'index'])->name('orders.index');
Route::middleware('auth')->group(function () {
    Route::get('/kotak-masuk', [InboxController::class, 'index'])->name('inbox.index');
    Route::get('/kotak-masuk/feed', [InboxController::class, 'feed'])->name('inbox.feed');
    Route::get('/kotak-masuk/{notification}/buka', [InboxController::class, 'open'])->name('inbox.open');
    Route::post('/kotak-masuk/baca-semua', [InboxController::class, 'readAll'])->name('inbox.read-all');
    Route::get('/jamaah/rekomendasi-paket', [PackageRecommendationController::class, 'index'])->name('packages.recommendations');
    Route::get('/jamaah/paket/{package}/daftar', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/jamaah/paket/{package}/daftar', [OrderController::class, 'store'])->name('orders.store');
    Route::post('/push-subscriptions', [PushSubscriptionController::class, 'store'])->name('push-subscriptions.store');
    Route::delete('/push-subscriptions', [PushSubscriptionController::class, 'destroy'])->name('push-subscriptions.destroy');
    Route::get('/notifikasi/{notification}/konfirmasi', [NotificationResponseController::class, 'confirm'])->name('notifications.confirm');
    Route::post('/notifikasi/{notification}/konfirmasi', [NotificationResponseController::class, 'store'])->name('notifications.respond');
});

Route::get('/notifikasi/konfirmasi/{token}', [NotificationResponseController::class, 'confirmByToken'])->name('notifications.confirm-token');
Route::post('/notifikasi/konfirmasi/{token}', [NotificationResponseController::class, 'storeByToken'])->name('notifications.respond-token');

// Kelola paket hanya tersedia untuk pengelola sistem.
Route::middleware(['auth', 'can:manage-packages'])->group(function () {
    Route::get('/admin/notifications', [NotificationController::class, 'index'])->name('admin.notifications.index');
    Route::get('/admin/manasik', [ManasikController::class, 'index'])->name('admin.manasik.index');
    Route::put('/admin/manasik/{departure}', [ManasikController::class, 'update'])->name('admin.manasik.update');
    Route::post('/admin/notifications', [NotificationController::class, 'send'])->name('admin.notifications.send');
    Route::post('/admin/notifications/test-push', [NotificationController::class, 'testPush'])->name('admin.notifications.test-push');
    Route::put('/admin/notifications/reminder-settings', [NotificationController::class, 'updateReminderSettings'])->name('admin.notifications.reminder-settings.update');
    Route::get('/admin/notifications/responses/{status}', [NotificationController::class, 'responses'])->name('admin.notifications.responses');
    Route::get('/admin/notifications/{notification}', [NotificationController::class, 'show'])->name('admin.notifications.show');
    Route::get('/admin/orders', [PackageOrderController::class, 'index'])->name('admin.orders.index');
    Route::patch('/admin/orders/{order}/approve', [PackageOrderController::class, 'approve'])->name('admin.orders.approve');
    Route::get('/admin/orders/{order}/requirements/{requirement}', [PackageOrderController::class, 'previewRequirement'])->name('admin.orders.requirements.preview');
    Route::resource('/admin/requirements', RequirementController::class)->except(['show', 'create', 'edit'])->names('admin.requirements');
    Route::get('/admin/packages', [PackageController::class, 'index'])->name('admin.packages');
    Route::post('/admin/packages', [PackageController::class, 'store'])->name('admin.packages.store');
    Route::put('/admin/packages/{package}', [PackageController::class, 'update'])->name('admin.packages.update');
    Route::delete('/admin/packages/{package}', [PackageController::class, 'destroy'])->name('admin.packages.destroy');
    Route::scopeBindings()->group(function () {
        Route::get('/admin/packages/{package}/departures', [PackageDepartureController::class, 'index'])->name('admin.packages.departures');
        Route::post('/admin/packages/{package}/departures', [PackageDepartureController::class, 'store'])->name('admin.packages.departures.store');
        Route::put('/admin/packages/{package}/departures/{departure}', [PackageDepartureController::class, 'update'])->name('admin.packages.departures.update');
        Route::delete('/admin/packages/{package}/departures/{departure}', [PackageDepartureController::class, 'destroy'])->name('admin.packages.departures.destroy');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

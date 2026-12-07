<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AuditLogAdminController;
use App\Http\Controllers\Admin\BookingAdminController;
use App\Http\Controllers\Admin\CustomerAdminController;
use App\Http\Controllers\Admin\LoyaltyAdminController;
use App\Http\Controllers\Admin\MembershipAdminController;
use App\Http\Controllers\Admin\PosController;
use App\Http\Controllers\Admin\QueueController;
use App\Http\Controllers\Admin\ReportAdminController;
use App\Http\Controllers\Admin\ServiceAdminController;
use App\Http\Controllers\Admin\SettingAdminController;
use App\Http\Controllers\Admin\TransactionAdminController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\Admin\VehicleAdminController;
use App\Http\Controllers\Admin\WashJobController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Public\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. PUBLIC WEBSITE ROUTES
|--------------------------------------------------------------------------
*/
Route::controller(PublicController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/services', 'services')->name('services');
    Route::get('/pricing', 'pricing')->name('pricing');
    Route::get('/membership', 'membership')->name('membership');
    Route::get('/loyalty', 'loyalty')->name('loyalty');
    Route::get('/tracking', 'tracking')->name('tracking');
    Route::get('/api/tracking-status', 'trackingStatus')->name('api.tracking.status');
    Route::get('/booking', 'booking')->name('booking');
    Route::post('/booking', 'storeBooking')->name('booking.store');
    Route::post('/api/calculate-estimate', 'calculateEstimate')->name('api.calculate.estimate');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

/*
|--------------------------------------------------------------------------
| 2. AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->name('login.post');
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register')->name('register.post');
    Route::post('/logout', 'logout')->name('logout');
});

/*
|--------------------------------------------------------------------------
| 3. CUSTOMER PORTAL ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer,admin'])->prefix('customer')->name('customer.')->group(function () {
    Route::controller(CustomerDashboardController::class)->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        
        // Kendaraan
        Route::get('/vehicles', 'vehicles')->name('vehicles');
        Route::post('/vehicles', 'storeVehicle')->name('vehicles.store');
        
        // Booking & Live Tracking
        Route::get('/bookings', 'bookings')->name('bookings');
        Route::get('/bookings/create', 'createBooking')->name('bookings.create');
        Route::post('/bookings', 'storeBooking')->name('bookings.store');
        Route::get('/bookings/{code}/tracking', 'trackingBooking')->name('bookings.tracking');
        
        // Membership Digital Card & Quota
        Route::get('/membership', 'membership')->name('membership');
        
        // Stamp Loyalty & Rewards
        Route::get('/loyalty', 'loyalty')->name('loyalty');
        
        // Riwayat Transaksi & Struk
        Route::get('/transactions', 'transactions')->name('transactions');
        Route::get('/transactions/{invoice}/receipt', 'showReceipt')->name('transactions.receipt');
        
        // Profil Akun
        Route::get('/profile', 'profile')->name('profile');
        Route::post('/profile', 'updateProfile')->name('profile.update');
    });
});

/*
|--------------------------------------------------------------------------
| 4. ADMIN & STAFF PANEL ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,cashier,washer,owner'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Adaptif Multi-Role
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Antrean & Pemanggilan
    Route::controller(QueueController::class)->prefix('queue')->name('queue.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/{queue}/call', 'call')->name('call');
        Route::post('/{queue}/priority', 'togglePriority')->name('priority');
    });

    // Operasional Cuci (Job Board Petugas Cuci)
    Route::controller(WashJobController::class)->prefix('wash-jobs')->name('wash-jobs.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/{queue}/start', 'startWash')->name('start');
        Route::post('/{queue}/finishing', 'moveToFinishing')->name('finishing');
        Route::post('/{queue}/complete', 'completeWash')->name('complete');
    });

    // Kasir & POS
    Route::controller(PosController::class)->prefix('pos')->name('pos.')->group(function () {
        Route::get('/', 'create')->name('create');
        Route::post('/calculate', 'calculate')->name('calculate');
        Route::get('/customer-details', 'getCustomerDetails')->name('customer-details');
        Route::get('/search-vehicle', 'searchVehicle')->name('search-vehicle');
        Route::post('/store', 'store')->name('store');
        Route::get('/receipt/{invoice}', 'receipt')->name('receipt');
    });

    // Reservasi Booking
    Route::controller(BookingAdminController::class)->prefix('bookings')->name('bookings.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/pending-summary', 'pendingSummary')->name('pending-summary');
        Route::post('/{booking}/confirm', 'confirm')->name('confirm');
        Route::post('/{booking}/cancel', 'cancel')->name('cancel');
    });

    // Pelanggan (CRM)
    Route::controller(CustomerAdminController::class)->prefix('customers')->name('customers.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{id}', 'show')->name('show');
        Route::put('/{id}', 'update')->name('update');
    });

    // Kendaraan
    Route::controller(VehicleAdminController::class)->prefix('vehicles')->name('vehicles.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('/{id}', 'update')->name('update');
    });

    // Master Layanan & Paket
    Route::controller(ServiceAdminController::class)->prefix('services')->name('services.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/packages', 'storePackage')->name('packages.store');
        Route::put('/packages/{id}', 'updatePackage')->name('packages.update');
        Route::post('/addons', 'storeAddon')->name('addons.store');
        Route::put('/addons/{id}', 'updateAddon')->name('addons.update');
        Route::post('/categories', 'storeCategory')->name('categories.store');
        Route::put('/categories/{id}', 'updateCategory')->name('categories.update');
    });

    // Membership
    Route::controller(MembershipAdminController::class)->prefix('memberships')->name('memberships.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/plans', 'storePlan')->name('plans.store');
        Route::post('/subscribe', 'subscribe')->name('subscribe');
    });

    // Loyalty Program
    Route::controller(LoyaltyAdminController::class)->prefix('loyalty')->name('loyalty.')->group(function () {
        Route::get('/', 'index')->name('index');
    });

    // Transaksi
    Route::controller(TransactionAdminController::class)->prefix('transactions')->name('transactions.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{id}', 'show')->name('show');
    });

    // Laporan (Admin & Owner)
    Route::controller(ReportAdminController::class)->prefix('reports')->name('reports.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/print', 'print')->name('print');
    });

    // User Staff & RBAC (Khusus Admin)
    Route::controller(UserAdminController::class)->prefix('users')->name('users.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('/{id}', 'update')->name('update');
    });

    // Audit Log (Khusus Admin)
    Route::controller(AuditLogAdminController::class)->prefix('audit-logs')->name('audit-logs.')->group(function () {
        Route::get('/', 'index')->name('index');
    });

    // Pengaturan Sistem (Khusus Admin)
    Route::controller(SettingAdminController::class)->prefix('settings')->name('settings.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'update')->name('update');
    });
});

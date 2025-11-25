<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MpesaController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\StudentController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/about', function () { return view('about'); })->name('about');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public Complaints
Route::get('/complaints/create', [ComplaintController::class, 'create'])->name('complaints.create');
Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');

// Payment callbacks (public)
Route::post('/payment/mpesa-callback', [MpesaController::class, 'handleCallback'])->name('payment.mpesa-callback');
Route::get('/payment/success/{order?}', [MpesaController::class, 'paymentSuccess'])->name('payment.success');
Route::get('/payment/cancel', [MpesaController::class, 'paymentCancel'])->name('payment.cancel');

// Common authenticated routes (for all logged-in users)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    
    // Dashboard based on user role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Student Routes
Route::middleware(['auth', 'student'])->group(function () {
    Route::get('/student/dashboard', [DashboardController::class, 'studentDashboard'])->name('student.dashboard');
    Route::get('/student/profile', [StudentController::class, 'profile'])->name('student.profile');
    
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    // Checkout & Payments
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::post('/mpesa/initiate', [MpesaController::class, 'initiatePayment'])->name('mpesa.initiate');
    Route::post('/mpesa/check-status', [MpesaController::class, 'checkPaymentStatus'])->name('mpesa.check-status');
    
    // Orders
    Route::get('/my-orders', [OrderController::class, 'studentOrders'])->name('student.orders.index');
    Route::get('/my-orders/{order}', [OrderController::class, 'showStudentOrder'])->name('student.orders.show');
    Route::post('/orders/cancel/{order}', [OrderController::class, 'cancelOrder'])->name('student.orders.cancel');

    // Student Complaints
    Route::get('/my-complaints', [ComplaintController::class, 'studentComplaints'])->name('student.complaints.index');
    Route::get('/complaints/{complaint}', [ComplaintController::class, 'showComplaint'])->name('student.complaints.show');
});

// Admin Routes (SINGLE GROUP - FIXED)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Users
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::patch('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');

    // Menu Items
    Route::get('/menu', [AdminController::class, 'menuItems'])->name('menu.index');
    Route::get('/menu/create', [AdminController::class, 'createMenuItem'])->name('menu.create');
    Route::post('/menu', [AdminController::class, 'storeMenuItem'])->name('menu.store');
    Route::get('/menu/{menuItem}/edit', [AdminController::class, 'editMenuItem'])->name('menu.edit');
    Route::put('/menu/{menuItem}', [AdminController::class, 'updateMenuItem'])->name('menu.update');
    Route::delete('/menu/{menuItem}', [AdminController::class, 'destroyMenuItem'])->name('menu.destroy');
    
    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'adminshow'])->name('orders.show');
    Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])->name('orders.edit');
    Route::patch('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    
    // Complaints
    Route::get('/complaints', [AdminController::class, 'complaints'])->name('complaints.index');
    Route::put('/complaints/{complaint}/status', [AdminController::class, 'updateComplaintStatus'])->name('complaints.update-status');
    
    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

// Fallback
Route::fallback(function () {
    return redirect()->route('home')->with('error', 'Page not found.');
});
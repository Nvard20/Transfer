<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Driver\TripController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Partner\PartnerBookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ---------- Public ----------
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/prices', [PageController::class, 'prices'])->name('prices');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Steps 1–2 of the booking form are open to guests; contact and payment need an account
Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');

Route::middleware('auth')->group(function () {
    // Guest pressed "Next" on step 2: after login/sign-up they come back here with the form fields
    Route::get('/booking/continue', [BookingController::class, 'continue'])->name('booking.continue');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{booking}/pay', [PaymentController::class, 'start'])->name('bookings.pay');

    Route::get('/account', [AccountController::class, 'index'])->name('account.index');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ---------- Payments ----------
// The bank sends the customer back here; the result is checked with the bank, not taken from the URL
Route::get('/payments/{gateway}/return', [PaymentController::class, 'return'])
    ->whereIn('gateway', ['fake', 'ameria'])->name('payments.return');

if (! app()->isProduction()) {
    Route::middleware('auth')->group(function () {
        Route::get('/payments/fake/{payment}', [PaymentController::class, 'fakeShow'])->name('payments.fake.show');
        Route::post('/payments/fake/{payment}', [PaymentController::class, 'fakeSubmit'])->name('payments.fake.submit');
    });
}

// ---------- Admin: admins and the super admin ----------
Route::middleware(['auth', 'role:admin,super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::get('/bookings', [Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [Admin\BookingController::class, 'show'])->name('bookings.show');
    Route::put('/bookings/{booking}', [Admin\BookingController::class, 'update'])->name('bookings.update');

    // Settings, prices and users: only the super admin
    Route::middleware('role:super_admin')->group(function () {
        $crud = ['index', 'create', 'store', 'edit', 'update'];
        Route::resource('zones', Admin\ZoneController::class)->only($crud);
        Route::resource('vehicles', Admin\VehicleController::class)->only($crud);
        Route::resource('hotels', Admin\HotelController::class)->only($crud);
        Route::resource('tours', Admin\TourController::class)->only($crud);
        Route::resource('users', Admin\UserController::class)->only($crud);

        Route::get('/tariffs', [Admin\TariffController::class, 'index'])->name('tariffs.index');
        Route::get('/tariffs/edit', [Admin\TariffController::class, 'edit'])->name('tariffs.edit');
        Route::put('/tariffs', [Admin\TariffController::class, 'update'])->name('tariffs.update');
    });
});

// ---------- Driver ----------
Route::middleware(['auth', 'role:driver'])->prefix('driver')->name('driver.')->group(function () {
    Route::get('/', [TripController::class, 'index'])->name('index');
    Route::post('/trips/{booking}/status', [TripController::class, 'status'])->name('trips.status');
});

// ---------- Partner hotel ----------
Route::middleware(['auth', 'role:partner'])->prefix('partner')->name('partner.')->group(function () {
    Route::get('/', [PartnerBookingController::class, 'index'])->name('index');
    Route::get('/bookings/create', [PartnerBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [PartnerBookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [PartnerBookingController::class, 'show'])->name('bookings.show');
});

require __DIR__.'/auth.php';

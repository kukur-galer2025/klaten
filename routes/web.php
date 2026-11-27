<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Member;
use App\Http\Controllers\NetworkController;
use App\Http\Controllers\ProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/tentang', [LandingController::class, 'about'])->name('about');
Route::get('/layanan', [LandingController::class, 'services'])->name('services');
Route::get('/layanan/rumah-singgah', [LandingController::class, 'shelterPage'])->name('services.shelter');
Route::get('/layanan/virtual-office', [LandingController::class, 'virtualOfficePage'])->name('services.vo');
Route::get('/layanan/coworking', [LandingController::class, 'coworkingPage'])->name('services.coworking');
Route::get('/layanan/bootcamp', [LandingController::class, 'bootcampPage'])->name('services.bootcamp');
Route::get('/bootcamp/{slug}', [LandingController::class, 'bootcampDetail'])->name('bootcamp.detail');
Route::get('/donasi', [LandingController::class, 'donationPage'])->name('donation');
Route::post('/donasi', [LandingController::class, 'submitDonation'])->middleware('throttle:10,1')->name('donation.submit');
Route::get('/pengaduan', [LandingController::class, 'complaintPage'])->name('complaint.public');
Route::post('/pengaduan', [LandingController::class, 'submitComplaint'])->middleware('throttle:10,1')->name('complaint.submit');
Route::get('/kontak', [LandingController::class, 'contact'])->name('contact');
Route::get('/jejaring', [NetworkController::class, 'index'])->name('network');
Route::post('/jejaring/daftar', [NetworkController::class, 'apply'])->middleware('throttle:10,1')->name('network.apply');

/*
|--------------------------------------------------------------------------
| Auth Routes (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Account Settings
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Member Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [Member\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/keanggotaan', [Member\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/keanggotaan', [Member\ProfileController::class, 'update'])->name('profile.update');

    // Creating new service requests requires a verified membership.
    Route::middleware('member.active')->group(function () {
        Route::get('/bookings/create', [Member\BookingController::class, 'create'])->name('bookings.create');
        Route::post('/bookings', [Member\BookingController::class, 'store'])->name('bookings.store');
        Route::get('/virtual-offices/create', [Member\VirtualOfficeController::class, 'create'])->name('virtual-offices.create');
        Route::post('/virtual-offices', [Member\VirtualOfficeController::class, 'store'])->name('virtual-offices.store');
        Route::get('/coworking/create', [Member\CoworkingController::class, 'create'])->name('coworking.create');
        Route::post('/coworking', [Member\CoworkingController::class, 'store'])->name('coworking.store');
        Route::post('/bootcamp/{bootcamp:slug}/register', [Member\BootcampController::class, 'register'])->name('bootcamp.register');
        Route::post('/mentoring', [Member\NetworkController::class, 'requestSession'])->name('mentoring.store');
    });

    // Jejaring & mentoring
    Route::get('/jejaring', [Member\NetworkController::class, 'index'])->name('network.index');
    Route::patch('/mentoring/{session}/cancel', [Member\NetworkController::class, 'cancelSession'])->name('mentoring.cancel');

    // Rumah Singgah
    Route::get('/bookings', [Member\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [Member\BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/cancel', [Member\BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{booking}/payment', [Member\BookingController::class, 'uploadPayment'])->name('bookings.payment');

    // Virtual Office
    Route::get('/virtual-offices', [Member\VirtualOfficeController::class, 'index'])->name('virtual-offices.index');
    Route::get('/virtual-offices/{virtualOffice}', [Member\VirtualOfficeController::class, 'show'])->name('virtual-offices.show');
    Route::post('/virtual-offices/{virtualOffice}/payment', [Member\VirtualOfficeController::class, 'uploadPayment'])->name('virtual-offices.payment');

    // Coworking
    Route::get('/coworking', [Member\CoworkingController::class, 'index'])->name('coworking.index');
    Route::get('/coworking/{reservation}', [Member\CoworkingController::class, 'show'])->name('coworking.show');
    Route::patch('/coworking/{reservation}/cancel', [Member\CoworkingController::class, 'cancel'])->name('coworking.cancel');
    Route::post('/coworking/{reservation}/payment', [Member\CoworkingController::class, 'uploadPayment'])->name('coworking.payment');

    // Bootcamp
    Route::get('/bootcamp', [Member\BootcampController::class, 'index'])->name('bootcamp.index');
    Route::patch('/bootcamp-registrations/{registration}/cancel', [Member\BootcampController::class, 'cancelRegistration'])->name('bootcamp.registration.cancel');
    Route::post('/bootcamp-registrations/{registration}/payment', [Member\BootcampController::class, 'uploadPayment'])->name('bootcamp.registration.payment');

    // Pengaduan
    Route::get('/complaints', [Member\ComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/create', [Member\ComplaintController::class, 'create'])->name('complaints.create');
    Route::post('/complaints', [Member\ComplaintController::class, 'store'])->name('complaints.store');
    Route::get('/complaints/{complaint}', [Member\ComplaintController::class, 'show'])->name('complaints.show');
});

/*
|--------------------------------------------------------------------------
| Admin Routes — access is split per division (proposal slide 7)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:'.implode('|', User::ADMIN_ROLES)])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/berkas/{path}', [Admin\FileController::class, 'show'])->where('path', '.*')->name('files.show');

        // Rumah Singgah & Pelayanan Anggota
        Route::middleware('role:'.User::rolesFor('singgah'))->group(function () {
            Route::patch('/members/{member}/verify', [Admin\MemberController::class, 'verify'])->name('members.verify');
            Route::patch('/members/{member}/reject', [Admin\MemberController::class, 'reject'])->name('members.reject');
            Route::resource('members', Admin\MemberController::class)->except(['create', 'store']);

            Route::resource('rooms', Admin\RoomController::class);

            Route::get('/bookings', [Admin\BookingController::class, 'index'])->name('bookings.index');
            Route::get('/bookings/{booking}', [Admin\BookingController::class, 'show'])->name('bookings.show');
            Route::patch('/bookings/{booking}/approve', [Admin\BookingController::class, 'approve'])->name('bookings.approve');
            Route::patch('/bookings/{booking}/reject', [Admin\BookingController::class, 'reject'])->name('bookings.reject');
            Route::patch('/bookings/{booking}/checkin', [Admin\BookingController::class, 'checkin'])->name('bookings.checkin');
            Route::patch('/bookings/{booking}/checkout', [Admin\BookingController::class, 'checkout'])->name('bookings.checkout');
            Route::patch('/bookings/{booking}/payment', [Admin\BookingController::class, 'payment'])->name('bookings.payment');
        });

        // Virtual Office & Coworking
        Route::middleware('role:'.User::rolesFor('produktif'))->group(function () {
            Route::get('/virtual-offices', [Admin\VirtualOfficeController::class, 'index'])->name('virtual-offices.index');
            Route::get('/virtual-offices/{virtualOffice}', [Admin\VirtualOfficeController::class, 'show'])->name('virtual-offices.show');
            Route::patch('/virtual-offices/{virtualOffice}/approve', [Admin\VirtualOfficeController::class, 'approve'])->name('virtual-offices.approve');
            Route::patch('/virtual-offices/{virtualOffice}/reject', [Admin\VirtualOfficeController::class, 'reject'])->name('virtual-offices.reject');
            Route::patch('/virtual-offices/{virtualOffice}/suspend', [Admin\VirtualOfficeController::class, 'suspend'])->name('virtual-offices.suspend');
            Route::patch('/virtual-offices/{virtualOffice}/activate', [Admin\VirtualOfficeController::class, 'activate'])->name('virtual-offices.activate');
            Route::patch('/virtual-offices/{virtualOffice}/payment', [Admin\VirtualOfficeController::class, 'payment'])->name('virtual-offices.payment');

            Route::get('/coworking', [Admin\CoworkingController::class, 'index'])->name('coworking.index');
            Route::get('/coworking/{reservation}', [Admin\CoworkingController::class, 'show'])->name('coworking.show');
            Route::patch('/coworking/{reservation}/approve', [Admin\CoworkingController::class, 'approve'])->name('coworking.approve');
            Route::patch('/coworking/{reservation}/reject', [Admin\CoworkingController::class, 'reject'])->name('coworking.reject');
            Route::patch('/coworking/{reservation}/complete', [Admin\CoworkingController::class, 'complete'])->name('coworking.complete');
            Route::patch('/coworking/{reservation}/payment', [Admin\CoworkingController::class, 'payment'])->name('coworking.payment');
        });

        // Business Development & Innovation
        Route::middleware('role:'.User::rolesFor('bootcamp'))->group(function () {
            Route::resource('bootcamps', Admin\BootcampController::class);
            Route::patch('/bootcamp-registrations/{registration}/status', [Admin\BootcampController::class, 'updateRegistration'])->name('bootcamp.registration.status');
            Route::patch('/bootcamp-registrations/{registration}/payment', [Admin\BootcampController::class, 'registrationPayment'])->name('bootcamp.registration.payment');

            Route::get('/mentoring', [Admin\MentoringController::class, 'index'])->name('mentoring.index');
            Route::get('/mentoring/{session}', [Admin\MentoringController::class, 'show'])->name('mentoring.show');
            Route::patch('/mentoring/{session}/schedule', [Admin\MentoringController::class, 'schedule'])->name('mentoring.schedule');
            Route::patch('/mentoring/{session}/complete', [Admin\MentoringController::class, 'complete'])->name('mentoring.complete');
            Route::patch('/mentoring/{session}/decline', [Admin\MentoringController::class, 'decline'])->name('mentoring.decline');
        });

        // Jejaring: mentor, relawan & mitra (Business Development + Fundraising & Partnership)
        Route::middleware('role:'.User::rolesFor('jejaring'))->group(function () {
            Route::patch('/network/{profile}/verify', [Admin\NetworkController::class, 'verify'])->name('network.verify');
            Route::patch('/network/{profile}/reject', [Admin\NetworkController::class, 'reject'])->name('network.reject');
            Route::patch('/network/{profile}/deactivate', [Admin\NetworkController::class, 'deactivate'])->name('network.deactivate');
            Route::post('/network/{profile}/contributions', [Admin\NetworkController::class, 'storeContribution'])->name('network.contributions.store');
            Route::delete('/network-contributions/{contribution}', [Admin\NetworkController::class, 'destroyContribution'])->name('network.contributions.destroy');
            Route::resource('network', Admin\NetworkController::class)->parameters(['network' => 'profile']);
        });

        // Keuangan — read access for oversight (incl. Pembina)
        Route::middleware('role:'.User::rolesFor('pengawasan'))->group(function () {
            Route::get('/financial', [Admin\FinancialController::class, 'index'])->name('financial.index');
            Route::get('/financial/report', [Admin\FinancialController::class, 'report'])->name('financial.report');
            Route::get('/financial/export', [Admin\FinancialController::class, 'export'])->name('financial.export');
            Route::get('/donations', [Admin\DonationController::class, 'index'])->name('donations.index');
        });

        // Keuangan, Fundraising & Partnership — write access
        Route::middleware('role:'.User::rolesFor('keuangan'))->group(function () {
            Route::get('/financial/create', [Admin\FinancialController::class, 'create'])->name('financial.create');
            Route::post('/financial', [Admin\FinancialController::class, 'store'])->name('financial.store');
            Route::get('/financial/{financial}/edit', [Admin\FinancialController::class, 'edit'])->name('financial.edit');
            Route::put('/financial/{financial}', [Admin\FinancialController::class, 'update'])->name('financial.update');
            Route::delete('/financial/{financial}', [Admin\FinancialController::class, 'destroy'])->name('financial.destroy');
            Route::patch('/financial/{financial}/approve', [Admin\FinancialController::class, 'approve'])->name('financial.approve');
            Route::patch('/financial/{financial}/reject', [Admin\FinancialController::class, 'reject'])->name('financial.reject');

            Route::get('/donations/create', [Admin\DonationController::class, 'create'])->name('donations.create');
            Route::post('/donations', [Admin\DonationController::class, 'store'])->name('donations.store');
            Route::patch('/donations/{donation}/confirm', [Admin\DonationController::class, 'confirm'])->name('donations.confirm');
            Route::patch('/donations/{donation}/reject', [Admin\DonationController::class, 'reject'])->name('donations.reject');
            Route::delete('/donations/{donation}', [Admin\DonationController::class, 'destroy'])->name('donations.destroy');
        });

        // Detail pages are registered last so /create, /report and /export match first.
        Route::middleware('role:'.User::rolesFor('pengawasan'))->group(function () {
            Route::get('/financial/{financial}', [Admin\FinancialController::class, 'show'])->name('financial.show');
            Route::get('/donations/{donation}', [Admin\DonationController::class, 'show'])->name('donations.show');
        });

        // Pengaduan — handled by every service division
        Route::middleware('role:'.User::rolesFor('pelayanan'))->group(function () {
            Route::get('/complaints', [Admin\ComplaintController::class, 'index'])->name('complaints.index');
            Route::get('/complaints/{complaint}', [Admin\ComplaintController::class, 'show'])->name('complaints.show');
            Route::patch('/complaints/{complaint}/respond', [Admin\ComplaintController::class, 'respond'])->name('complaints.respond');
        });

        // Users & roles (super admin only)
        Route::middleware('role:super_admin')->group(function () {
            Route::get('/users', [Admin\UserController::class, 'index'])->name('users');
            Route::post('/users', [Admin\UserController::class, 'store'])->name('users.store');
            Route::patch('/users/{user}/role', [Admin\UserController::class, 'updateRole'])->name('users.role');
            Route::patch('/users/{user}/toggle', [Admin\UserController::class, 'toggle'])->name('users.toggle');
        });
    });

/*
|--------------------------------------------------------------------------
| Smart Dashboard Redirect
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('member.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

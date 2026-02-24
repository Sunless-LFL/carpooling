<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrajetController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Public Routes (Accessible by everyone)
|--------------------------------------------------------------------------
*/

// Home Page (Main Search)
Route::get('/', [TrajetController::class, 'index'])->name('home');

// Registration
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| Authenticated Routes (Logged-in Users: Drivers & Passengers)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // --- PAYMENT FLOW ---
    // 1. Payment selection page
    Route::get('/trajets/{id}/paiement', [TrajetController::class, 'showPayment'])->name('trajets.payment');

    // 2. Enter card / PayPal details
    Route::get('/payment/card/{id}', [TrajetController::class, 'paymentCard'])->name('payment.card');
    Route::get('/payment/paypal/{id}', [TrajetController::class, 'paymentPaypal'])->name('payment.paypal');

    // 3. Process payment (Create Reservation)
    Route::post('/trajets/{id}/payer', [TrajetController::class, 'processPayment'])->name('trajets.process');

    // 4. Ticket confirmation
    Route::get('/ticket/{id}', [TrajetController::class, 'showTicket'])->name('trajets.ticket');


    // --- DRIVER ACTIONS (Protected by Controller Logic) ---
    // Publish a Trip
    Route::get('/trajets/nouveau', [TrajetController::class, 'create'])->name('trajets.create');
    Route::post('/trajets', [TrajetController::class, 'store'])->name('trajets.store');

    // Edit a Trip (NEW)
    Route::get('/trajets/{id}/modifier', [TrajetController::class, 'edit'])->name('trajets.edit');
    Route::put('/trajets/{id}', [TrajetController::class, 'update'])->name('trajets.update');


    // --- PASSENGER ACTIONS ---
    // View My Basket/History (NEW)
    Route::get('/mes-billets', [TrajetController::class, 'myTickets'])->name('trajets.history');

    // Refund/Cancel Reservation (NEW)
    Route::delete('/reservations/{id}', [TrajetController::class, 'cancelReservation'])->name('reservations.cancel');

});
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;

use Illuminate\Http\Request;



Route::get('/', [HomeController::class, 'index'])->name('home');
// about
Route::view('/about', 'frontend.about')->name('about');

// room
Route::view('/room', 'frontend.room')->name('room');

// gallery
Route::view('/gallery', 'frontend.gallery')->name('gallery');

// blog
Route::view('/blog', 'frontend.blog')->name('blog');

// contact
Route::view('/contact', 'frontend.contact')->name('contact');

Route::get('/payment', [BookingController::class, 'payment'])->name('payment.page');
Route::post('/payment', [BookingController::class, 'showPaymentPage'])->name('payment.page');


// show login page
Route::get('/login', fn() => view('login'))->name('login');

// handle login
Route::post('/login', function(Request $request) {
    $email = $request->input('email');
    $password = $request->input('password');

    if ($email === 'admin@example.com' && $password === 'password') {
        $request->session()->put('admin', true);
        return redirect()->route('admin'); // 👈 redirect by name
    }

    return back()->withErrors(['email' => 'Invalid credentials (use admin@example.com / password)']);
});

// logout
Route::get('/logout', function (Request $request) {
    $request->session()->forget('admin');
    return redirect('/login');
})->name('logout');

// admin dashboard
Route::get('/dashboard', function () {
    if (!session('admin')) return redirect('/login');
    return view('dashboard');
})->name('admin'); // 👈 named route added

Route::get('/rooms', function () {
    if (!session('admin')) return redirect('/login');
    return view('rooms');
});


Route::view('/rooms', 'rooms');
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');
Route::get('/room_delete/{id}', [RoomController::class, 'room_delete'])->name('room_delete');
Route::get('/room_update/{id}', [RoomController::class, 'room_update'])->name('room_update');
Route::post('/room_update/{id}', [RoomController::class, 'room_update_save'])->name('room_update.save');
Route::get('/room_details/{id}', [HomeController::class, 'room_details'])->name('room_details');
Route::patch('/rooms/{room}/status', [RoomController::class, 'updateStatus'])->name('rooms.updateStatus');
Route::get('/room/{id}', [HomeController::class, 'room_details'])->name('room.details');
Route::get('room_details/{id}', [BookingController::class, 'showRoom'])->name('room.details');
Route::get('/room/{room}', [RoomController::class, 'showRoomDetails'])
    ->middleware('auth'); 

// Handle booking form submission
Route::post('book-room/{id}', [BookingController::class, 'bookRoom'])->name('book.room');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::post('/book-room/{id}', [BookingController::class, 'store'])->name('book.room');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::post('/book-room/{id}', [BookingController::class, 'store'])->name('book.room');
Route::get('/bookings/create', [BookingController::class, 'create'])
    ->name('bookings.create');

// Store the booking
Route::post('/bookings', [BookingController::class, 'store'])
    ->name('bookings.store');

Route::get('delete_book/{id}', [BookingController::class, 'delete_book'])->name('delete_book');

Route::get('/bookings', function () {
    if (!session('admin')) return redirect('/login');
    return view('bookings');
});
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/bookings', [BookingController::class, 'showAll'])->name('bookings.index');

Route::get('/users', function () {
    if (!session('admin')) return redirect('/login');
    return view('users');
});
Route::post('/users', [UserController::class, 'store'])->name('users.store');

Route::get('/services', function () {
    if (!session('admin')) return redirect('/login');
    return view('services');
});

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::post('/services', [ServiceController::class, 'store'])->name('services.store');


Route::get('/payments', function () {
    if (!session('admin')) return redirect('/login');
    return view('payments');
});

Route::get('/payments', fn() => session('admin') ? view('payments') : redirect('/login'));
Route::get('/payment', function () {
    return view('payment'); // create resources/views/payment.blade.php
})->name('payment.page');

Route::get('/payment', function (Request $request) {
    // Get 'total' from query string, default to 0 if not provided
    $total = $request->query('total', 0);

    // Pass it to the Blade view
    return view('payment', ['total'=>$total]);
})->name('payment.page');

Route::get('/reports', function () {
    if (!session('admin')) return redirect('/login');
    return view('reports');
});



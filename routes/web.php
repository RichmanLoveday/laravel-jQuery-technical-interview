<?php

use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
Route::post('/tickets/store', [TicketController::class, 'store'])->name('tickets.store');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');



    Route::controller(TicketController::class)->group(function () {
        Route::get('/tickets', 'index')->name('tickets.index');
        Route::get('/tickets/{id}', 'show')->name('tickets.show');
        Route::put('/tickets/{id}', 'update')->name('tickets.update');
    });



    // Route::controller(TicketController::class)->group(function () {
    //     Route::get('/admin/tickets', 'index')->name('tickets.index');
    //     Route::get('/admin/tickets/{id}', 'show')->name('tickets.show');
    // });

    // Route::controller(LoginController::class)->group(function () {
    //     Route::get('/admin/login', 'create')->name('admin.login');
    //     Route::post('/admin/login', 'login')->name('admin.login.submit');
    //     Route::post('/admin/logout', 'logout')->name('admin.logout');
    // });
});






require __DIR__.'/auth.php';

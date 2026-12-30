<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DirectRoomController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomMemberController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotificationController;

Route::get('/', fn () => Auth::check()
    ? redirect()->route('dashboard')
    : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => redirect()->route('rooms.index'))->name('dashboard');

    // Otaqlar
    Route::get('/sidebar', [RoomController::class, 'sidebar'])->name('sidebar');
    Route::resource('rooms', RoomController::class)->only(['index', 'store', 'show', 'update', 'destroy']);
    Route::post('/rooms/{room}/join', [RoomController::class, 'join'])->name('rooms.join');
    Route::delete('/rooms/{room}/leave', [RoomController::class, 'leave'])->name('rooms.leave');
    Route::post('/rooms/{room}/read', [RoomController::class, 'read'])->name('rooms.read');

    // Birbaşa söhbət
    Route::post('/direct', [DirectRoomController::class, 'store'])
        ->middleware('throttle:20,1')->name('direct.store');

    // Üzvlər
    Route::post('/rooms/{room}/members', [RoomMemberController::class, 'store'])->name('rooms.members.store');
    Route::delete('/rooms/{room}/members/{user}', [RoomMemberController::class, 'destroy'])->name('rooms.members.destroy');

    // Mesajlar
    Route::post('/rooms/{room}/messages', [MessageController::class, 'store'])
        ->middleware('throttle:30,1')->name('rooms.messages.store');
    Route::get('/rooms/{room}/messages/{message}', [MessageController::class, 'show'])
        ->scopeBindings()->name('rooms.messages.show');
    Route::patch('/rooms/{room}/messages/{message}', [MessageController::class, 'update'])
        ->scopeBindings()->name('rooms.messages.update');
    Route::delete('/rooms/{room}/messages/{message}', [MessageController::class, 'destroy'])
        ->scopeBindings()->name('rooms.messages.destroy');

    
});

Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read', [NotificationController::class, 'read'])->name('notifications.read');
});
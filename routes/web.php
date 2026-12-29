<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Events\PingEvent;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomMemberController;

Route::get('/', fn() => Auth::check()
    ? redirect()->route('dashboard')
    : redirect()->route('login'));



    Route::middleware('guest')->group(function (){
        Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');

        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    });

    Route::middleware('auth')->group(function (){
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/dashboard', fn()=>redirect()->route('rooms.index'))->name('dashboard');

        Route::resource('rooms', RoomController::class)->only(['index', 'store', 'show', 'update', 'destroy']);
        Route::post('/rooms/{room}/join', [RoomController::class, 'join'])->name('rooms.join');
        Route::delete('/rooms/{room}/leave', [RoomController::class,'leave'])->name('rooms.leave');

        Route::post('/rooms/{room}/members',[RoomMemberController::class, 'store'])->name('rooms.members.store');
        Route::delete('/rooms/{room}/members/{user}', [RoomMemberController::class, 'destroy'])->name('rooms.members.destroy');
    });
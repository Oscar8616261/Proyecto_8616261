<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Productos;
use App\Livewire\Ventas;
use App\Livewire\Carrito;
Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/ventas', Carrito::class)->name('ventas');
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

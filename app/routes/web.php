<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Dashboard;
use App\Livewire\About;
use App\Livewire\History;

Route::get('/', Dashboard::class)->name('dashboard');
Route::get('/about', About::class)->name('about');
Route::get('/history', History::class)->name('history');

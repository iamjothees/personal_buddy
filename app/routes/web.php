<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Dashboard;
use App\Livewire\About;

Route::get('/', Dashboard::class)->name('dashboard');
Route::get('/about', About::class)->name('about');

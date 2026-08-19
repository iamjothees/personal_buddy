<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Home;
use App\Livewire\About;

Route::get('/', Home::class)->name('home');
Route::get('/about', About::class)->name('about');

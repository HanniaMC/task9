<?php
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('home'));

Route::get('/home', fn() => view('home'))->name('home');
Route::get('/photos', fn() => view('photos'))->name('photos');
Route::get('/contact', fn() => view('contact'))->name('contact');
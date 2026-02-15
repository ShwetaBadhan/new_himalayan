<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin.auth.login');
})->name('login');
Route::get('/dashboard', function () {
    return view('admin.pages.dashboard');
})->name('dashboard');



Route::prefix('admin')->group(function () {
    Route::get('/forgot-password', fn () => view('admin.auth.forgot-password'))
         ->name('password.request');
    Route::get('/new-leads', fn () => view('admin.pages.leads.new-leads'))
         ->name('new-leads');
    Route::get('/active-leads', fn () => view('admin.pages.leads.active-leads'))
         ->name('active-leads');
    Route::get('/confirmed-leads', fn () => view('admin.pages.leads.confirmed-leads'))
         ->name('confirmed-leads');
    Route::get('/not-connected', fn () => view('admin.pages.leads.not-connected'))
         ->name('not-connected-leads');
    Route::get('/cancelled-leads', fn () => view('admin.pages.leads.cancelled-leads'))
         ->name('cancelled-leads');
    Route::get('/lead-details', fn () => view('admin.pages.leads.lead-details'))
         ->name('lead-details');
    
});

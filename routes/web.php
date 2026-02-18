<?php

use App\Features\WalletFunding;
use Illuminate\Support\Facades\Route;
use Laravel\Pennant\Middleware\EnsureFeaturesAreActive;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/wallet', function () {
    dd('Welcome to your wallet!');
})->middleware(['auth', EnsureFeaturesAreActive::using(WalletFunding::class)]);

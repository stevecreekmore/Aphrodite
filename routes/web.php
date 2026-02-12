<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgentController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::post('invoke-agent', [AgentController::class, 'callAgent'])->name('invoke-agent');
Route::get('subscription', function () {
    return view('pages.⚡subscription');
})->name('subscription');


require __DIR__ . '/settings.php';

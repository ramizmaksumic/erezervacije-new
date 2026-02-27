<?php

use App\Http\Controllers\LeadController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Lead;
use Illuminate\Support\Facades\Request;
use App\Http\Controllers\Admin\LeadAdminController;

Route::get('/', function () {
    return view('landing');
});

Route::post('/lead', [LeadController::class, 'store']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/leads', [LeadAdminController::class, 'index'])->name('admin.leads.index');
    Route::get('/leads/{id}', [LeadAdminController::class, 'show'])->name('admin.leads.show');
    Route::post('/leads/{id}', [LeadAdminController::class, 'update'])->name('admin.leads.update');
});



require __DIR__ . '/auth.php';

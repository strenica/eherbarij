<?php

use App\Http\Controllers\PlantController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PlantController::class, 'index'])->name('home');
Route::get('/rastlina/{plant:slug}', [PlantController::class, 'show'])->name('plants.show');

Route::get('/api/rastline', [PlantController::class, 'api'])->name('api.plants');

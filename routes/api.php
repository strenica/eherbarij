<?php

use App\Http\Controllers\PlantController;
use Illuminate\Support\Facades\Route;

// Javni del brez seje in piškotkov.
Route::get('/rastline', [PlantController::class, 'api'])->name('api.plants');

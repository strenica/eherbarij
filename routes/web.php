<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContributionController;
use App\Http\Controllers\GardenController;
use App\Http\Controllers\ModerationController;
use App\Http\Controllers\PlantController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PlantController::class, 'index'])->name('home');
Route::get('/rastlina/{plant:slug}', [PlantController::class, 'show'])->name('plants.show');
Route::get('/api/rastline', [PlantController::class, 'api'])->name('api.plants');

Route::middleware('guest')->group(function () {
    Route::get('/prijava', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/prijava', [AuthController::class, 'login'])->name('login.store');
    Route::get('/registracija', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registracija', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/odjava', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/vrt', [GardenController::class, 'index'])->name('garden.index');
    Route::post('/vrt', [GardenController::class, 'store'])->name('garden.store');
    Route::get('/vrt/{gardenPlant}', [GardenController::class, 'show'])->name('garden.show');
    Route::post('/vrt/{gardenPlant}/dnevnik', [GardenController::class, 'storeEntry'])->name('garden.entries.store');
    Route::post('/vrt/{gardenPlant}/opomnik/{reminder}', [GardenController::class, 'completeReminder'])->name('garden.reminders.complete');
    Route::delete('/vrt/{gardenPlant}', [GardenController::class, 'destroy'])->name('garden.destroy');

    Route::get('/prispevki', [ContributionController::class, 'index'])->name('contributions.index');
    Route::post('/prispevki', [ContributionController::class, 'store'])->name('contributions.store');
    Route::post('/prispevki/{contribution}/oddaj', [ContributionController::class, 'submit'])->name('contributions.submit');
    Route::delete('/prispevki/{contribution}', [ContributionController::class, 'destroy'])->name('contributions.destroy');
});

Route::middleware(['auth', 'role:moderator,skrbnik'])->group(function () {
    Route::get('/moderacija', [ModerationController::class, 'index'])->name('moderation.index');
    Route::post('/moderacija/{contribution}/odobri', [ModerationController::class, 'approve'])->name('moderation.approve');
    Route::post('/moderacija/{contribution}/zavrni', [ModerationController::class, 'reject'])->name('moderation.reject');
});

Route::middleware(['auth', 'role:skrbnik'])->group(function () {
    Route::get('/skrbnik/uporabniki', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::patch('/skrbnik/uporabniki/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
});

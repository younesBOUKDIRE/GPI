<?php

use App\Http\Controllers\MaterielController;
use App\Http\Controllers\PortController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
 

// Default home route (optional)
Route::get('/', function () {
    return view('welcome');
});

// Authentication routes (This should be included and remain intact)
require __DIR__.'/auth.php';

// Protected routes for your application, require authentication
Route::middleware(['auth'])->group(function () {
    // Materiel routes
    Route::resource('Materiel', MaterielController::class);
    Route::resource('PortController', PortController::class);

    // Custom Materiel actions
    Route::put('/materiel/{materielid}/modify', [MaterielController::class, 'modify'])->name('materiel.modify');
    Route::get('/checkPing', [MaterielController::class, 'checkPing'])->name('checkPing');
    Route::get('/monitoring', [MaterielController::class, 'Monitoring'])->name('monitoring');
    Route::get('/checkPing', [MaterielController::class, 'checkPing'])->name('/checkPing');
    // List and Search routes
    Route::get('/listMateriel', [MaterielController::class, 'listMateriel'])->name('listMateriel');
    Route::post('/search', [MaterielController::class, 'search'])->name('materiel.search');
    Route::get('/statistique', [MaterielController::class, 'statistique'])->name('statistique');

    // Routes for additional controllers
    Route::get('/marques', [MarqueController::class, 'getMarquesByMaterielType']);
    Route::get('/modeles', [ModèleController::class, 'getModelesByMarque']);
    Route::delete('/port/{portID}/drop', [PortController::class, 'drop'])->name('port.drop');
    Route::get('/materiel/drop/{ID}', [MaterielController::class, 'drop'])->name('materiel.drop');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Dashboard route
    Route::get('/dashboard', [MaterielController::class, 'index'])->name('dashboard');
});

// Redirect authenticated users away from login/registration to the dashboard
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    //Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    //Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/register', function () {
        return redirect('/login');
    })->name('register');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');



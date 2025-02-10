<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ScenarioController;
use App\Http\Controllers\Admin\InstructionController;
use App\Http\Controllers\Admin\TransitionController;
use App\Http\Controllers\Admin\DesatrainerController;
use App\Http\Controllers\Admin\GroupController;
use App\Http\Middleware\CheckScenarioAccess;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
   // 'redirect.role'  // Añadir nuestro nuevo middleware
    ])->group(function () {
        Route::get('/dashboard', function () {
            // Si el que inicia sesión es alumno, que redirija a / no al admin/dashboard
            if (auth()->user()->hasRole('Alumno')) {
                return redirect('/');
            }
            return view('dashboard');
        })->name('dashboard');
    });
    
    Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->prefix('admin')->group(
        function () {
            Route::get('/dashboard', function () {
                if (!auth()->user()->hasRole('Alumno')) {
                    return view('admin.dashboard');
                }elseif(auth()->user()->hasRole('Alumno')){
                    return redirect('/');
                }
            })->name('dashboard');
            
            Route::resource('users', UserController::class);

            Route::resource('groups', GroupController::class);
            
            Route::resource('categories', CategoryController::class);
            
            Route::resource('scenarios', ScenarioController::class);
            
            Route::resource('desa-trainers', DesatrainerController::class);

            Route::resource('roles', RoleController::class);
            
            Route::resource('permissions', PermissionController::class);
            
        });
        
        
        /*
        Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])
        ->group(
        function () {
        Route::get('scenarios/play', [ScenarioController::class, 'playList'])->name('scenarios.play-list');
        Route::get('scenarios/{scenario}/play', [ScenarioController::class, 'play'])->name('scenarios.play');    
        });
        */

        // Rutas que requieren verificación de acceso
        Route::middleware(CheckScenarioAccess::class)->group(function () {
            Route::get('/', [ScenarioController::class, 'playList'])->name('home');
            Route::get('/scenarios/play', [ScenarioController::class, 'playList'])->name('scenarios.play-list');
            Route::get('/scenarios/{scenario}/play', [ScenarioController::class, 'play'])->name('scenarios.play');
        });

        
        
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

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    ])->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');
    });
    
    Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->prefix('admin')->group(
        function () {
            Route::get('/dashboard', function () {
                return view('admin.dashboard');
            })->name('dashboard');
            
            Route::resource('users', UserController::class);

            Route::resource('groups', GroupController::class);
            
            Route::resource('categories', CategoryController::class);
            
            Route::resource('scenarios', ScenarioController::class);
            
            /*
            //Esto de momento no se está usando, por usar Livewire dentro de scenarios
            Route::resource('instructions', InstructionController::class);
            Route::delete('instructions/{instruction}/delete-audio', [InstructionController::class, 'deleteAudio'])->name('instructions.delete-audio');
            Route::resource('transitions', TransitionController::class);
            */
            
            Route::resource('desa-trainers', DesatrainerController::class);
            
        });
        
        
        /*
        Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])
        ->group(
        function () {
        Route::get('scenarios/play', [ScenarioController::class, 'playList'])->name('scenarios.play-list');
        Route::get('scenarios/{scenario}/play', [ScenarioController::class, 'play'])->name('scenarios.play');    
        });
        */

        Route::middleware(CheckScenarioAccess::class)->group(function () {
            Route::get('/', [ScenarioController::class, 'playList'])->name('home');
            Route::get('/scenarios/play', [ScenarioController::class, 'playList'])->name('scenarios.play-list');
            Route::get('/scenarios/{scenario}/play', [ScenarioController::class, 'play'])->name('scenarios.play');
        });
        
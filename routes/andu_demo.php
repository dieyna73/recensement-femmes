<?php

use App\Http\Controllers\AnduDemoController;
use Illuminate\Support\Facades\Route;

Route::prefix('andu-demo')->name('andu.demo.')->group(function () {
    Route::get('/', [AnduDemoController::class, 'dashboard'])->name('dashboard');
    Route::get('/connexion', [AnduDemoController::class, 'login'])->name('login');
    Route::post('/connexion', [AnduDemoController::class, 'enter'])->name('enter');
    Route::post('/deconnexion', [AnduDemoController::class, 'logout'])->name('logout');
    Route::post('/reinitialiser', [AnduDemoController::class, 'reset'])->name('reset');
    Route::get('/rapports', [AnduDemoController::class, 'reports'])->name('reports');
    Route::get('/rapports/export', [AnduDemoController::class, 'export'])->name('export');
    Route::prefix('gestion/{module}')->where(['module'=>'regions|departements|arrondissements|communes|quartiers|organisations|femmes|roles|utilisateurs'])->group(function () {
        Route::get('/', [AnduDemoController::class, 'index'])->name('index');
        Route::get('/ajouter', [AnduDemoController::class, 'create'])->name('create');
        Route::post('/', [AnduDemoController::class, 'store'])->name('store');
        Route::get('/{id}/modifier', [AnduDemoController::class, 'edit'])->whereNumber('id')->name('edit');
        Route::get('/{id}', [AnduDemoController::class, 'show'])->whereNumber('id')->name('show');
        Route::put('/{id}', [AnduDemoController::class, 'update'])->whereNumber('id')->name('update');
        Route::delete('/{id}', [AnduDemoController::class, 'destroy'])->whereNumber('id')->name('destroy');
    });
});

<?php

use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProcessStepController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController as PublicProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/proyek/{project}', [PublicProjectController::class, 'show'])->name('projects.show');
Route::post('/pesan', [ContactController::class, 'store'])->name('messages.store');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'create'])->name('login');
    Route::post('/admin/login', [AuthController::class, 'store'])->name('login.attempt');
});

Route::post('/admin/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('admin.dashboard');

    Route::get('/pesan', [MessageController::class, 'index'])->name('admin.messages.index');
    Route::get('/pesan/{message}', [MessageController::class, 'show'])->name('admin.messages.show');
    Route::patch('/pesan/{message}/read', [MessageController::class, 'markRead'])->name('admin.messages.read');
    Route::delete('/pesan/{message}', [MessageController::class, 'destroy'])->name('admin.messages.destroy');

    Route::resource('proyek', ProjectController::class)
        ->except(['show'])
        ->parameters(['proyek' => 'project'])
        ->names('admin.projects');

    Route::resource('proses', ProcessStepController::class)
        ->except(['show'])
        ->parameters(['proses' => 'processStep'])
        ->names('admin.processSteps');

    Route::get('/pengaturan', [SettingController::class, 'edit'])->name('admin.settings.edit');
    Route::patch('/pengaturan', [SettingController::class, 'update'])->name('admin.settings.update');
});

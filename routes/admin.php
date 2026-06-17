<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;


Route::get('/dashboard', [TaskController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});




Route::middleware(['auth', 'verified'])->group(function () {
    // مسار الصفحة الرئيسية للمهام النشطة (فهرس المهام)
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');

    // مسار الحذف المؤقت للمهمة
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    // مسار صفحة أرشيف المهام المحذوفة مؤقتاً
    Route::get('/tasks/trashed', [TaskController::class, 'trashed'])->name('tasks.trashed');

    // مسار استعادة المهمة المحذوفة مؤقتاً
    Route::patch('/tasks/{id}/restore', [TaskController::class, 'restore'])->name('tasks.restore');

    // مسار الحذف النهائي للمهمة من قاعدة البيانات
    Route::delete('/tasks/{id}/force-delete', [TaskController::class, 'forceDelete'])->name('tasks.forceDelete');
});

require __DIR__.'/auth.php';

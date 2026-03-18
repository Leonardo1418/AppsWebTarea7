<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\GradeController;

Route::get('/', function () {
    return redirect()->route('subjects.index');
});

// Rutas para las materias
Route::resource('subjects', SubjectController::class);

// Rutas para las actividades (crear, guardar, editar, actualizar, eliminar)
Route::get('subjects/{subject}/activities/create', [GradeController::class, 'create'])->name('activities.create');
Route::post('subjects/{subject}/activities', [GradeController::class, 'store'])->name('activities.store');
Route::get('activities/{activity}/edit', [GradeController::class, 'edit'])->name('activities.edit');
Route::put('activities/{activity}', [GradeController::class, 'update'])->name('activities.update');
Route::delete('activities/{activity}', [GradeController::class, 'destroy'])->name('activities.destroy');

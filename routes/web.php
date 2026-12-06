<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::get('/', [TodoController::class, 'index'])->name('todos.index');

Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');

Route::delete('/todos/{id}', [TodoController::class, 'destroy'])->name('todos.destroy');

Route::patch('/todos/{id}/complete', [TodoController::class, 'complete'])->name('todos.complete');

// Edit Todo
Route::get('/todos/{id}/edit', [TodoController::class, 'edit'])
    ->name('todos.edit');

// Update Todo
Route::put('/todos/{id}', [TodoController::class, 'update'])
    ->name('todos.update');
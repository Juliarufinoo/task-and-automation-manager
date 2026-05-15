<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => redirect()->route('tasks.index'));

Route::resource('tasks', TaskController::class)->only([
    'index', 'create', 'store', 'edit', 'update', 'destroy',
]);

// Custom route to mark a task as completed
Route::patch('tasks/{task}/complete', [TaskController::class, 'complete'])
    ->name('tasks.complete');

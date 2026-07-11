<?php

use App\Http\Controllers\PostsController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('tasks.index');
});

Route::resource('tasks', TaskController::class)->except(['create', 'store'])->names('tasks');

Route::middleware(['auth', 'rol:admin'])->group(function (): void {
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
});

Route::get('/posts', [PostsController::class, 'index'])->name('posts.index');

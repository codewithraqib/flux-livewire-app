<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard-new')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Additional dashboard routes
Route::view('analytics', 'pages.analytics')
    ->middleware(['auth'])
    ->name('analytics');

Route::view('users', 'pages.users')
    ->middleware(['auth'])
    ->name('users.index');

Route::view('projects', 'pages.projects')
    ->middleware(['auth'])
    ->name('projects.index');

Route::view('tasks', 'pages.tasks')
    ->middleware(['auth'])
    ->name('tasks.index');

Route::view('reports', 'pages.reports')
    ->middleware(['auth'])
    ->name('reports.index');

Route::view('settings', 'pages.settings')
    ->middleware(['auth'])
    ->name('settings');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('flux-demo', App\Livewire\FluxDemo::class)
    ->middleware(['auth'])
    ->name('flux-demo');

require __DIR__.'/auth.php';


<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

Route::get('projets', [ProjectController::class, 'index'])
    ->name('projects.index');

Route::get('projets/{project:slug}', [ProjectController::class, 'show'])
    ->name('projects.show');

Route::inertia('a-propos', 'About')->name('about');

Route::inertia('contact', 'Contact')->name('contact');

Route::middleware(['auth', 'verified'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('projets', Admin\ProjectController::class)
            ->except('show')
            ->names('projects')
            ->parameters(['projets' => 'project']);

        // Publier ou dépublier un projet
        Route::patch('projets/{project}/publication', [Admin\ProjectController::class, 'togglePublished'])
            ->name('projects.toggle-published');

        // Monter un projet dans la liste
        Route::patch('projets/{project}/monter', [Admin\ProjectController::class, 'moveUp'])
            ->name('projects.move-up');

        // Descendre un projet dans la liste
        Route::patch('projets/{project}/descendre', [Admin\ProjectController::class, 'moveDown'])
            ->name('projects.move-down');
    });

require __DIR__.'/settings.php';


<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// Accueil
Route::get('/', HomeController::class)->name('home');

// Tableau de bord
Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

// Pages publiques
Route::get('projets', [ProjectController::class, 'index'])
    ->name('projects.index');

Route::get('projets/{project:slug}', [ProjectController::class, 'show'])
    ->name('projects.show');

Route::inertia('a-propos', 'About')->name('about');

Route::inertia('mentions-legales', 'Legal')->name('legal');

// Formulaire de contact
Route::get('contact', [ContactController::class, 'create'])
    ->name('contact');

Route::post('contact', [ContactController::class, 'store'])
    ->middleware('throttle:3,1')
    ->name('contact.store');

// Administration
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

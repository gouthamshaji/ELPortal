<?php

use App\Http\Controllers\AmcRenewalController;
use App\Http\Controllers\AmcTrackerController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EntityController;
use App\Http\Controllers\EntityPersonController;
use App\Http\Controllers\InstallationController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/search', [SearchController::class, 'search'])->name('search')->middleware('permission:view customers');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Account self-deletion route intentionally removed: no user may hard-delete records.

    // Persons (literal routes registered before wildcard {person} to avoid shadowing).
    Route::get('persons', [PersonController::class, 'index'])->name('persons.index')->middleware('permission:view customers');
    Route::get('persons/create', [PersonController::class, 'create'])->name('persons.create')->middleware('permission:create customers');
    Route::post('persons', [PersonController::class, 'store'])->name('persons.store')->middleware('permission:create customers');
    Route::get('persons/{person}', [PersonController::class, 'show'])->name('persons.show')->middleware('permission:view customers');
    Route::get('persons/{person}/edit', [PersonController::class, 'edit'])->name('persons.edit')->middleware('permission:edit customers');
    Route::put('persons/{person}', [PersonController::class, 'update'])->name('persons.update')->middleware('permission:edit customers');
    Route::patch('persons/{person}/toggle', [PersonController::class, 'toggle'])->name('persons.toggle')->middleware('permission:edit customers');

    // Entities
    Route::get('entities', [EntityController::class, 'index'])->name('entities.index')->middleware('permission:view customers');
    Route::get('entities/create', [EntityController::class, 'create'])->name('entities.create')->middleware('permission:create customers');
    Route::post('entities', [EntityController::class, 'store'])->name('entities.store')->middleware('permission:create customers');
    Route::get('entities/{entity}', [EntityController::class, 'show'])->name('entities.show')->middleware('permission:view customers');
    Route::get('entities/{entity}/edit', [EntityController::class, 'edit'])->name('entities.edit')->middleware('permission:edit customers');
    Route::put('entities/{entity}', [EntityController::class, 'update'])->name('entities.update')->middleware('permission:edit customers');
    Route::patch('entities/{entity}/toggle', [EntityController::class, 'toggle'])->name('entities.toggle')->middleware('permission:edit customers');

    // Link / unlink people to an entity
    Route::post('entities/{entity}/persons', [EntityPersonController::class, 'attach'])->name('entities.persons.attach')->middleware('permission:edit customers');
    Route::delete('entities/{entity}/persons/{person}', [EntityPersonController::class, 'detach'])->name('entities.persons.detach')->middleware('permission:edit customers');

    // Branches (create/store nested under an entity)
    Route::get('entities/{entity}/branches/create', [BranchController::class, 'create'])->name('branches.create')->middleware('permission:create customers');
    Route::post('entities/{entity}/branches', [BranchController::class, 'store'])->name('branches.store')->middleware('permission:create customers');
    Route::get('branches/{branch}/edit', [BranchController::class, 'edit'])->name('branches.edit')->middleware('permission:edit customers');
    Route::put('branches/{branch}', [BranchController::class, 'update'])->name('branches.update')->middleware('permission:edit customers');
    Route::patch('branches/{branch}/toggle', [BranchController::class, 'toggle'])->name('branches.toggle')->middleware('permission:edit customers');

    // Products (literal routes before wildcard {product})
    Route::get('products', [ProductController::class, 'index'])->name('products.index')->middleware('permission:view customers');
    Route::get('products/create', [ProductController::class, 'create'])->name('products.create')->middleware('permission:create customers');
    Route::post('products', [ProductController::class, 'store'])->name('products.store')->middleware('permission:create customers');
    Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit')->middleware('permission:edit customers');
    Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update')->middleware('permission:edit customers');
    Route::patch('products/{product}/toggle', [ProductController::class, 'toggle'])->name('products.toggle')->middleware('permission:edit customers');

    // Installations (create/store nested under a branch)
    Route::get('branches/{branch}/installations/create', [InstallationController::class, 'create'])->name('installations.create')->middleware('permission:create customers');
    Route::post('branches/{branch}/installations', [InstallationController::class, 'store'])->name('installations.store')->middleware('permission:create customers');
    Route::get('installations/{installation}', [InstallationController::class, 'show'])->name('installations.show')->middleware('permission:view customers');
    Route::get('installations/{installation}/edit', [InstallationController::class, 'edit'])->name('installations.edit')->middleware('permission:edit customers');
    Route::put('installations/{installation}', [InstallationController::class, 'update'])->name('installations.update')->middleware('permission:edit customers');
    Route::patch('installations/{installation}/toggle', [InstallationController::class, 'toggle'])->name('installations.toggle')->middleware('permission:edit customers');

    // AMC renewals (append-only)
    Route::post('installations/{installation}/renewals', [AmcRenewalController::class, 'store'])->name('amc-renewals.store')->middleware('permission:edit customers');

    // AMC Tracker
    Route::get('amc/tracker', [AmcTrackerController::class, 'index'])->name('amc.tracker')->middleware('permission:view customers');
});

require __DIR__.'/auth.php';

<?php

use App\Http\Controllers\FamilyTreeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FamilyTreeController::class, 'index'])
    ->name('family-tree');

Route::get('/family-tree/add', [FamilyTreeController::class, 'create'])
    ->name('family-tree.create');

Route::post('/family-tree', [FamilyTreeController::class, 'store'])
    ->name('family-tree.store');

Route::get('/family-tree/view/{person}', [FamilyTreeController::class, 'view'])
    ->name('family-tree.view');

Route::get('/family-tree/{person}/edit', [FamilyTreeController::class, 'edit'])
    ->name('family-tree.edit');

Route::put('/family-tree/{person}', [FamilyTreeController::class, 'update'])
    ->name('family-tree.update');

Route::delete('/family-tree/{person}', [FamilyTreeController::class, 'destroy'])
    ->name('family-tree.destroy');

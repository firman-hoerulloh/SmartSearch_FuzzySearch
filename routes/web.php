<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SearchController;

Route::get('/', [SearchController::class, 'index'])->name('search.index');
Route::post('/search', [SearchController::class, 'search'])->name('search.execute');
Route::get('/filter-options', [SearchController::class, 'getFilterOptions'])->name('filter.options');
Route::get('/suggestions', [SearchController::class, 'getSuggestions'])->name('search.suggestions');
Route::get('/dummy', [SearchController::class, 'dummy'])->name('dummy');
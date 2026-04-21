<?php

use App\Http\Controllers\CompanyRuleController;
use App\Http\Controllers\RAGController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| HR Policy Hub
|--------------------------------------------------------------------------
*/

// Dashboard (CRUD)
Route::prefix('dashboard')->name('rules.')->group(function () {
    Route::get('/',              [CompanyRuleController::class, 'index'])  ->name('index');
    Route::post('/',             [CompanyRuleController::class, 'store'])  ->name('store');
    Route::put('/{rule}',        [CompanyRuleController::class, 'update']) ->name('update');
    Route::delete('/{rule}',     [CompanyRuleController::class, 'destroy'])->name('destroy');
});

// Employee chat assistant
Route::prefix('assistant')->name('rag.')->group(function () {
    Route::get('/',     [RAGController::class, 'index'])->name('chat');
    Route::post('/ask', [RAGController::class, 'ask'])  ->name('ask');
});
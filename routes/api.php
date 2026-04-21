<?php

use App\Http\Controllers\RAGController;
use Illuminate\Support\Facades\Route;


Route::post('/ask', [RAGController::class, 'ask']);
<?php

use App\Http\Controllers\AllocationController;
use App\Http\Controllers\AllocationRuleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GraphController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('transactions', TransactionController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
Route::resource('categories', CategoryController::class);
Route::resource('allocation-rules', AllocationRuleController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']); 

Route::get('/api/masters', [MasterController::class, 'index'])->name('api.masters');
Route::get('/allocations/preview', [AllocationController::class, 'preview'])->name('allocations.preview');
Route::get('/graph', [GraphController::class,'index'])->name('graph.index');
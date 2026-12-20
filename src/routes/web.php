<?php

use App\Http\Controllers\AllocationController;
use App\Http\Controllers\AllocationRuleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InputController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('transactions', TransactionController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
Route::resource('categories', CategoryController::class);
Route::resource('allocation-rules', AllocationRuleController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']); 

Route::get('/input',[InputController::class, 'index'])->name('input.index');
Route::post('/input', [InputController::class, 'store'])->name('input.store');
Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
Route::put('/history/{id}', [HistoryController::class, 'update'])->name('history.update');
Route::delete('/history/{id}', [HistoryController::class, 'destroy'])->name('history.destroy');
Route::get('/api/masters', [MasterController::class, 'index'])->name('api.masters');
Route::get('/allocations/preview', [AllocationController::class, 'preview'])->name('allocations.preview');

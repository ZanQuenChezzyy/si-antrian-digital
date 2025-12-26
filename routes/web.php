<?php

use App\Http\Controllers\QueueController;
use Illuminate\Support\Facades\Route;

Route::get('/', [QueueController::class, 'index'])->name('home');
Route::get('/antrian', [QueueController::class, 'queue'])->name('queue.index');
Route::post('/antrian/get', [QueueController::class, 'getQueue'])->name('queue.get');
Route::get('/antrian/print/{id}', [QueueController::class, 'printQueue'])->name('queue.print');
Route::get('/lihat-antrian', [QueueController::class, 'displayIndex'])->name('queue.display');
Route::get('/api/called-queues', [QueueController::class, 'getCalledQueues']);
Route::get('/api/active-queues', [QueueController::class, 'getActiveQueues']);

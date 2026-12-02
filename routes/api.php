<?php

use App\Http\Controllers\Api\CatatanController;
use Illuminate\Support\Facades\Route;

// Menghasilkan 5 endpoint:
// GET /api/catatan, POST /api/catatan, GET /api/catatan/{id},
// PUT|PATCH /api/catatan/{id}, DELETE /api/catatan/{id}
Route::apiResource('catatan', CatatanController::class)
    ->parameters(['catatan' => 'catatan']);

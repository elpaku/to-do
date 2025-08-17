<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TaskApiController;

Route::middleware('auth:sanctum')->get('/tasks', [TaskApiController::class, 'index']);

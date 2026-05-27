<?php 
use App\Http\Controllers\Api\TodoApiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::apiResource('todos', TodoController::class);
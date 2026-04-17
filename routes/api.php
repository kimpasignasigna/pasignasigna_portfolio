<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BiodataController;

Route::apiResource('biodata', BiodataController::class);

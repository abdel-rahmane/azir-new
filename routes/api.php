<?php

use App\Http\Controllers\Api\TrackingController;
use Illuminate\Support\Facades\Route;

Route::post('/track', [TrackingController::class, 'store'])->middleware('throttle:60,1');

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Route::get('/test',function(){
//     return "helo";
// });

Route::prefix('v1')->group(function () {
    Route::post('/telemetry', [App\Http\Controllers\Api\TelemetryController::class, 'store']);
    Route::get('/telemetry-data', [App\Http\Controllers\Api\TelemetryController::class, 'handleGetRequest']);
});

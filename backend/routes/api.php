<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WizardController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Not throttled: during SSR every visitor's request comes from the Nuxt server's IP,
// and the response is static and publicly cacheable anyway.
Route::get('/wizard/config', [WizardController::class, 'config']);
Route::post('/wizard/submit', [WizardController::class, 'submit'])
    ->middleware('throttle:5,60,wizard-submit');
Route::get('/wizard/submission/{id}', [WizardController::class, 'getSubmission'])
    ->middleware('throttle:60,1,wizard-submission');
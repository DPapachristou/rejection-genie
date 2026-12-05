<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WizardController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/wizard/config', [WizardController::class, 'config'])
    ->middleware('throttle:60,1,wizard-config');
Route::post('/wizard/submit', [WizardController::class, 'submit'])
    ->middleware('throttle:5,60,wizard-submit');
Route::get('/wizard/submission/{id}', [WizardController::class, 'getSubmission'])
    ->middleware('throttle:60,1,wizard-submission');
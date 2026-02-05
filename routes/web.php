<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CVController;
use App\Http\Controllers\JobController;

Route::get('/cv', function () {
    return view('cv.form');
});

Route::post('/cv/generate', [CVController::class,'generate'])->name('cv.generate');
Route::post('/cv/download', [CVController::class,'download'])->name('cv.download');
Route::post('/jobs/suggest', [JobController::class,'suggest'])->name('jobs.suggest');

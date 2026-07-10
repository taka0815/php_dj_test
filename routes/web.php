<?php

use App\Http\Controllers\SampleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dj');
});

Route::get('/api/samples', [SampleController::class, 'index']);
Route::get('/api/sample/{name}', [SampleController::class, 'show'])
    ->where('name', '[a-z\-]+');

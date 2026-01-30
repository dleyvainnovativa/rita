<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.request');
});
Route::get('/request', function () {
    return view('pages.warehouse');
});
Route::get('/almacen', function () {
    return view('pages.requests');
});
Route::post('/employees/search', [PageController::class, 'search']);

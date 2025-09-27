<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Retourner les messages en JSON
    return DB::table('messages')->get();
});

// Optionnel : une route séparée juste pour tester
Route::get('/hello', function () {
    return DB::table('messages')->get();
});
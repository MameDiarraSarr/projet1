<?php
use App\Http\Controllers\EtablissementController;
use App\Http\Controllers\HelloController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('etablissements', EtablissementController::class);




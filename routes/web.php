<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TemarioController;

Route::get('/', function () {
    return view('welcome');
});
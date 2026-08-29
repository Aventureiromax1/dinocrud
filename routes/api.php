<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\apiDinossauros;

Route::apiResource('dinossauros', apiDinossauros::class);

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrmController;

Route::get('consultaOrm', [OrmController::class, 'consulta']);
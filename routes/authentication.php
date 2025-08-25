<?php

use App\Http\Controllers\Authentication\AuthenticationController;

Route::get('/', [AuthenticationController::class, 'index'])->name('authentication.index');

<?php

namespace App\Http\Controllers\Authentication;

use App\Http\Controllers\Controller;
use Inertia\Inertia;

class AuthenticationController extends Controller
{
    /**
     * Exibe a tela de login.
     *
     * @return \Inertia\Response
     */
    public function index()
    {
        return Inertia::render('Authentication/Login/index');
    }
}

<?php

namespace App\Http\Controllers;

class RedirectController extends Controller
{
    public function index()
    {
        return auth()->check()
            ? redirect()->route('goals.index')
            : redirect()->route('login');
    }
}

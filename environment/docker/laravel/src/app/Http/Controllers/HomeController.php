<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View; // Import the View class

class HomeController extends Controller
{
    /**
     * Show the application's main landing page.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        // Returns the 'home' Blade view.
        // Change 'home' to 'main' or whatever your main view file is named, if different.
        return view('home');
    }
}

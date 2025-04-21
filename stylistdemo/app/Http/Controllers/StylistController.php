<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class StylistController extends Controller
{
    /**
     * Display the main stylist application page.
     *
     * @return View
     */
    public function index(): View
    {
        return view('stylist');
    }
}

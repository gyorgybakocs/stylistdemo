<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;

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

    public function selectPersona(Request $request)
    {
        $request->validate([
            'persona' => ['required', 'in:trendy,classic']
        ]);

        session(['chat_persona' => $request->input('persona')]);

        return back()->with('success', 'Persona selected.');
    }
}

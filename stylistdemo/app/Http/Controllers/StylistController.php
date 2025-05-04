<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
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
        $activePersonaKey = Session::get('chat_persona', 'default');
        $settings = null;

        return view('stylist',  [
            'activePersonaKey' => $activePersonaKey,
        ]);
    }

    public function wardrobe(): View
    {
        $activePersonaKey = Session::get('chat_persona', 'default');

        return view('wardrobe',  [
            'activePersonaKey' => $activePersonaKey,
        ]);
    }

    public function selectPersona(Request $request): RedirectResponse
    {
        $request->validate([
            'persona' => ['required', 'in:default,trendy,classic']
        ]);

        $persona = $request->input('persona');

        Session::put('chat_persona', $persona);
        Session::put('chat_persona_name', config('personas.' . $persona . '.name', 'General Assistant'));
        Session::remove('chat_history');

        app()->make(ChatController::class)->clearChat($request);

        return back()->with('success', 'Persona selected.');
    }
}

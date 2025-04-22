<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PersonaSetting;

class PersonaSettingsController extends Controller
{
    public function storeOrUpdate(Request $request)
    {
        $validated = $request->validate([
            'gender' => ['nullable', 'in:male,female,nonbinary'],
            'age' => ['nullable', 'integer', 'min:0', 'max:120'],
            'body_type' => ['nullable', 'string'],
            'height_cm' => ['nullable', 'integer', 'min:50', 'max:250'],
            'occupation' => ['nullable', 'string'],
            'lifestyle' => ['nullable', 'string'],
            'preferred_style' => ['nullable', 'string'],
            'favorite_colors' => ['nullable', 'string'],
            'avoid_things' => ['nullable', 'string'],
            'open_to_change' => ['nullable', 'boolean'],
            'brands_or_icons' => ['nullable', 'string'],
            'impressing_who' => ['nullable', 'string'],
            'tone' => ['nullable', 'in:friendly,motivational,professional'],
        ]);

        $settings = PersonaSetting::updateOrCreate(
            ['user_id' => Auth::id()],
            $validated
        );

        return back()->with('success', 'Persona settings saved.');
    }
}

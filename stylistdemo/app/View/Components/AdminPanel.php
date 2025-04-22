<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\PersonaSetting;
use Illuminate\Support\Facades\Auth;

class AdminPanel extends Component
{
    public function __construct()
    {
    }

    public function render()
    {
        $settings = null;

        if (Auth::check()) {
            $settings = PersonaSetting::firstOrNew([
                'user_id' => Auth::id(),
            ]);
        }

        return view('components.admin-panel', [
            'settings' => $settings
        ]);
    }
}

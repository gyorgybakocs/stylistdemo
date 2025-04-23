<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\PersonaSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AdminPanel extends Component
{
    /**
     * The currently active persona key.
     * Public properties are automatically available in the component's view.
     *
     * @var string
     */
    public string $activePersonaKey;

    /**
     * User settings, if available. Also automatically available in view.
     *
     * @var PersonaSetting|null
     */
    public ?PersonaSetting $settings;

    /**
     * Create a new component instance.
     * Accepts the active persona key passed from the parent view.
     *
     * @param string|null $activePersonaKey The key passed via :activePersonaKey attribute
     */
    public function __construct(string $activePersonaKey = null)
    {
        $this->activePersonaKey = $activePersonaKey ?? Session::get('chat_persona', 'default');

        $this->settings = null;
        if (Auth::check()) {
            $this->settings = PersonaSetting::firstOrNew([
                'user_id' => Auth::id(),
            ]);
        }
    }

    public function render()
    {
        return view('components.admin-panel');
    }
}

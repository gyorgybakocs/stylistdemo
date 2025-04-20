<?php

namespace App\View\Components\Auth;

use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class LoginForm extends Component
{
    public string $action;

    /**
     * Create a new component instance.
     *
     * @param string $action The form action route.
     * @return void
     */
    public function __construct(string $action = '')
    {
        $this->action = $action ?: route('login'); // Default to 'login' route
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render(): View
    {
        // Points to the component's Blade view
        return view('components.auth.login-form');
    }
}

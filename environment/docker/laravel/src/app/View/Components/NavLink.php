<?php

namespace App\View\Components;

use Illuminate\View\Component;

class NavLink extends Component
{
    public $route;
    public $active;

    public function __construct($route, $active = null)
    {
        $this->route = $route;
        $this->active = $active ?? request()->routeIs($route);
    }

    public function render()
    {
        return view('components.nav-link');
    }
}

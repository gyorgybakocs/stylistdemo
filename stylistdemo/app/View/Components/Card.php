<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Card extends Component
{
    public $title;
    public $showChatControls;

    public function __construct($title, $showChatControls = false)
    {
        $this->title = $title;
        $this->showChatControls = $showChatControls;
    }

    public function render()
    {
        return view('components.card');
    }
}

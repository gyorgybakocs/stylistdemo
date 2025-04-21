<?php

namespace App\View\Components\Chat;

use Illuminate\View\Component;

class ChatOutputs extends Component
{
    public function __construct()
    {
    }

    public function render()
    {
        return view('components.chat.chat-outputs');
    }
}

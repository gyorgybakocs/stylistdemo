<?php

namespace App\View\Components\Chat;

use Illuminate\View\Component;

class ChatInput extends Component
{
    public function __construct()
    {
        //
    }

    public function render()
    {
        return view('components.chat.chat-input');
    }
}

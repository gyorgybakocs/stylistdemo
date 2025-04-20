<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PersonaSelector extends Component
{
    // Example property to pass available personas or current selection
    // public $personas;
    // public $selectedPersona;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(/* $personas = [], $selectedPersona = null */)
    {
        // $this->personas = $personas;
        // $this->selectedPersona = $selectedPersona;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render(): View
    {
        // Points to resources/views/components/persona-selector.blade.php
        return view('components.persona-selector');
    }
}

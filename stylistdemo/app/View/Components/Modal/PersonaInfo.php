<?php

namespace App\View\Components\Modal;

use Illuminate\View\Component;
use Illuminate\Support\Facades\File;

class PersonaInfo extends Component
{
    public string $id;
    public string $title;
    public string $content;

    public function __construct(string $id, string $title, string $htmlPath)
    {
        $this->id = $id;
        $this->title = $title;

        $path = resource_path("html/{$htmlPath}");
        $this->content = File::exists($path)
            ? File::get($path)
            : '<p class="text-danger">Content not found.</p>';
    }

    public function render()
    {
        return view('components.modal.persona-info');
    }
}

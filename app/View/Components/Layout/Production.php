<?php

namespace App\View\Components\Layout;

use Illuminate\View\Component;

class Production extends Component
{
    public ?string $title;

    public function __construct(?string $title = null)
    {
        $this->title = $title;
    }

    public function render()
    {
        return view('layouts.production');
    }
}

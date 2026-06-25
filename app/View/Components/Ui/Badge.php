<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class Badge extends Component
{
    public string $variant;
    public string $size;

    public function __construct(string $variant = 'default', string $size = 'md')
    {
        $this->variant = $variant;
        $this->size = $size;
    }

    public function render()
    {
        return view('components.ui.badge');
    }
}

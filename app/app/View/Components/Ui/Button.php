<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class Button extends Component
{
    public string $tag;
    public string $variant;
    public string $size;

    public function __construct(string $tag = 'a', string $variant = 'primary', string $size = 'md')
    {
        $this->tag = $tag;
        $this->variant = $variant;
        $this->size = $size;
    }

    public function render()
    {
        return view('components.ui.button');
    }
}

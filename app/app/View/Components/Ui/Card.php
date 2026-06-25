<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class Card extends Component
{
    public bool $hover;
    public string $padding;

    public function __construct(bool $hover = false, string $padding = 'md')
    {
        $this->hover = $hover;
        $this->padding = $padding;
    }

    public function render()
    {
        return view('components.ui.card');
    }
}

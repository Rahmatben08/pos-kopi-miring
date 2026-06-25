<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class Alert extends Component
{
    public string $variant;
    public ?string $title;
    public bool $dismissible;

    public function __construct(string $variant = 'info', ?string $title = null, bool $dismissible = false)
    {
        $this->variant = $variant;
        $this->title = $title;
        $this->dismissible = $dismissible;
    }

    public function render()
    {
        return view('components.ui.alert');
    }
}

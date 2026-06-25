<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class Tabs extends Component
{
    public array $tabs;

    public function __construct(array $tabs = [])
    {
        $this->tabs = $tabs;
    }

    public function render()
    {
        return view('components.ui.tabs');
    }
}

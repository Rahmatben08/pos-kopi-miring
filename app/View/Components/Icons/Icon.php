<?php

namespace App\View\Components\Icons;

use Illuminate\View\Component;

class Icon extends Component
{
    public string $name;
    public bool $filled;
    public string $class;

    public function __construct(string $name, bool $filled = false, string $class = 'text-[24px]')
    {
        $this->name = $name;
        $this->filled = $filled;
        $this->class = $class;
    }

    public function render()
    {
        return view('components.icons.icon');
    }
}

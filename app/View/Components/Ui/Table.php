<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class Table extends Component
{
    public array $headers;
    public bool $striped;
    public bool $hover;

    public function __construct(array $headers = [], bool $striped = true, bool $hover = true)
    {
        $this->headers = $headers;
        $this->striped = $striped;
        $this->hover = $hover;
    }

    public function render()
    {
        return view('components.ui.table');
    }
}

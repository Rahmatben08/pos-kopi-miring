<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class Modal extends Component
{
    public bool $show;
    public string $size;
    public ?string $title;

    public function __construct(bool $show = false, string $size = 'md', ?string $title = null)
    {
        $this->show = $show;
        $this->size = $size;
        $this->title = $title;
    }

    public function render()
    {
        return view('components.ui.modal');
    }
}

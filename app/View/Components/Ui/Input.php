<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class Input extends Component
{
    public ?string $label;
    public ?string $name;
    public string $type;
    public string $placeholder;
    public bool $required;
    public $value;

    public function __construct(?string $label = null, ?string $name = null, string $type = 'text', string $placeholder = '', bool $required = false, $value = null)
    {
        $this->label = $label;
        $this->name = $name;
        $this->type = $type;
        $this->placeholder = $placeholder;
        $this->required = $required;
        $this->value = $value;
    }

    public function render()
    {
        return view('components.ui.input');
    }
}

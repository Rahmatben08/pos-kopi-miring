<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class Select extends Component
{
    public ?string $label;
    public ?string $name;
    public string $placeholder;
    public array $options;
    public bool $required;
    public $value;

    public function __construct(?string $label = null, ?string $name = null, string $placeholder = 'Pilih opsi...', array $options = [], bool $required = false, $value = null)
    {
        $this->label = $label;
        $this->name = $name;
        $this->placeholder = $placeholder;
        $this->options = $options;
        $this->required = $required;
        $this->value = $value;
    }

    public function render()
    {
        return view('components.ui.select');
    }
}

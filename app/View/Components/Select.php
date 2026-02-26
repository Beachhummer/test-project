<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Select extends Component
{
    public string $name;
    public array $options;
    public mixed $selected;
    public ?string $label;

    /**
     * Create a new component instance.
     */
    public function __construct(string $name, array $options = [], ?string $label = null, mixed $selected = null, )
    {
        $this->name = $name;
        $this->options = $options;
        $this->label = $label;
        $this->selected = $selected;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.factory.select');
    }
}

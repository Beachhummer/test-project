<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Table extends Component
{
    public array $titles;
    public array $rows;
    public array $items;
    public bool $editable;
    public ?string $id;
    /**
     * Create a new component instance.
     */
    public function __construct(array $titles, array $rows = [], array $items = [], bool $editable = false, ?string $id = null)
    {
        $this->titles = $titles;
        $this->rows = $rows;
        $this->items = $items;
        $this->editable = $editable;
        $this->id = $id;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.factory.table');
    }
}

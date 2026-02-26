<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CarListing extends Component
{
    public array $cars;
    public string $dateRange;
    /**
     * Create a new component instance.
     */
    public function __construct(array $cars = [], string $dateRange = '')
    {
        $this->cars = $cars;
        $this->dateRange = $dateRange;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.public.car-listing');
    }
}

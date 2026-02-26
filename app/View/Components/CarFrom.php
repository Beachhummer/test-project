<?php

namespace App\View\Components;

use App\Enums\CarEngine;
use App\Enums\CarModel;
use App\Enums\CarStatus;
use App\Enums\CarTransmission;
use App\Enums\CarType;
use App\Models\Car;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CarFrom extends Component
{
  public array $model;
  public array $type;
  public array $engine;
  public array $transmission;
  public array $status;
  public ?Car $car;

  /**
   * Create a new component instance.
   */
    public function __construct(?Car $car = null)
    {
      $this->model = CarModel::options();
      $this->type = CarType::options();
      $this->engine = CarEngine::options();
      $this->transmission = CarTransmission::options();
      $this->status = CarStatus::options();
      $this->car = $car;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.car');
    }
}

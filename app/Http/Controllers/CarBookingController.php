<?php

namespace App\Http\Controllers;

use App\Enums\CarStatus;
use App\Models\Address;
use App\Models\Booking;
use App\Models\Car;
use App\Models\CarBooking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CarBookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
      $dateRange = $request->input('date-range');

      return view('landing', [
          'dateRange' => $dateRange,
          'cars' => $this->carsAvailableAtDate($dateRange),
          'scrollTo' => 'cars'
          ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Car $car, Request $request)
    {
        // check still available
        $dateRange = $request->input('date_range');
        list($startDate, $endDate) = split_date_range($dateRange);

        $car = $this->carsAvailableAtDate($dateRange, $car);

        if (empty($car))
          return view('landing',['success' => 0, 'msg' => 'We sorry this car allready taken']);

        $car = $car[0];

        $user = User::where('email', $request->input('email'));

        if (!$user->exists()) {
          $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
          ]);
        }

        $user = $user->first();

        $address = Address::create( [
            'user_id' => $user->id,
            'country' => $request->input('country'),
            'state' => $request->input('state') ?? null,
            'postcode' => $request->input('postcode'),
            'city' => $request->input('city'),
            'street' => $request->input('street'),
        ]);

        $booking = Booking::create( [
            'user_id' => $user->id,
            'addresses_id' => $address->id,
            'car_id' => $car->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'daily_price' => $car->daily_price,
        ]);

        return view('landing',['success' => 1]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car, Request $request)
    {
      $dateRange = $request->query('dateRange');

      $days = $this->calculateDays($dateRange);

      return view(
        'landing',
        [
                'car' => $car,
                'dateRange' => $dateRange,
                'days' => $days,
                'fullPrice' => $this->calcFullPrice($car,$days),
                'scrollTo' => 'booking'
              ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CarBooking $carBooking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CarBooking $carBooking)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CarBooking $carBooking)
    {
        //
    }

    private function carsAvailableAtDate(string $dateRange, ?Car $car = null): Car|array
    {
      list($startDate, $endDate) = split_date_range($dateRange);

      $query = Car::where('status', CarStatus::ACTIVE->value)
          ->whereDoesntHave('bookings', function ($query) use ($startDate, $endDate) {
              $query->where('start_date', '<=', $endDate)
                    ->where('end_date', '>=', $startDate);
          });

      if ($car !== null)
          $query->where('id', $car->id);

      return $query->get()->all();
    }

    private function calculateDays(string $dateRange): int
    {
        list($from, $to) = explode(' - ', $dateRange);

        $start = Carbon::createFromFormat('d/m/Y', $from);
        $end   = Carbon::createFromFormat('d/m/Y', $to);

        return $start->diffInDays($end);
    }

    private function calcFullPrice(Car $car, $days): float
    {
      return $car->daily_price * $days;
    }


}

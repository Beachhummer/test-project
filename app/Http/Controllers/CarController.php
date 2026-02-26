<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $cars = Car::all()->toArray();

      return view('cars', ['cars' => $cars]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create-car', ['js' => 'create.car.js']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      $car = Car::create([
        'model' => request('model'),
        'type' => request('type'),
        'engine' => request('engine'),
        'transmission' => request('transmission'),
        'reg_number' => request('reg_number'),
        'daily_price' => request('daily_price'),
        'status' => request('status')
      ]);

      $car->storeImage($request);

      return redirect()->route('cars.list')->with('success', 'Car created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
      //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Car $car)
    {
        return view('update-car', [
            'car' => $car,
            'js' => 'update.car.js'
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Car $car)
    {
      $car->update([
        'model' => $request->input('model'),
        'type' => $request->input('type'),
        'engine' => $request->input('engine'),
        'transmission' => $request->input('transmission'),
        'reg_number' => $request->input('reg_number'),
        'daily_price' => $request->input('daily_price'),
        'status' => $request->input('status')
      ]);

      $car->storeImage($request);

      return view('update-car', ['car' => $car, 'js' => 'update.car.js']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        //
    }

    public function removeImage(Car $car)
    {
        $car->removeImage();

        return response()->json([
            'success' => 1,
        ], 200);
    }
}

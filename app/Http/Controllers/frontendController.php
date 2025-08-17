<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Rental;
use App\Models\AgentApplication;

class frontendController extends Controller
{
    //

    public function home()
    {
        return view('index');
    }
    public function carDetails($slug)
    {

        $car = Car::with('agent')->where('slug', $slug)->firstOrFail();
        $bestCars = Car::latest()->take(5)->get();

        return view('carDetails', compact('car', 'bestCars'));
    }


    public function about()
    {
        return view('about');
    }

    public function rentCar(Request $request, Car $car)
    {


        // If car already rented
        if ($car->status === 'rented') {
            return back()->with('error', 'This car is already rented.');
        }

        Rental::create([
            'user_id' => auth()->id(),
            'car_id' => $car->id,
            'start_date' => $request->fromDate,
            'end_date' => $request->toDate,
            'status' => 'active',
            'price' => $request->total_price
        ]);

        // // Update car status
        // $car->update(['status' => 'rented']);

        return back()->with('success', 'Car rented successfully!');
    }

    public function contact()
    {
        return view('contact');
    }
    // public function carList()
    // {
    //     return view('car_listing');
    // }




    public function carList(Request $request)
    {
        // Filter parameters
        $brand = $request->input('brand');
        $color = $request->input('color');

        // Base query
        $query = Car::with('agent');

        if ($brand) {
            $query->where('brand', $brand);
        }

        if ($color) {
            $query->where('color', $color);
        }

        $cars = $query->get();

        // Dropdown lists
        $brands = Car::select('brand')->distinct()->pluck('brand');
        $colors = Car::select('color')->distinct()->pluck('color');

        return view('car_listing', compact('cars', 'brands', 'colors'));
    }

    public function agent_registration()
    {

        return view('agent_registration');
    }

    // store form data
    public function agentStore(Request $request)
    {


        // only the fields we want to save
        $data = $request->only([
            'full_name',
            'email',
            'phone',
            'address',
            'nid_passport',
            'company_name',
            'experience'
        ]);

        // file upload
        if ($request->hasFile('trade_license')) {
            $data['trade_license'] = $request->file('trade_license')->store('trade_licenses', 'public');
        }

        // Status will automatically default to 'pending'
        AgentApplication::create($data);

        return redirect()->back()->with('success', 'Application submitted successfully! Please wait for admin approval.');
    }
}

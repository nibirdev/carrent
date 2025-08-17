<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Car;
use App\Models\User;
use App\Models\Rental;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


use Illuminate\Support\Facades\Hash;


class AgentController extends Controller
{
    //






    public function Agentdashboard()
    {

        $agentId = Auth::id(); // currently logged-in agent

        // Total cars by this agent
        $totalCars = Car::where('agent_id', $agentId)->count();

        // Unique brands
        $uniqueBrands = Car::where('agent_id', $agentId)->distinct('brand')->count('brand');

        // Total rented cars (only rentals of this agent's cars)
        $totalRented = Rental::whereHas('car', function ($query) use ($agentId) {
            $query->where('agent_id', $agentId);
        })->count();

        // Total earnings (sum of rental price)
        $totalEarnings = Rental::whereHas('car', function ($query) use ($agentId) {
            $query->where('agent_id', $agentId);
        })->sum('price');










        // Get top 5 brands by rental count
        $data = Rental::join('cars', 'rentals.car_id', '=', 'cars.id')
            ->select('cars.brand', DB::raw('count(*) as total'))
            ->groupBy('cars.brand')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        // Pass labels and counts to Blade
        $brands = $data->pluck('brand')->toArray();
        $counts = $data->pluck('total')->toArray();

        // Monthly rental counts for current year
        $monthlyData = Rental::select(
            DB::raw('MONTH(start_date) as month'),
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('start_date', Carbon::now()->year)
            ->groupBy(DB::raw('MONTH(start_date)'))
            ->orderBy(DB::raw('MONTH(start_date)'))
            ->get();

        // Convert to arrays for chart
        $months = [];
        $rentCounts = [];

        for ($i = 1; $i <= 12; $i++) {
            $months[] = Carbon::create()->month($i)->format('M'); // Jan, Feb, etc.
            $rentCounts[] = $monthlyData->firstWhere('month', $i)->total ?? 0;
        }



        return view('agent.agent_dashboard', compact('brands', 'counts', 'months', 'rentCounts', 'totalCars', 'uniqueBrands', 'totalRented', 'totalEarnings'));
    }
    public function agentlogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
    public function addCarPage()
    {
        return view('agent.addCars');
    }

    public function store(Request $request)
    {
        // $request->validate([
        //     'car_name' => 'required|string|max:255',
        //     'daily_rent_price' => 'required|numeric|min:0',
        //     'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        //     'color' => 'required|string',
        //     'year' => 'required|digits:4|integer',
        //     'type' => 'required|string',
        //     'model' => 'required|string',
        //     'people' => 'required|integer|min:1',
        //     'speed' => 'required|integer|min:0',

        // ]);

        // // Upload image
        $imagePath = $request->file('image')->store('car_images', 'public');


        // Create car
        $car = new Car();
        $car->agent_id = Auth::id(); // Logged-in agent
        $car->car_name = $request->car_name;
        $car->slug = Str::slug($request->car_name . '-' . uniqid());
        $car->daily_rent_price = $request->daily_rent_price;
        $car->image = $imagePath;
        $car->color = $request->color;
        $car->year = $request->year;
        $car->type = $request->type;
        $car->model = $request->model;
        $car->brand = $request->brand;
        $car->people = $request->people;
        $car->speed = $request->speed;
        $car->latitude = $request->latitude;
        $car->longitude = $request->longitude;
        $car->status = 'available'; // default
        $car->is_verified = false;  // default
        $car->save();


        return redirect()->back()->with('success', 'Car uploaded successfully!');
    }

    public function chat()
    {
        // Only users with role 'admin'
        $admins = User::where('role', 'admin')->get();

        return view('agent.chats', compact('admins'));
    }

    //setting edit
    public function edit()
    {
        $agent = Auth::user();
        return view('agent.agent_setting', compact('agent'));
    }


    public function update(Request $request)
    {
        $agent = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'photo' => 'nullable|image|max:2048',
        ]);

        // Prepare data for update
        $data = $request->only('name', 'username', 'phone', 'address');

        // Handle profile photo upload
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos', 'public');
            $data['photo'] = $path;
        }

        // Update user
        $agent->update($data);

        return back()->with('success', 'Profile updated successfully!');
    }


    public function updatePassword(Request $request)
    {
        $agent = Auth::user();

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, $agent->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $agent->password = Hash::make($request->new_password);
        $agent->save();

        return back()->with('success', 'Password changed successfully!');
    }

    //All Cars Section
    public function allCar()
    {
        // Show only the agent's cars if the logged user is agent
        if (Auth::user()->role === 'agent') {
            $cars = Car::where('agent_id', Auth::id())->latest()->get();
        } else {
            $cars = Car::latest()->get();
        }

        return view('agent.all_cars', compact('cars'));
    }


    public function editCar(Car $car)
    {
        return view('agent.car_edit', compact('car'));
    }



    public function carsUpdate(Request $request, Car $car)
    {
        // Validate inputs
        $request->validate([
            'car_name'        => 'required|string|max:255',
            'daily_rent_price' => 'required|numeric|min:0',
            'color'           => 'required|string|max:50',
            'year'            => 'required|digits:4|integer|min:1900|max:' . date('Y'),
            'type'            => 'required|string|max:100',
            'model'           => 'required|string|max:100',
            'brand'           => 'required|string|max:100',
            'people'          => 'required|integer|min:1',
            'speed'           => 'required|integer|min:1',
            'latitude'        => 'nullable|numeric|between:-90,90',
            'longitude'       => 'nullable|numeric|between:-180,180',
            'status'          => 'required|in:available,rented,maintenance',
            'image'           => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($car->image && Storage::disk('public')->exists($car->image)) {
                Storage::disk('public')->delete($car->image);
            }

            // Store new image
            $path = $request->file('image')->store('cars', 'public');
            $car->image = $path;
        }

        // Update car data
        $car->update([
            'car_name'         => $request->car_name,
            'slug'             => \Str::slug($request->car_name),
            'daily_rent_price' => $request->daily_rent_price,
            'color'            => $request->color,
            'year'             => $request->year,
            'type'             => $request->type,
            'model'            => $request->model,
            'brand'            => $request->brand,
            'people'           => $request->people,
            'speed'            => $request->speed,
            'latitude'         => $request->latitude,
            'longitude'        => $request->longitude,
            'status'           => $request->status
        ]);

        return redirect()->route('agent.all_cars')->with('success', 'Car updated successfully.');
    }

    public function carDestroy(Car $car)
    {
        if ($car->image && file_exists(storage_path('app/public/' . $car->image))) {
            unlink(storage_path('app/public/' . $car->image));
        }
        $car->delete();

        return back()->with('success', 'Car deleted successfully!');
    }
}

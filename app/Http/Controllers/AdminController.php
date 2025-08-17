<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;


use Illuminate\Http\Request;
use App\Models\Chat;
use App\Models\User;
use App\Models\Rental;
use App\Models\Car;
use App\Models\AgentApplication;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    //
    public function Admindashboard()
    {
        $totalRentals = Rental::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalCars = Car::count();
        $totalEarnings = Rental::sum('price');

        $last5Rentals = Rental::with(['car', 'user'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalRentals',
            'totalUsers',
            'totalCars',
            'totalEarnings',
            'last5Rentals'
        ));
    }

    public function Adminlogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function chat()
    {
        // Get the currently logged-in user (could be agent or admin)
        $currentUser = Auth::user();

        if (!$currentUser) {
            return redirect()->route('login')->withErrors('You must be logged in.');
        }

        $userId = $currentUser->id;

        // Fetch all chats where current user is sender or receiver
        $chats = Chat::with(['sender', 'receiver'])
            ->where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->latest()
            ->get()
            ->unique(function ($chat) use ($userId) {
                return $chat->sender_id == $userId ? $chat->receiver_id : $chat->sender_id;
            });


        // Optional: fetch other users to show in chat list (filter by role if needed)
        $users = User::where('id', '!=', $userId)->get(); // all users except current one

        return view('admin.chats', compact('chats', 'users', 'currentUser'));
    }


    //setting

    //setting edit
    public function edit()
    {
        $agent = Auth::user();
        return view('admin.agent_setting', compact('agent'));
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

    public function rental()
    {
        $rentals = Rental::with(['car', 'user', 'agent'])->latest()->get();
        return view('admin.rentals', compact('rentals'));
    }

    public function agent()
    {
        $agents = User::where('role', 'agent')->get();
        return view('admin.agents', compact('agents'));
    }

    public function agentApplication()
    {
        $applications = AgentApplication::latest()->get();
        return view('admin.agent_registration', compact('applications'));
    }

    public function approve($id)
    {
        // 1. Update application status
        $application = AgentApplication::findOrFail($id);
        $application->status = 'approved';
        $application->save();

        // 2. Create corresponding User record
        // Check if a user with this email already exists or not
        $existingUser = User::where('email', $application->email)->first();

        if (!$existingUser) {
            User::create([
                'name'     => $application->full_name,
                'username' => strtolower(str_replace(' ', '_', $application->full_name)),  // or any other unique username
                'email'    => $application->email,
                'password' => Hash::make('111'),
                'role'     => 'agent',
                'status'   => 'active'
            ]);
        }

        return back()->with('success', 'Agent Approved and User Created');
    }
}

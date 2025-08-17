<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\Rental;

class UserController extends Controller
{

    public function dashboard()
    {
        $user = Auth::user();
        $role = $user->role;

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'agent') {
            return redirect()->route('agent.dashboard');
        }

        // Dynamic stats for normal user
        $totalRent = $user->rentals()->count();

        $totalSpend = $user->rentals()->sum('price');  // assuming 'price' in rentals table

        $running = $user->rentals()
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->count();

        return view('dashboard', compact(
            'totalRent',
            'totalSpend',
            'running'
        ));
    }


    public function user_logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();


        return redirect('/');
    }

    public function editSettings()
    {
        $user = auth()->user();
        return view('user_setting', compact('user'));
    }

    public function updateSettings(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|max:255',
            'username' => 'required|max:255',
            'phone' => 'nullable|max:20',
            'address' => 'nullable|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg',
        ]);

        if ($request->hasFile('photo')) {
            $file = $request->photo;
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/profile'), $fileName);
            $user->photo = '/uploads/profile/' . $fileName;
        }

        $user->name = $request->name;
        $user->username = $request->username;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->save();

        return back()->with('success', 'Settings updated successfully.');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed'
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect!');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password changed successfully!');
    }


    public function userRentals()
    {
        $user = auth()->user();

        $rentals = $user->rentals; // Relationship: user hasMany rentals

        $now = Carbon::now();

        $current = $rentals->where('start_date', '<=', $now)
            ->where('end_date', '>=', $now);

        $future = $rentals->where('start_date', '>', $now);

        $previous = $rentals->where('end_date', '<', $now);

        return view('user_booking', compact('current', 'future', 'previous'));
    }
}

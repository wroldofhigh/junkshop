<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Hash;
use App\Models\User;

class AdminLoginController extends Controller
{

    public function index()
        {
            // Check if the user is already authenticated
            if (Auth::check()) {
                // If authenticated and 2FA is not done, redirect to 2FA page
                if (!session('two_factor_authenticated')) {
                    return redirect()->route('admin.twofactor.index');
                }
    
                // If authenticated and 2FA is done, redirect to the dashboard
                return redirect()->route('admin.dashboard');
            }
    
            // If not authenticated, show the login page
            return view('admin.login');
        }


    //ADMIN CHECK
    public function admincheck(Request $request)
    { 
     $credentials = $request->validate([
     'email' => ['required', 'email'],
     'password' => ['required'],
        ]);
        if (Auth::attempt($credentials)) {
            // Check if the user is an admin after successful authentication
            if (Auth::user()->role === 'admin') {
                // If 2FA is required, redirect to the 2FA page
                if (!session('two_factor_authenticated')) {
                    return redirect()->route('admin.twofactor.index');
                }
                return redirect()->intended('/admin/dashboard');
            } else {
                Auth::logout();
                session()->flash('error', 'You do not have admin privileges.');
                return redirect()->route('admin.login');
            }
        } else {
            session()->flash('error', 'Invalid Credentials');
            return redirect()->route('admin.login');
        }
        
    }
    

    
    //LOGOUT
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
              // Clear 2FA session data
              $request->session()->forget('two_factor_authenticated');
        return redirect('/admin/login');
    }


    //EDIT PROFILE
    public function edit()
    {
        $user = Auth::user(); // Get the currently authenticated user
        return view('admin.profile', compact('user'));
    }


    //UPDATE BUTTON
    public function update(Request $request)
    {
        // Validate the incoming request
        $validatedData = $request->validate([
            'name' => 'nullable|string|max:50',
            'phone_number' => 'nullable|string|max:15', // Validate phone number
            'address' => 'nullable|string|max:255', // Validate address
            'latitude' => 'nullable|numeric', // Validate latitude
            'longitude' => 'nullable|numeric', // Validate longitude
            'password' => 'nullable|string|min:6',
            'photo' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $user = Auth::user(); // Get the currently authenticated user

 // Update user information
 if ($request->filled('name')) {
    $user->name = $request->name;
}

if ($request->filled('phone_number')) {
    $user->phone_number = $request->phone_number; // Update phone number
}

if ($request->filled('address')) {
    $user->address = $request->address; // Update address
}

if ($request->filled('latitude')) {
    $user->latitude = $request->latitude; // Update latitude
}

if ($request->filled('longitude')) {
    $user->longitude = $request->longitude; // Update longitude
}

if ($request->filled('password')) {
    $user->password = Hash::make($request->password);
}

        
// Handle the photo upload
        if ($request->hasFile('photo')) {
        // Delete the old photo if it exists
        if ($user->photo) {
        Storage::disk('public')->delete($user->photo);
        }

        // Store the new photo and update the user's photo path
        $filePath = $request->file('photo')->store('adminphotos', 'public');
        $user->photo = $filePath;
                        }

        $user->save(); // Save changes

        return redirect()->route('admin.profile')->with('success', 'Profile updated successfully!');
    }


 



}

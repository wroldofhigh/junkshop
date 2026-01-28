<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Hash;
use App\Models\User;

class AdminRegistationController extends Controller
{
    public function create()
    {
        // Check if the user is already logged in
        if (Auth::check()) {
            // Redirect to the dashboard if the user is logged in
            return redirect()->route('admin.dashboard');
        }

        // Return the registration form if the user is not logged in
        return view('admin.create');
    }

    public function store(Request $request)
    {
        // Validate the incoming request
        $validatedData = $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|string|email|max:100|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'admin',
            'photo' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'phone_number' => 'nullable|string|max:15', // Validate phone number
            'address' => 'nullable|string|max:255', // Validate address
            'latitude' => 'nullable|numeric', // Validate latitude
            'longitude' => 'nullable|numeric', // Validate longitude
        ]);
    
        // Handle file upload if exists
        if ($request->hasFile('photo')) {
            $filePath = $request->file('photo')->store('adminphotos', 'public');
            $validatedData['photo'] = $filePath; // Save the file path
        }
    
        // Create the user
        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'role' => 'admin', // Explicitly set the role to 'admin'
            'photo' => $validatedData['photo'] ?? null, // Use photo if it exists
            'phone_number' => $validatedData['phone_number'] ?? null, // Store phone number if provided
            'address' => $validatedData['address'] ?? null, // Store address if provided
            'latitude' => $validatedData['latitude'] ?? null, // Store latitude if provided
            'longitude' => $validatedData['longitude'] ?? null, // Store longitude if provided
        ]);
    
        // Auto-login the newly registered user
        Auth::login($user);

        // Redirect to 2FA page for authentication
        return redirect()->route('admin.twofactor.index')
            ->with('success', 'Registration successful! Please complete the two-factor authentication.')
            ->with('delay', 2);
    }
}

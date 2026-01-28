<?php

namespace App\Http\Controllers\Main;

use App\Models\Mainadmin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    // Show the login form
    public function showLoginForm()
    {
        // Check if the user is already authenticated
        if (Auth::guard('mainadmin')->check()) {
            // If authenticated, redirect to the dashboard
            return redirect()->route('superadmin.dashboard');
        }
        return view('superadmin.login');  // We'll create this view next
    }

    // Handle login request
    public function login(Request $request)
    {
        // Validate the incoming login data
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
    
        // Attempt to authenticate the admin using the 'mainadmin' guard
        $admin = Mainadmin::where('email', $request->email)->first();
    
        if ($admin && Hash::check($request->password, $admin->password)) {
            // If authentication is successful, log the user in
            Auth::guard('mainadmin')->login($admin);
    
            return redirect()->route('superadmin.dashboard');
        } else {
            // If authentication fails, return an error message
            return redirect()->route('login.form')->withErrors(['email' => 'Invalid credentials']);
        }
    }

    // Handle logout
    public function logout(Request $request)
    {
        // Log the user out using the 'mainadmin' guard
        Auth::guard('mainadmin')->logout();

        // Optionally, invalidate the session or perform any other logout tasks
        $request->session()->invalidate();

        // Regenerate the session to prevent session fixation attacks
        $request->session()->regenerateToken();

        // Redirect the user to the login page
        return redirect()->route('login.form');
    }

    // Show the registration form
    public function showRegistrationForm()
    {
        // Check if the user is already authenticated
        if (Auth::guard('mainadmin')->check()) {
            // If authenticated, redirect to the dashboard
            return redirect()->route('superadmin.dashboard');
        }
        return view('superadmin.register');
    }

    // Handle the registration request
    public function register(Request $request)
    {
        // Validate the incoming registration data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:mainadmins,email',
            'password' => 'required|string|confirmed|min:8',
        ]);

        // Create the new admin user
        $admin = new Mainadmin();
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->password = $request->password; // Hash the password before storing it
        $admin->save();

        // Log the user in immediately after registration
        Auth::guard('mainadmin')->login($admin);

        // Redirect to the dashboard
        return redirect()->route('superadmin.dashboard');
    }
}


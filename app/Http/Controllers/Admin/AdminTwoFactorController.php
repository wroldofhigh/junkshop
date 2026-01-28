<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class AdminTwoFactorController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $code = rand(100000, 999999);
        
        // Store the plain code in the session temporarily
        session(['two_factor_code' => $code]);
        
        // Send email
        Mail::raw("Your Two-Factor Code is $code", function($message) use ($user) {
            $message->to($user->email)->subject('Two-Factor Code');
        });
    
        return view('admin.twofact');
    }
    
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|integer',
        ]);
    
        $user = auth()->user();
    
        // Get the code from the session
        $storedCode = session('two_factor_code');
        
        if ($storedCode == $request->code) {
            session(['two_factor_authenticated' => true]);
            return redirect()->intended('/admin/dashboard');
        }
    
        return view('admin.twofact')->withErrors(['code' => 'The provided code is incorrect']);
    }
    
}

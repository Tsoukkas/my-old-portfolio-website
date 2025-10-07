<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Εμφάνιση φόρμας login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Επεξεργασία login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard')->with('success', 
'Καλωσήρθες!');
        }

        return back()->withErrors([
            'email' => 'Τα στοιχεία δεν είναι σωστά ή ο λογαριασμός δεν 
υπάρχει.',
        ])->onlyInput('email');
    }
}


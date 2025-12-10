<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function signup()
    {
        return view('registration');
    }

    public function logincheck(Request $request)
    {
        // Validate input
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Attempt to login
        if (Auth::attempt([
            'email'    => $request->email,
            'password' => $request->password,
        ])) {
            // Regenerate session for security
            $request->session()->regenerate();

            return redirect()->route('dashboard')->with('success', 'Login successful!');
        }

        // If login fails
        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->withInput();
    }

    public function signupcheck(Request $request)
    {
        $validation = $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        // Create user with HASHED password
        $user = User::create([
            'name'     => $validation['name'],
            'email'    => $validation['email'],
            'password' => Hash::make($validation['password']),
            'usertype' => 'user', // Add default usertype
        ]);

        // Login the user
        Auth::login($user);

        // Redirect to dashboard instead of login
        return redirect()->route('login')->with('success', 'Registration successful!');
    }

    public function userdashboard()
    {
        // Check if user is authenticated
        if (Auth::check()) {
            if (Auth::user()->usertype == 'admin') {
                return view('admin.dashboard');
            } else {
                return view('dashboard');
            }
        }

        // If not authenticated, redirect to login
        return redirect()->route('login');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidate the session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully!');
    }
}

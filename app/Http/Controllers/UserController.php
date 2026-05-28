<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Country;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function signupForm()
    {
        $countries = Country::all();
        return view('signup', compact('countries'));
    }

    public function signup(Request $request)
    {
        $request->validate([
            'fname' => ['required', 'regex:/^[A-Za-z]+$/'],
            'lname' => ['required', 'regex:/^[A-Za-z]+$/'],
            'email' => ['required', 'email', 'unique:users,email'],
            'username' => ['required', 'regex:/^[a-zA-Z0-9]+$/', 'unique:users,username'],
            'password' => ['required', 'confirmed', 'min:8'],
            'address' => ['required', 'string', 'min:10'],
            'country_id' => ['required', 'exists:countries,country_id'],
        ]);

        $user = User::create([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'avatar' => null,
            'address' => $request->address,
            'country_id' => $request->country_id,
        ]);

        Auth::login($user);

        return redirect('/');
    }

    public function loginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return redirect('/login')->withErrors(['login' => 'Invalid username or password.']);
    }

    public function profile()
    {
        return view('profile');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->flush();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}

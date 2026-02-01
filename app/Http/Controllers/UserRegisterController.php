<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class UserRegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('users.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile_number' => 'required|digits:10|unique:users,mobile_number',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'mobile.digits' => 'Mobile number must be exactly 10 digits.',
            'mobile.unique' => 'This mobile number is already registered.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'mobile_number' => $request->mobile_number,
            'password' => Hash::make($request->password),
            'type' => 'User'
        ]);

        auth()->login($user);

        if (session()->has('routeUri')) {
            $routeUri = session('routeUri');
            session()->forget('routeUri');
            return redirect($routeUri);
        }

        return redirect()->intended('/home');
    }
}

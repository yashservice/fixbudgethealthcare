<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Auth, Input;

class UserLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('users.login');
    }

    public function login(Request $request)
    {
        $request->validate(
            ['mobile_number' => 'required|digits:10', 'password' => 'required'],
            ['mobile.digits' => 'Mobile number must be exactly 10 digits.']
        );

        if (Auth::attempt(['mobile_number' => $request->mobile_number, 'password' => $request->password])) {
            $request->session()->regenerate();
            if (session()->has('routeUri')) {
                $routeUri = session('routeUri');
                session()->forget('routeUri');
                return redirect($routeUri);
            } else {
                return redirect()->intended('/home');
            }
        }

        return back()->withErrors(['mobile_number' => 'The provided credentials do not match our records.'])->withInput($request->only('mobile_number'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;


class LoginAuthController extends Controller

{
    public function getLogin(Request $request)
    {
        // KonekTa single sign-on links that point to /login are passed to the SSO route
        if ($request->filled(['sso_token', 'email', 'timestamp'])) {
            return redirect()->route('sso.konekta', $request->only(['email', 'timestamp', 'sso_token']));
        }

        return view('login.login');
    }
    
    public function postLogin(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $validatedAdmin = auth()->attempt([
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if ($validatedAdmin) {
            $route = (auth()->user()->role == "Administrator") || (auth()->user()->role == "staff") ? 'dashboard' : 'dashboard';
            return redirect()->route($route)->with('success', 'Login Successfully');
        }else {
            return redirect()->back()->with('error', 'Invalid Credentials');
        }
    }
    
}



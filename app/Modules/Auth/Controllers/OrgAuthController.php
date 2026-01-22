<?php

namespace App\Modules\Auth\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class OrgAuthController extends Controller
{
    public function showLogin()
    {
        return view('org.auth.login');
    }

    public function login(Request $request)
    {
        $tenant = app('tenant'); // resolved by middleware

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $credentials['tenant_id'] = $tenant->id;

        if (Auth::guard('org')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('org.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials',
        ]);
    }

    public function dashboard()
    {
        $tenant = app('tenant');

        return view('org.dashboard', compact('tenant'));
    }

    public function logout(Request $request)
    {
        Auth::guard('org')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('org.login');
    }
}

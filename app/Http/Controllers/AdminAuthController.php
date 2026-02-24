<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        // LOGIN ADMIN DEMO
        if (
            $request->username === 'admin' &&
            $request->password === 'admin123'
        ) {
            session(['admin' => true]);
            return redirect('/admin/dashboard');
        }

        return back();
    }

    public function logout()
    {
        session()->forget('admin');
        return redirect('/admin/login');
    }
}

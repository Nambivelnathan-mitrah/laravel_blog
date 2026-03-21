<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {   
        $username = $request->username;
        $email = $request->email;
        $password = $request->password;
  
        if ($email === 'admin@gmail.com' && $password === 'Admin@123') {     
            session(['admin' => true]);
            return redirect('/admin/overview');
        }
        return back()->with('error', 'Invalid Admin Credentials');
    }

    public function dashboard()
    {
        return view('/admin/dashboard');
    }

    public function overview()
    {
        return view('/admin/overview');
    }

    public function post()
    {
        return view('/site/post');
    }

    public function logout(Request $request)
    {
       Auth::logout();
       $request->session()->invalidate();
       $request->session()->regenerateToken();
       return view('admin/login');
    }
}
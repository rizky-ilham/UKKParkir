<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(){
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:8'
    ],[
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 8 karakter'
        ]);

    if (Auth::attempt($request->only('email','password'))) {
        $request->session()->regenerate();

        $role = Auth::user()->role;

        if($role == 'admin'){
            return redirect('/admin');
        }
        elseif($role == 'petugas'){
            return redirect('/petugas');
        }
        elseif($role == 'owner'){
            return redirect('/owner');
        }
    }

        return back()->with('error','Email atau password salah');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}




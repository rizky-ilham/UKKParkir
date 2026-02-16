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
    if (Auth::attempt($request->only('email','password'))) {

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

        return back()->with('error','Login gagal');
    }

    public function logout(){
        Auth::logout();
        return redirect('/login');
    }
}




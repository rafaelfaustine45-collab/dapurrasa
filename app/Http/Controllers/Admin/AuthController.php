<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\http\Controllers\Admin\CategoryController;

class AuthController extends Controller
{
    public function showLoginForm(){

        if (Auth::check()){
            return redirect()-> route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request){
        $credentials = $request->validate([
            'email'=>['required','email'],
            'password'=>['required'],

        ],[
            'email.required'=>'Email Wajib Diisi',
            'email.email'=>'Format email salah!',
            'password.required'=>'Password wajib diisi!',
        ]);

        $remember = $request -> has('remember');

        if(Auth::attempt($credentials, $remember)){
            $request->session()->regenerate();

            return redirect()-> intended(Route('admin.dashboard'))->with('success','Berhasil login! Selamat datang di panel Admin.');

        }

        return back()->withErrors([
            'email'=>'Email atau Password yang anda masukan salah!!',
        ])->onlyInput('email');
    }

    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
        ->with('succes','Anda Telah Berhasil Logout');
    }
}

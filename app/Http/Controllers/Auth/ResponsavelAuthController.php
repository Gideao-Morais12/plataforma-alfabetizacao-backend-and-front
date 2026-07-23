<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use  App\Models\Responsavel;


class ResponsavelAuthController extends Controller
{
    public function showLoginForm(){
        return view('responsavel.login');
    }
    public function Login(Request $request){
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        if(Auth::guard('responsavel')->attempt($credentials, $request->filled('remember'))){
            $request->session()->regenerate();
            return redirect()->intended(route('responsavel.dashboard'));
        }
        return redirect()->back()->with('erro',  'Email ou senha invalido' );
    }
    public function Logout(Request $request){
        Auth::guard('responsavel')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('responsavel.login');


    }
}

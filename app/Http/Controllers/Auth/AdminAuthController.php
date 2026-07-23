<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;

class AdminAuthController extends Controller
{
    /**
     * Mostra o formulário de login do admin
     */
    public function showformLogin()
    {
       
        
        return view('admin.login');
    }

    /**
     * Processa o login do admin
     */
    public function Login(Request $request)
    {
        // Validação dos campos
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Credenciais simplificadas
        $credentials = $request->only('email', 'password');

        // Tenta autenticar com o guard 'admin'
        if (Auth::guard('admin')->attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            
            // Redireciona para a dashboard com mensagem de sucesso
            return redirect()->intended(route('admin.dashboard'));
        } else{
         // Se falhar, retorna com erro
         return redirect()->back()->with('erro',  'Email ou senha invalido' );

        }

      

       
    }

    /**
     * Processa o logout do admin
     */
    public function Logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // CORREÇÃO AQUI: route() em vez de string
        return redirect()->route('admin.login')
            ->with('info', 'Você saiu do sistema com sucesso.');
    }

    /**
     * REMOVA ESTE MÉTODO - ele está duplicado no DashboardAdminController
     */
    // public function index(){
    //     return view('admin.dashboard');
    // }
}
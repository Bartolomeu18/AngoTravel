<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class LoginController extends Controller
{
   public function index()
   {
       return view('Login');
   }
     public function Attempt(request $request)
   {
    $credentials = $request->only('email','password');
    if(auth::attempt($credentials)){
      $request->session()->regenerate();
      if (auth::User()->role === 'Agente') {

       return redirect()->route('Agente-dashboard');

      }elseif (auth::User()->role === 'passageiro') {

       return view('users.Passageiro.index');

      }elseif (auth::User()->role === 'admin') {
       return 'hello Admin';
      }else{
        return redirect()->back()->with('Error','Erro ao digitar a senha ou Email!');
      }

    }else{
         return redirect()->back()->with('Error','Usuario Não existe no banco de dados');

    }
    
   }
}

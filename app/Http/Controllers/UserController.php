<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\facades\Hash;
use App\Models\User;
class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.Cadastrar_Cliente');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
       User::create([
    'name' => $request->nome,
    'email' => $request->email,
    'telefone'=> $request->telefone,
    'bi_passaporte' =>$request->Bilhete,
    'endereco' =>$request->endereço,
    'password'=>hash::make($request->password), 
    'role'=>$request->role,
       ]);
     return redirect()->route('create-User')->with('sucesso','Usuario cadastrado com sucesso');

    }catch(throwable $th){
        return redirect()->back()->with('error','erro au ccadastrar usuário');
    }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
       try {
        $info = User::findOrFail($id);
        return view('index',compact('info'));
       } catch (\Throwable $th) {
        return back()->with('error','usuario não encontrado');
       }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
      try {
       $user = User::FindOrFail($id);
       return view('Users.Editar_Cliente',['user'=>$user]);
      } catch (\Throwable $th) {
       return 'erro';
       
      }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
        User::where($id)->Update([
    'nome' => $request->nome,
    'email' => $request->email,
    'telefone'=> $request->telefone,
    'bi_passaporte' =>$request->bilhete,
    'endereco' =>$request->endereco,
    'password'=>$request->hash::make($request->password), 
    'role'=>$request->role,
             ]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       try {
        $user= User::FindOrFail($id);
      $user->delete();
       return redirect()->back()->with('sucesso','usuário excluido com sucesso');
        } catch (\Throwable $th) {
                  return redirect()->back()->with('Error','usuário excluido com sucesso');

        }
       
    }
}

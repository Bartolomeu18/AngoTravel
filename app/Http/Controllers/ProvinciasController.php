<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Provincia;

class ProvinciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $provincias = Provincia::all();
            return view('provincias.index', compact('provincias'));
        } catch (\Throwable $th) {
            return back()->with('error', 'Erro ao carregar as províncias');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('provincias.Cadastrar_Provincia');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            Provincia::create([
                'nome' => $request->nome,
                'num_autocarros' => $request->num_autocarros,
            ]);

            return redirect()->route('provincias.create')->with('sucesso', 'Província cadastrada com sucesso');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Erro ao cadastrar província');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $provincia = Provincia::findOrFail($id);
            return view('provincias.show', compact('provincia'));
        } catch (\Throwable $th) {
            return back()->with('error', 'Província não encontrada');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $provincia = Provincia::findOrFail($id);
            return view('provincias.Editar_Provincia', ['provincia' => $provincia]);
        } catch (\Throwable $th) {
            return back()->with('error', 'Erro ao carregar dados da província');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            Provincia::where('id', $id)->update([
                'nome' => $request->nome,
                'num_autocarros' => $request->num_autocarros,
            ]);

            return redirect()->route('provincias.index')->with('sucesso', 'Província atualizada com sucesso');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Erro ao atualizar província');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $provincia = Provincia::findOrFail($id);
            $provincia->delete();

            return redirect()->back()->with('sucesso', 'Província excluída com sucesso');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Erro ao excluir província');
        }
    }
}

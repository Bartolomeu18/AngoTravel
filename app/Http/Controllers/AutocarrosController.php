<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Autocarro;
use App\Models\Provincia;

class AutocarroController extends Controller
{
    /**
     * Listar todos os autocarros
     */
    public function index()
    {
        $autocarros = Autocarro::with('provincia')->get(); // já puxa a província
        return view('autocarros.index', compact('autocarros'));
    }

    /**
     * Formulário de cadastro de autocarro
     */
    public function create()
    {
        $provincias = Provincia::all(); // para escolher em qual província vai cadastrar
        return view('autocarros.create', compact('provincias'));
    }

    /**
     * Salvar autocarro
     */
    public function store(Request $request)
    {
        try {
            Autocarro::create([
                'matricula'   => $request->matricula,
                'capacidade'  => $request->capacidade,
                'provincia_id'=> $request->provincia_id,
            ]);

            return redirect()->route('autocarros.index')
                             ->with('sucesso', 'Autocarro cadastrado com sucesso');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Erro ao cadastrar autocarro');
        }
    }

    /**
     * Exibir um autocarro
     */
    public function show($id)
    {
        try {
            $autocarro = Autocarro::with('provincia')->findOrFail($id);
            return view('autocarros.show', compact('autocarro'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Autocarro não encontrado');
        }
    }

    /**
     * Formulário de edição
     */
    public function edit($id)
    {
        try {
            $autocarro = Autocarro::findOrFail($id);
            $provincias = Provincia::all();
            return view('autocarros.edit', compact('autocarro','provincias'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Erro ao editar autocarro');
        }
    }

    /**
     * Atualizar autocarro
     */
    public function update(Request $request, $id)
    {
        try {
            Autocarro::where('id', $id)->update([
                'matricula'   => $request->matricula,
                'capacidade'  => $request->capacidade,
                'provincia_id'=> $request->provincia_id,
            ]);

            return redirect()->route('autocarros.index')
                             ->with('sucesso', 'Autocarro atualizado com sucesso');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Erro ao atualizar autocarro');
        }
    }

    /**
     * Excluir autocarro
     */
    public function destroy($id)
    {
        try {
            $autocarro = Autocarro::findOrFail($id);
            $autocarro->delete();
            return redirect()->back()->with('sucesso', 'Autocarro excluído com sucesso');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Erro ao excluir autocarro');
        }
    }
}

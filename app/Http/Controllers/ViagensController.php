<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Viagens;
use App\Models\autocarros;
use App\Models\provincias;
use Illuminate\Support\Facades\Auth;

class ViagensController extends Controller
{
    /**
     * Listar todas as viagens.
     */
    public function index()
    {
        $viagens = Viagem::with(['autocarro', 'origem', 'destino', 'agente'])->get();
        return view('viagens.index', compact('viagens'));
    }

    /**
     * Mostrar formulário de criação.
     */
    public function create()
    {
        $autocarros = autocarros::all();
        $provincias = provincias::all();
        return view('Cadastrar_viagens', compact('autocarros', 'provincias'));
    }

    /**
     * Gravar nova viagem.
     */
    public function store(Request $request)
    {
        try {
           Viagens::create([
                'codigo' => 'VIA-' . time(),
                'autocarro_id' => $request->autocarro_id,
                'provincia_origem_id' => $request->provincia_origem_id,
                'provincia_destino_id' => $request->provincia_destino_id,
                'data_partida' => $request->data_partida,
                'hora_partida' => $request->hora_partida,
                'data_chegada' => $request->data_chegada,
                'hora_chegada' => $request->hora_chegada,
                'preco' => $request->preco,
                'lugares_disponiveis' => $request->lugares_disponiveis,
                'status' => 'agendada',
                'criado_por' => Auth::id(),
            ]);

            return redirect()->route('viagens.index')->with('sucesso', 'Viagem cadastrada com sucesso!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('erro', 'Erro ao cadastrar viagem.');
        }
    }

    /**
     * Mostrar detalhes da viagem.
     */
    public function show(string $id)
    {
        try {
            $viagem = Viagem::with(['autocarro', 'origem', 'destino', 'agente'])->findOrFail($id);
            return view('viagens.show', compact('viagem'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('erro', 'Viagem não encontrada.');
        }
    }

    /**
     * Mostrar formulário de edição.
     */
    public function edit(string $id)
    {
        try {
            $viagem = Viagem::findOrFail($id);
            $autocarros = Autocarro::all();
            $provincias = Provincia::all();
            return view('viagens.edit', compact('viagem', 'autocarros', 'provincias'));
        } catch (\Throwable $th) {
            return redirect()->back()->with('erro', 'Viagem não encontrada.');
        }
    }

    /**
     * Atualizar viagem.
     */
    public function update(Request $request, string $id)
    {
        try {
            $viagem = Viagem::findOrFail($id);
            $viagem->update($request->all());

            return redirect()->route('viagens.index')->with('sucesso', 'Viagem atualizada com sucesso!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('erro', 'Erro ao atualizar viagem.');
        }
    }

    /**
     * Remover viagem.
     */
    public function destroy(string $id)
    {
        try {
            $viagem = Viagem::findOrFail($id);
            $viagem->delete();

            return redirect()->back()->with('sucesso', 'Viagem excluída com sucesso!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('erro', 'Erro ao excluir viagem.');
        }
    }
}

@extends('layouts.Dashboard')

@section('content')
<div class="flex items-center justify-center">
<div class="w-full max-w-lg bg-white rounded-lg shadow-md p-8 m-3">
    <h2 class="text-2xl font-bold text-blue-600 mb-6">Cadastrar Nova Viagem</h2>

    <form method="POST" action="{{ route('store-viagem') }}">
        @csrf
        @if (session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
              @if (session('sucesso'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ session('sucesso') }}
            </div>
        @endif
        <!-- Autocarro -->
        <div class="mb-4">
            <label for="autocarro_id" class="block text-sm font-medium text-gray-700">Autocarro</label>
            <select name="autocarro_id" id="autocarro_id" required
                    class="mt-1 block w-full border rounded px-4 py-2  shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">Selecione...</option>
                @foreach ($autocarros as $autocarro)
                    <option value="{{ $autocarro->id }}">{{ $autocarro->modelo }} - {{ $autocarro->matricula }}</option>
                @endforeach
            </select>
        </div>

        <!-- Origem e Destino -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="provincia_origem_id" class="block text-sm font-medium text-gray-700">Origem</label>
                <select name="provincia_origem_id" id="provincia_origem_id" required
                        class="mt-1 block w-full border rounded px-4 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Selecione...</option>
                    @foreach ($provincias as $provincia)
                        <option value="{{ $provincia->id }}">{{ $provincia->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="provincia_destino_id" class="block text-sm font-medium text-gray-700">Destino</label>
                <select name="provincia_destino_id" id="provincia_destino_id" required
                        class="mt-1 block w-full border rounded px-4 py-2  shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Selecione...</option>
                    @foreach ($provincias as $provincia)
                        <option value="{{ $provincia->id }}">{{ $provincia->name }} </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Datas e Horários -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="data_partida" class="block text-sm font-medium text-gray-700">Data de Partida</label>
                <input type="date" name="data_partida" id="data_partida" required
                       class="mt-1 block w-full border rounded px-4 py-2">
            </div>
            <div>
                <label for="hora_partida" class="block text-sm font-medium text-gray-700">Hora de Partida</label>
                <input type="time" name="hora_partida" id="hora_partida" required
                       class="mt-1 block w-full border rounded px-4 py-2">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="data_chegada" class="block text-sm font-medium text-gray-700">Data de Chegada</label>
                <input type="date" name="data_chegada" id="data_chegada" required
                       class="mt-1 block w-full border rounded px-4 py-2  shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="hora_chegada" class="block text-sm font-medium text-gray-700">Hora de Chegada</label>
                <input type="time" name="hora_chegada" id="hora_chegada" required
                       class="mt-1 block w-full border rounded px-4 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
        </div>

        <!-- Preço e Lugares -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="preco" class="block text-sm font-medium text-gray-700">Preço (Kz)</label>
                <input type="number" name="preco" id="preco" required step="0.01"
                       class="mt-1 block w-full border rounded px-4 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="lugares_disponiveis" class="block text-sm font-medium text-blue-700">Lugares Disponíveis</label>
                <input type="number" name="lugares_disponiveis" id="lugares_disponiveis" placeholder="20~30" required
                       class="mt-1 block w-full border rounded px-4 py-2 shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
        </div>

        <!-- Botão de envio -->
        <div class="text-right">
            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Cadastrar Viagem
            </button>
        </div>
    </form>
</div></div>
@endsection
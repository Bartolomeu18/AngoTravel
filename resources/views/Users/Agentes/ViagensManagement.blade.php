@extends('layouts.Dashboard')


@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h2 class="text-2xl font-bold text-blue-600 mb-6">Gestão de Viagens</h2>

    <!-- Barra de pesquisa -->
    <form method="GET" action="" class="mb-6">
        <div class="flex items-center space-x-2">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Buscar por origem ou destino"
                   class="w-full px-4 py-2 border rounded-md focus:ring-blue-500 focus:border-blue-500">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Buscar
            </button>
        </div>
    </form>

    <!-- Botão de nova viagem -->
    <div class="mb-4 text-right">
        <a href="{{route('create-viagem')}}"
           class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            + Nova Viagem
        </a>
    </div>

    <!-- Tabela de viagens -->
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Origem</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Destino</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Data</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Hora</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Preço</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Ocupação</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($viagens as $viagem)
                    <tr>
                        <td class="px-6 py-4">{{ $viagem->origem }}</td>
                        <td class="px-6 py-4">{{ $viagem->destino }}</td>
                        <td class="px-6 py-4">{{ \Carbon\Carbon::parse($viagem->data)->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">{{ $viagem->hora }}</td>
                        <td class="px-6 py-4">{{ number_format($viagem->preco, 2, ',', '.') }} Kz</td>
                        <td class="px-6 py-4">{{ $viagem->lugares_ocupados }}/{{ $viagem->lugares_totais }}</td>
                        <td class="px-6 py-4 space-x-2">
                            <a href="{{ route('editar-viagem', $viagem->id) }}"
                               class="text-blue-600 hover:underline">Editar</a>
                            <form action="{{ route('delete-viagem', $viagem->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline"
                                        onclick="return confirm('Deseja realmente excluir esta viagem?')">
                                    Excluir
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">Nenhuma viagem encontrada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
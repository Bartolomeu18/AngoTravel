@extends('layouts.Dashboard')

@section('content')
<div class="flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md bg-white rounded-lg shadow-md p-6 m-5">
        <h2 class="text-2xl font-bold text-center text-blue-600 mb-6">Entrar no AngoTravel</h2>

        @if (session('erro'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ session('erro') }}
            </div>
        @endif


        <form method="POST" action="{{route('store-user')}}" >
            @csrf

          <!-- nome -->
            <div class="mb-4">
                <label for="nome" class="block text-sm font-medium text-gray-700">Nome</label>
                <input type="text" name="nome" id="nome" required autofocus
                       class="mt-1 block w-full px-4 py-2 border rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="email" required autofocus
                       class="mt-1 block w-full px-4 py-2 border rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

             <!-- Telefone-->
            <div class="mb-4">
                <label for="telefone" class="block text-sm font-medium text-gray-700">Telefone</label>
                <input type="tel" name="telefone" id="telefone" required autofocus
                       class="mt-1 block w-full px-4 py-2 border rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

             <!-- Bi-->
            <div class="mb-4">
                <label for="Bilhete" class="block text-sm font-medium text-gray-700">Bilhete</label>
                <input type="text" name="Bilhete" id="Bilhete" required autofocus
                       class="mt-1 block w-full px-4 py-2 border rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

              <!-- endereço-->
            <div class="mb-4">
                <label for="endereço" class="block text-sm font-medium text-gray-700">Endereço</label>
                <input type="text" name="endereço" id="endereço" required autofocus
                       class="mt-1 block w-full px-4 py-2 border rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Senha -->
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700">Senha</label>
                <input type="password" name="password" id="password" required
                       class="mt-1 block w-full px-4 py-2 border rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

             <!-- Role -->
            <div class="mb-4">
                <input type="hidden" name="role" id="role" value="passageiro" required autofocus
                       class="mt-1 block w-full px-4 py-2 border rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>


            <!-- Botão de login -->
            <div class="mb-4">
                <button type="submit"
                        class="w-full bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition">
                    Entrar
                </button>
            </div>

            <!-- Links adicionais -->
            <div class="text-center text-sm text-gray-600">
                <a href="#" class="hover:underline">Esqueceu a senha?</a>
            </div>
        </form>
    </div>

</div>
@endsection
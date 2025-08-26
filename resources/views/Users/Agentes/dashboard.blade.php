<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Painel do Agente - My Travel</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen font-sans">

    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-blue-600">Painel do Agente</h1>
            <div>
                <span class="text-gray-700 mr-4">Olá, {{Auth::User()->name}} </span>
                <a href="{{route('Agente-logout')}}" class="text-red-500 hover:underline">Sair</a>
            </div>
        </div>
    </nav>


    <!-- Conteúdo principal -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        <h2 class="text-2xl font-semibold mb-6 text-blue-600">Operações</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <!-- Gestão de Passageiros -->
           <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition duration-300 flex flex-col items-center text-center">
    <a href="{{ route('userMangement') }}" class="block w-full">
        <img src="{{ asset('icons/add-user.png') }}" alt="Gestão de Passageiros"
             class="w-20 h-20 mx-auto mb-4 transition-transform duration-300 hover:scale-105">
        <h3 class="text-lg font-bold text-blue-600 hover:underline">Gestão de Passageiros</h3>
    </a>
</div>

            <!-- Consulta de Viagens -->
            <div class="bg-white p-6 rounded shadow hover:shadow-lg transition">
        <a href="{{route('viagensManagement')}}">
            <img src="{{ asset('icons/destination.png') }}" alt="Gestão de Passageiros"
             class="w-20 h-20 mx-auto mb-4 transition-transform duration-300 hover:scale-105"> 
                <h3 class="text-lg font-bold text-blue-600 mb-2 text-center">Consulta de Viagens</h3>
        </a>
            </div>
            
                 <!-- Gestão de Reservas -->
              <!-- Card de Reservas -->
    <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition duration-300 flex flex-col items-center text-center">
        <a href="" class="block w-full">
            <img src="{{ asset('icons/checked.png') }}" alt="Reservas"
                 class="w-20 h-20 mx-auto mb-4 transition-transform duration-300 hover:scale-105">
            <h3 class="text-lg font-bold text-blue-600 hover:underline">Gestão de Reservas</h3>
        </a>
    </div>


            <!-- Gestão de Pagamentos -->
        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition duration-300 flex flex-col items-center text-center">
        <a href="" class="block w-full">
            <img src="{{ asset('icons/payment-method.png') }}" alt="Pagamentos"
                 class="w-20 h-20 mx-auto mb-4 transition-transform duration-300 hover:scale-105">
            <h3 class="text-lg font-bold text-blue-600 hover:underline">Pagamentos</h3>
        </a>
    </div>

            <!-- Relatórios Básicos -->          
    <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition duration-300 flex flex-col items-center text-center">
        <a href="" class="block w-full">
            <img src="{{ asset('icons/paper.png') }}" alt="Relatórios"
                 class="w-20 h-20 mx-auto mb-4 transition-transform duration-300 hover:scale-105">
            <h3 class="text-lg font-bold text-blue-600 hover:underline">Relatórios</h3>
        </a>
    </div>

            <!-- Comunicação com Passageiros -->
             <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition duration-300 flex flex-col items-center text-center">
        <a href="" class="block w-full">
            <img src="{{ asset('icons/Support.png') }}" alt="comunicação"
                 class="w-20 h-20 mx-auto mb-4 transition-transform duration-300 hover:scale-105">
            <h3 class="text-lg font-bold text-blue-600 hover:underline">Comunicação</h3>
        </a>
    </div>
        </div>
        
    </main>

</body>
</html>
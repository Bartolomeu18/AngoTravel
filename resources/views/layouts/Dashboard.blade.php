<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Painel do Agente - AngoTravel</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen font-sans">

    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-blue-600"><a href="{{route('Agente-dashboard')}}">Painel do Agente</a></h1>
            <div>
                <span class="text-gray-700 mr-4">Olá, {{Auth::User()->name}} </span>
                <a href="{{route('Agente-logout')}}" class="text-red-500 hover:underline">Sair</a>
            </div>
        </div>
    </nav>


    <!-- Conteúdo principal -->
    <main class="max-w-7xl mx-auto px-4 py-8">
@yield('content')
        
    </main>

</body>
</html>
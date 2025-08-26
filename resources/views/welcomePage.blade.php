<!DOCTYPE html>
<html lang="pt_Br">
<head>
    <meta charset="UTF-8">
    <title>AngoTravel - Agência de Viagens</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800 font-sans">

    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-blue-600">AngoTravel</h1>
            <ul class="flex space-x-6">
                <li><a href="#" class="hover:text-blue-500">Início</a></li>
                <li><a href="#" class="hover:text-blue-500">Destinos</a></li>
                <li><a href="{{route('login')}}" class="hover:text-blue-500">Agendar</a></li>
                <li><a href="#" class="hover:text-blue-500">Contato</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative bg-cover bg-center bg-no-repeat py-20 text-white" style="background-image: url('{{ asset('img/Casal viagando.jpg') }}');">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl font-bold mb-4">Viaje com conforto e segurança</h2>
            <p class="text-lg mb-6">Agende sua viagem interprovincial com a AngoTravel e descubra o melhor de Angola.</p>
            <a href="{{route('login')}}" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">Agendar Agora</a>
        </div>
    </section>

    <!-- Destinos Populares -->
    <section class="py-12">
        <div class="max-w-6xl mx-auto px-4">
            <h3 class="text-2xl font-semibold mb-6 text-center">Destinos Populares</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
             
               
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <img src="{{ asset('img/Luanda.jpg ')}}" alt="" class="w-full h-48 object-cover">
            <div class="p-4">
                <h2 class="text-xl font-semibold text-gray-800">Luanda</h2>
                <p class="text-gray-600 mt-2">Descrição</p>
            </div>
        </div>
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <img src="{{ asset('img/Benguela.jpg ')}}" alt="" class="w-full h-48 object-cover">
            <div class="p-4">
                <h2 class="text-xl font-semibold text-gray-800">Benguela</h2>
                    <p>Belezas naturais e clima acolhedor.</p>
                <p class="text-gray-600 mt-2">Descrição</p>
            </div>
        </div>
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <img src="{{ asset('img/Huíla.png ')}}" alt="" class="w-full h-48 object-cover">
            <div class="p-4">
                <h2 class="text-xl font-semibold text-gray-800">Huíla</h2>
                                    <p>Montanhas, cachoeiras e tranquilidade.</p>
                <p class="text-gray-600 mt-2">Descrição</p>
            </div>
        </div>

            </div>
        </div>
    </section>

    <!-- Rodapé -->
    <footer class="bg-gray-800 text-white py-6 mt-12">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} My Travel. Todos os direitos reservados.</p>
        </div>
    </footer>

</body>
</html> 
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Login - AngoTravel</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-center text-blue-600 mb-6">Entrar no AngoTravel</h2>

     @if (session('Error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ session('Error')}}
        </div>
    @endif

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf


            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="email" required autofocus
                       class="mt-1 block w-full px-4 py-2 border rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Senha -->
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700">Senha</label>
                <input type="password" name="password" id="password" required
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

</body>
</html>
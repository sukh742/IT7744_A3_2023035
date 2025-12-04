<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ env('APP_NAME') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-blue-50 text-gray-900" border>
    <header class="bg-blue-800 shadow-lg text-white">
        <nav class="flex justify-between items-center py-8 max-w-screen-lg mx-auto">
            <a href="{{ route('home') }}" class="text-white hover:text-blue-200">Home</a>
            <div class="flex items-center gap-4">
                <a href="#" class="text-white hover:text-blue-200">Login</a>
                <a href="{{ route('register') }}" class="text-white hover:text-blue-200">Register</a>
            </div>
        </nav>
    </header>

    <main class="py-8 bg-blue-50 px-4 w-[100vw]">
        {{ $slot }}
    </main>
</body>

</html>

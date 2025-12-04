<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>{{env('APP_NAME')}}</title>
 @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-indigo-800 text-slate-900">
<header class="bg-indigo-800 shadow-lg">
<nav class="flex justify-between items-center py-4 px-6">
    <a href="{{route('home')}}" class="nav-link text-white text-lg font-semibold">Home</a>
    <div class="flex items-center gap-4">
        @auth
            <a href="{{route('dashboard')}}" class="nav-link text-white">Dashboard</a>
            <a href="{{route('profile.edit')}}" class="nav-link text-white">Edit Profile</a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="nav-link text-white bg-transparent border-none cursor-pointer">Logout</button>
            </form>
        @else
            <a href="{{route('login')}}" class="nav-link text-white">Login</a>
            <a href="{{route('register')}}" class="nav-link text-white">Register</a>
        @endauth
    </div>
</nav>
</header>
<main class="py-8 px-4 mx-auto max-w-screen-lg">
{{ $slot }}
</main>
</body>
</html>

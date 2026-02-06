<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sea Café</title>

    @vite('resources/css/app.css')
</head>

<body class="bg-blue-50">

<nav class="bg-blue-600 p-4 text-white flex gap-6 items-center">
    <a href="/" class="font-bold">Sea Café</a>
    <a href="/menu">Menu</a>
    <a href="/about">About</a>
    <a href="/contact">Contact</a>

    @auth
        <a href="/admin/menu">Admin</a>

        <form method="POST" action="/logout">
            @csrf
            <button class="bg-red-500 px-3 py-1 rounded">
                Logout
            </button>
        </form>
    @else
        <a href="/login">Login</a>
    @endauth
</nav>

<div class="p-8">
    @yield('content')
</div>

</body>
</html>

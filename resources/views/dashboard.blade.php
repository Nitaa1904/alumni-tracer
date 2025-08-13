<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    @vite('resources/css/app.css')
</head>

<body class="antialiased">
    <div class="max-w-7xl mx-auto p-6">
        <h1 class="text-2xl font-bold">Selamat datang di Dashboard 🎉</h1>
        <p class="mt-4">Halo, {{ auth()->user()->name }}! Kamu berhasil login.</p>

        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">Logout</button>
        </form>
    </div>
</body>

</html>
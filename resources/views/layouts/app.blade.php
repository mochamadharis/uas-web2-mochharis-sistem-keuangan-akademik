<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Keuangan Akademik') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white shadow-lg hidden md:block">
        <div class="p-6 text-xl font-bold text-primary">
            Keuangan Akademik
        </div>

        <nav class="px-4 space-y-2 text-gray-700">

            <a href="/dashboard" class="block px-4 py-2 rounded hover:bg-blue-100">
                Dashboard
            </a>

            @role('admin')
                <a href="/prodi" class="block px-4 py-2 rounded hover:bg-blue-100">Prodi</a>
                <a href="/mahasiswa" class="block px-4 py-2 rounded hover:bg-blue-100">Mahasiswa</a>
                <a href="/dosen" class="block px-4 py-2 rounded hover:bg-blue-100">Dosen</a>
                <a href="/laporan-gaji" class="block px-4 py-2 rounded hover:bg-blue-100">Laporan Gaji</a>
            @endrole

            @role('dosen')
                <a href="#" class="block px-4 py-2 rounded hover:bg-blue-100">
                    Aktivitas Saya
                </a>
            @endrole
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col">

        <!-- TOPBAR -->
        <header class="bg-white shadow px-6 py-4 flex justify-between items-center">
            <h1 class="text-lg font-semibold text-gray-700">
                {{ $header ?? 'Dashboard' }}
            </h1>

            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-600">
                    {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-600 text-sm hover:underline">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <main class="p-6 flex-1">
            {{ $slot }}
        </main>

    </div>
</div>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Perpustakaan')</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-green-800 text-white p-5">
            <h1 class="text-xl font-bold mb-8">
                Perpustakaan
            </h1>

            <nav class="space-y-2">
                <a href="{{ url('/dashboard') }}"
                   class="block p-3 rounded hover:bg-green-700">
                    Dashboard
                </a>

                <a href="#"
                   class="block p-3 rounded hover:bg-green-700">
                    Kategori
                </a>

                <a href="#"
                   class="block p-3 rounded hover:bg-green-700">
                    Buku
                </a>

                <a href="#"
                   class="block p-3 rounded hover:bg-green-700">
                    Anggota
                </a>

                <a href="#"
                   class="block p-3 rounded hover:bg-green-700">
                    Peminjaman
                </a>

                <a href="#"
                   class="block p-3 rounded hover:bg-green-700">
                    Pengguna
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1">

            <header class="bg-white shadow px-8 py-5">
                <h2 class="text-xl font-semibold text-gray-800">
                    @yield('header', 'Dashboard')
                </h2>
            </header>

            <div class="p-8">
                @yield('content')
            </div>

        </main>

    </div>

</body>
</html>

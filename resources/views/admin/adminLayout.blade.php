<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - KIP Smart Classifier</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-gray-100 flex">

    {{-- SIDEBAR ADMIN --}}
    <aside class="w-64 h-screen bg-[#0f1b2c] text-white flex flex-col fixed">

        <div class="px-6 py-4 border-b border-gray-600 flex items-center space-x-3">
            <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-xl font-semibold">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <div>
                <p class="font-semibold">{{ Auth::user()->name }}</p>
                <p class="text-sm text-gray-300">Admin</p>
            </div>
        </div>

        <nav class="flex-1 px-4 mt-6 space-y-2">

            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center px-4 py-2 rounded-lg gap-3 border border-blue-400 bg-blue-600 hover:bg-blue-700">
                <span class="text-white">Dashboard</span>
            </a>

            {{-- Data Pengajuan --}}
            <a href="{{ route('admin.submissions') }}"
                class="flex items-center px-4 py-2 rounded-lg gap-3 border border-blue-400 bg-blue-600 hover:bg-blue-700">
                <span class="text-white">Data Pengajuan</span>
            </a>

            {{-- Profil Admin --}}
            <a href="{{ route('admin.profile') }}"
                class="flex items-center px-4 py-2 rounded-lg gap-3 border border-blue-400 bg-blue-600 hover:bg-blue-700">
                <span class="text-white">Profil Admin</span>
            </a>

        </nav>
    </aside>

    {{-- AREA KONTEN KANAN --}}
    <div class="flex-1 ml-64">

        {{-- HEADER --}}
        <div class="fixed top-0 left-64 right-0 z-50 bg-blue-600 text-white px-6 py-3.5 shadow">
            <div class="flex items-center justify-between">
                <h1 class="text-lg font-semibold">KIP Smart Classifier - Admin</h1>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="bg-white text-blue-600 px-3 py-1 rounded-lg text-sm font-medium hover:bg-gray-200">
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        {{-- KONTEN DINAMIS --}}
        <main class="p-10 mt-20">
            @yield('content')
        </main>

    </div>

</body>

</html>

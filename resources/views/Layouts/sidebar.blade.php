<aside class="w-64 h-screen bg-[#0f1b2c] text-white flex flex-col fixed">

    <div class="px-6 py-4 border-b border-gray-600 flex items-center space-x-3">
        <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-xl font-bold">
            A
        </div>
        <div>
            <p class="font-semibold">{{ Auth::user()->admin->nama }}</p>
            <p class="text-sm text-gray-400">Admin</p>
        </div>
    </div>

    <nav class="flex-1 px-4 mt-6 space-y-2">
        <a href="{{ route('admin.dashboard') }}"
            class="flex items-center px-4 py-2 rounded-lg gap-3 bg-blue-600 hover:bg-blue-700">
            Dashboard
        </a>

        <a href="{{ route('admin.submissions') }}"
            class="flex items-center px-4 py-2 rounded-lg gap-3 bg-blue-600 hover:bg-blue-700">
            Data Pengajuan
        </a>

        <a href="{{ route('admin.profile') }}"
            class="flex items-center px-4 py-2 rounded-lg gap-3 bg-blue-600 hover:bg-blue-700">
            Profil Admin
        </a>

    </nav>
</aside>

<div class="fixed top-0 left-64 right-0 z-50 bg-blue-600 text-white px-6 py-3 shadow">
    <div class="flex items-center justify-between">
        <h1 class="text-lg font-semibold">Panel Admin KIP Smart Classifier</h1>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="bg-white text-blue-600 px-3 py-1 rounded-lg text-sm font-medium hover:bg-gray-200">
                Keluar
            </button>
        </form>
    </div>
</div>

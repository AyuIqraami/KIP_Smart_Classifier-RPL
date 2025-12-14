@extends('admin.adminLayout')

@section('content')
<div class="mt-20">

    <h1 class="text-2xl font-semibold mb-6 text-gray-800">
        Dashboard Admin
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-5 gap-6">

        <!-- Total -->
        <div class="bg-white shadow rounded-xl p-6 text-center border">
            <p class="text-gray-500 text-sm">Total Pengajuan</p>
            <h2 class="text-3xl font-bold text-blue-600">{{ $total }}</h2>
        </div>

        <!-- Menunggu -->
        <div class="bg-white shadow rounded-xl p-6 text-center border">
            <p class="text-gray-500 text-sm">Menunggu</p>
            <h2 class="text-3xl font-bold text-yellow-500">{{ $menunggu }}</h2>
        </div>

        <!-- Diklasifikasi -->
        <div class="bg-white shadow rounded-xl p-6 text-center border">
            <p class="text-gray-500 text-sm">Diklasifikasi</p>
            <h2 class="text-3xl font-bold text-purple-600">{{ $diklasifikasi }}</h2>
        </div>

        <!-- Diterima -->
        <div class="bg-white shadow rounded-xl p-6 text-center border">
            <p class="text-gray-500 text-sm">Diterima</p>
            <h2 class="text-3xl font-bold text-green-600">{{ $diterima }}</h2>
        </div>

        <!-- Ditolak -->
        <div class="bg-white shadow rounded-xl p-6 text-center border">
            <p class="text-gray-500 text-sm">Ditolak</p>
            <h2 class="text-3xl font-bold text-red-600">{{ $ditolak }}</h2>
        </div>

    </div>

    <!-- Tombol ke Data Pengajuan -->
    <div class="mt-8">
        <a href="{{ route('admin.submissions') }}"
           class="inline-flex items-center bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
            Lihat Data Pengajuan
        </a>
    </div>

</div>
@endsection

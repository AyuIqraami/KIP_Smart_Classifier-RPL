@extends('admin.adminLayout')

@section('content')

<h1 class="text-2xl font-semibold mb-6 text-gray-800">
    Detail Pengajuan Mahasiswa
</h1>

<div class="bg-white shadow rounded-xl p-6">

    <div class="grid grid-cols-2 gap-4 text-gray-700">

        <p><strong>Nama:</strong> {{ $submission->nama }}</p>
        <p><strong>NIM:</strong> {{ $submission->nim }}</p>
        <p><strong>Prodi:</strong> {{ $submission->prodi }}</p>
        <p><strong>Pendapatan:</strong> {{ $submission->pendapatan }}</p>
        <p><strong>Prestasi:</strong> {{ $submission->prestasi }}</p>
        <p><strong>IPK:</strong> {{ $submission->ipk }}</p>
        <p><strong>Tanggungan:</strong> {{ $submission->tanggungan }}</p>

        <p class="col-span-2">
            <strong>Status:</strong>

            @if($submission->status  == 'Diterima')
                <span class="text-green-600 font-bold">Diterima</span>
            @elseif($submission->status  == 'Ditolak')
                <span class="text-red-600 font-bold">Ditolak</span>
            @else
                <span class="text-yellow-600 font-bold">Menunggu</span>
            @endif
        </p>

    </div>

    {{-- TOMBOL KLASIFIKASI --}}
    <div class="mt-6 flex space-x-3">
        <a href="{{ route('admin.submissions') }}"
           class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">
            Kembali
        </a>
    </div>

</div>

@endsection

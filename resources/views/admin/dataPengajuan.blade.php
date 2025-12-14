@extends('admin.adminLayout')

@section('content')

<h1 class="text-2xl font-semibold mb-6 text-gray-800">
    Data Pengajuan Mahasiswa
</h1>

{{-- CARD UTAMA --}}
<div class="bg-white shadow rounded-xl p-6">

    @if($submissions->isEmpty())
        <p class="text-gray-500 text-center py-6">
            Belum ada data pengajuan.
        </p>
    @else

        <form action="{{ route('admin.classify') }}" method="POST" class="mb-4">
            @csrf
            <button
                type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
            >
                Jalankan Klasifikasi
            </button>
        </form>

        {{-- TABEL PENGAJUAN --}}
        <table class="w-full border-collapse">
            <thead>
                <tr class="border-b text-left">
                    <th class="py-2">Nama</th>
                    <th>NIM</th>
                    <th>Prodi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($submissions as $s)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-2">{{ $s->nama }}</td>
                        <td>{{ $s->nim }}</td>
                        <td>{{ $s->prodi }}</td>
                        <td class="font-semibold">
                            @if($s->status == 'Diterima')
                                <span class="text-green-600">Diterima</span>
                            @elseif($s->status == 'Ditolak')
                                <span class="text-red-600">Ditolak</span>
                            @elseif($s->status == 'Diklasifikasi')
                                <span class="text-blue-600">Diklasifikasi</span>
                            @else
                                <span class="text-yellow-600">Menunggu</span>
                            @endif
                        </td>
                        <td>
                            <a
                                href="{{ route('admin.submissions.show', $s->id) }}"
                                class="text-blue-600 hover:underline"
                            >
                                Detail
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @endif
</div>

{{-- ========================= --}}
{{--   TABEL HASIL KLASIFIKASI --}}
{{-- ========================= --}}
@if(isset($classifications) && $classifications->isNotEmpty())

    <h2 class="text-xl font-semibold mt-10 mb-4 text-gray-800">
        Hasil Klasifikasi
    </h2>

    <div class="bg-white shadow rounded-xl p-6">
        <table class="w-full border-collapse">
            <thead>
                <tr class="border-b text-left">
                    <th class="py-2">Nama</th>
                    <th>NIM</th>
                    <th>Prediksi Status</th>
                    <th>Prob. Diterima</th>
                    <th>Prob. Ditolak</th>
                </tr>
            </thead>

            <tbody>
                @foreach($classifications as $c)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-2">{{ $c->submission->nama }}</td>
                        <td>{{ $c->submission->nim }}</td>
                        <td>
                            @if($c->prediksi_status == 'Diterima')
                                <span class="text-green-600 font-semibold">Diterima</span>
                            @else
                                <span class="text-red-600 font-semibold">Ditolak</span>
                            @endif
                        </td>
                        <td>{{ number_format($c->probabilitas_diterima, 3) }}</td>
                        <td>{{ number_format($c->probabilitas_ditolak, 3) }}</td>

                        
                        <td>
                            <form action="{{ route('admin.finalize', $c->submission->id) }}" method="POST">
                                @csrf
                  <button class="px-3 py-1 bg-green-600 text-white rounded">
                    Finalkan
                </button>
                            </form>
                        </td>

                    </tr>
                @endforeach
            </tbody>

        </table>
    </div>

@endif

@endsection

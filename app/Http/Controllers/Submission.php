<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Submission as ModelsSubmission;
use App\Services\NaiveBayesService;
use App\Models\Classification;

class Submission extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required|string',
        'nim' => 'required|string',
        'prodi' => 'required|string',
        'fakultas' => 'required|string',
        'semester' => 'required|string',
        'angkatan' => 'required|string',
        'kip' => 'required|string',
        'pendapatan' => 'required|string',
        'tanggungan' => 'required|integer',
        'ipk' => 'required|numeric|min:0|max:4',
        'transkrip' => 'required|mimes:pdf,jpg,jpeg,png|max:5120',
        'sktm' => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
        'bukti_prestasi' => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
        'prestasi' => 'nullable|string',
        'mahasiswas_id' => 'required|exists:mahasiswas,id',
    ]);

    $transkrip = $request->file('transkrip')->store('dokumen/transkrip', 'public');
    $sktm = $request->file('sktm')
        ? $request->file('sktm')->store('dokumen/sktm', 'public')
        : null;

    $buktiPrestasi = $request->file('bukti_prestasi')
        ? $request->file('bukti_prestasi')->store('dokumen/prestasi', 'public')
        : null;

    ModelsSubmission::create([
        'nama' => $request->nama,
        'nim' => $request->nim,
        'prodi' => $request->prodi,
        'fakultas' => $request->fakultas,
        'semester' => $request->semester,
        'angkatan' => $request->angkatan,
        'kip' => $request->kip,
        'ipk' => $request->ipk,
        'pendapatan' => $request->pendapatan,
        'tanggungan' => $request->tanggungan,
        'transkrip' => $transkrip,
        'sktm' => $sktm,
        'prestasi' => $request->prestasi ? 'Ada' : 'Tidak Ada',
        'bukti_prestasi' => $buktiPrestasi,

        'status' => 'Menunggu',

        'mahasiswas_id' => $request->mahasiswas_id,
    ]);

    return back()->with('success', 'Pengajuan berhasil dikirim dan menunggu pembukaan seleksi.');
}

    public function adminIndex()
{
    return view('admin.dataPengajuan', [
        // Hanya pengajuan yang belum diproses
        'submissions' => ModelsSubmission::where('status', 'Menunggu')->get(),

        // Hasil klasifikasi yang belum difinalkan
        'classifications' => Classification::whereHas('submission', function($q){
            $q->where('status', 'Diklasifikasi');
        })->get(),
    ]);
}



    public function adminShow($id)
    {
        $submission = ModelsSubmission::findOrFail($id);
        return view('admin/detailPengajuan', compact('submission'));
    }

    public function dashboard()
{
    $total = ModelsSubmission::count();

    $menunggu = ModelsSubmission::where('status', 'Menunggu')->count();

    $diklasifikasi = ModelsSubmission::where('status', 'Diklasifikasi')->count();

    $diterima = ModelsSubmission::where('status', 'Diterima')->count();
    $ditolak  = ModelsSubmission::where('status', 'Ditolak')->count();

    return view('admin.dashboard', compact(
        'total',
        'menunggu',
        'diklasifikasi',
        'diterima',
        'ditolak'
    ));
}


    public function cek()
    {

        $mahasiswa = Auth::user()->mahasiswa ?? null;
        if (!$mahasiswa) {
             
        }

        $userId = $mahasiswa->id;
        $submission = ModelsSubmission::where('mahasiswas_id', $userId)->first();
        return view('pengajuan', compact('submission'));
    }

    
    public function classifyAll()
{
    $submissions = ModelsSubmission::where('status', 'Menunggu')->get();
    $bayes = new NaiveBayesService();

    foreach ($submissions as $s) {

        $fitur = [
            'pendapatan' => $s->pendapatan,
            'ipk' => (float) $s->ipk,
            'tanggungan' => (int) $s->tanggungan,
            'prestasi' => $s->prestasi,
        ];

       
        $hasil = $bayes->classifyWithProbability($fitur);

        Classification::updateOrCreate(
    ['submission_id' => $s->id],
    [
        'prediksi_status' => $hasil['status'],
        'probabilitas_diterima' => $hasil['p_diterima'],
        'probabilitas_ditolak' => $hasil['p_ditolak'],
    ]
);

        
        $s->update(['status' => 'Diklasifikasi']);
    }

    return back()->with('success', 'Proses klasifikasi berhasil dijalankan.');
}
public function finalize($id)
{
    $submission = ModelsSubmission::findOrFail($id);
    $classification = Classification::where('submission_id', $id)->first();

    if (!$classification) {
        return back()->with('error', 'Data klasifikasi tidak ditemukan.');
    }

    $submission->update([
        'status' => $classification->prediksi_status
    ]);

    return back()->with('success', 'Status akhir berhasil ditetapkan.');
}
}

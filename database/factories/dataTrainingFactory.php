<?php

namespace Database\Factories;

use App\Models\Submission;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DataTrainingFactory extends Factory
{
    protected $model = Submission::class;

    public function definition(): array
    {
        // =========================
        // OPSI DATA
        // =========================
        $opsiPendapatan = [
            '< Rp 1.000.000',
            'Rp 1.000.000 - Rp 2.000.000',
            'Rp 2.000.000 - Rp 3.000.000',
            '> Rp 3.000.000'
        ];

        $opsiPrestasi = ['Ada', 'Tidak Ada'];

        // =========================
        // VARIABEL UTAMA
        // =========================
        $ipk = $this->faker->randomFloat(2, 2.50, 4.00);
        $tanggungan = $this->faker->numberBetween(1, 5);
        $pendapatan = $this->faker->randomElement($opsiPendapatan);
        $prestasi = $this->faker->randomElement($opsiPrestasi);

        // =========================
        // LOGIKA STATUS (LABEL DATA)
        // =========================
        $score = 0;

        if ($ipk > 3.5) $score += 30;
        elseif ($ipk > 3.0) $score += 20;

        if ($pendapatan == '< Rp 1.000.000') $score += 40;
        elseif ($pendapatan == 'Rp 1.000.000 - Rp 2.000.000') $score += 30;
        elseif ($pendapatan == 'Rp 2.000.000 - Rp 3.000.000') $score += 10;
        else $score -= 10;

        if ($tanggungan >= 4) $score += 20;
        elseif ($tanggungan >= 2) $score += 10;

        if ($prestasi == 'Ada') $score += 20;

        $status = ($score >= 60) ? 'Diterima' : 'Ditolak';

        // =========================
        // RELASI (PAKAI FACTORY, BUKAN CREATE)
        // =========================
        return [
            'mahasiswas_id' => Mahasiswa::factory()->state(function () {
                return [
                    'users_id' => User::factory(),
                ];
            }),

            'nama' => $this->faker->name(),
            'nim' => $this->faker->unique()->numerify('20########'),
            'prodi' => $this->faker->randomElement(['TI', 'SI', 'Hukum', 'Ekonomi']),
            'fakultas' => $this->faker->randomElement(['Fasilkom', 'FH', 'FEB']),
            'semester' => $this->faker->numberBetween(1, 8),
            'angkatan' => '2022',

            'ipk' => $ipk,
            'pendapatan' => $pendapatan,
            'tanggungan' => $tanggungan,
            'prestasi' => $prestasi,
            'status' => $status,

            'kip' => 'KIP-' . $this->faker->numerify('####'),
            'transkrip' => 'dummy_transkrip.pdf',
            'sktm' => 'dummy_sktm.pdf',
            'bukti_prestasi' => ($prestasi == 'Ada') ? 'dummy_sertifikat.pdf' : null,
        ];
    }
}

<?php

namespace App\Services;

class NaiveBayesService
{
    public function classifyWithProbability(array $data): array
    {
        // --- PRIOR ---
        $prior_diterima = 0.5;
        $prior_ditolak  = 0.5;

        // --- MAPPING INPUT FORM KE KATEGORI ---
        $pendapatanRaw = $data['pendapatan'];

        $pendapatan = match ($pendapatanRaw) {
            '< Rp 1.000.000' => 'Rendah',
            'Rp 1.000.000 - Rp 2.000.000' => 'Sedang',
            'Rp 2.000.000 - Rp 3.000.000' => 'Sedang',
            '> Rp 3.000.000' => 'Tinggi',
            default => 'Sedang'
        };

        // --- LIKELIHOOD UNTUK FITUR ---
        $pendapatanLikelihood = [
            'Rendah' => ['diterima' => 0.8, 'ditolak' => 0.2],
            'Sedang' => ['diterima' => 0.5, 'ditolak' => 0.5],
            'Tinggi' => ['diterima' => 0.3, 'ditolak' => 0.7],
        ];

        $prestasiLikelihood = [
            'Ada'       => ['diterima' => 0.7, 'ditolak' => 0.3],
            'Tidak Ada' => ['diterima' => 0.3, 'ditolak' => 0.7],
        ];

        // IPK kategori
        if ($data['ipk'] >= 3.0) {
            $ipkCat = 'tinggi';
        } elseif ($data['ipk'] >= 2.5) {
            $ipkCat = 'sedang';
        } else {
            $ipkCat = 'rendah';
        }

        $ipkLikelihood = [
            'tinggi' => ['diterima' => 0.8, 'ditolak' => 0.2],
            'sedang' => ['diterima' => 0.5, 'ditolak' => 0.5],
            'rendah' => ['diterima' => 0.2, 'ditolak' => 0.8],
        ];

        // Tanggungan
        if ($data['tanggungan'] >= 4) {
            $tanggunganLikelihood = ['diterima' => 0.7, 'ditolak' => 0.3];
        } else {
            $tanggunganLikelihood = ['diterima' => 0.4, 'ditolak' => 0.6];
        }

        // --- HITUNG SCORE NAIVE BAYES ---
        $score_diterima =
            $prior_diterima *
            $pendapatanLikelihood[$pendapatan]['diterima'] *
            $prestasiLikelihood[$data['prestasi']]['diterima'] *
            $ipkLikelihood[$ipkCat]['diterima'] *
            $tanggunganLikelihood['diterima'];

        $score_ditolak =
            $prior_ditolak *
            $pendapatanLikelihood[$pendapatan]['ditolak'] *
            $prestasiLikelihood[$data['prestasi']]['ditolak'] *
            $ipkLikelihood[$ipkCat]['ditolak'] *
            $tanggunganLikelihood['ditolak'];

        // --- NORMALISASI ---
        $total = $score_diterima + $score_ditolak;

        $p_diterima = round($score_diterima / $total, 4);
        $p_ditolak  = round($score_ditolak  / $total, 4);

        // --- HASIL ---
        $status = ($p_diterima >= $p_ditolak) ? 'Diterima' : 'Ditolak';

        return [
            'status'        => $status,
            'p_diterima'    => $p_diterima,
            'p_ditolak'     => $p_ditolak,
        ];
    }
}

<?php

namespace App\Services;

class SmartService
{
    /**
     * Proses SMART: normalisasi, utility, dan nilai akhir.
     */
    public function calculate(array $cafes, array $kriterias, array $penilaians): array
    {
        $matrix = [];
        foreach ($penilaians as $p) {
            $matrix[$p['cafe_id']][$p['kriteria_id']] = (float) $p['nilai'];
        }

        $byKriteria = [];
        foreach ($kriterias as $kriteria) {
            $kid = $kriteria['id'];
            foreach ($cafes as $cafe) {
                $value = $matrix[$cafe['id']][$kid] ?? 0;
                $byKriteria[$kid][] = $value;
            }
        }

        $finalScores = [];
        foreach ($cafes as $cafe) {
            $score = 0;
            foreach ($kriterias as $kriteria) {
                $kid = $kriteria['id'];
                $nilai = $matrix[$cafe['id']][$kid] ?? 0;
                $max = max($byKriteria[$kid] ?: [1]);
                $min = min($byKriteria[$kid] ?: [1]);

                // Normalisasi sesuai tipe kriteria.
                if ($kriteria['tipe'] === 'benefit') {
                    $normal = $max > 0 ? $nilai / $max : 0;
                } else {
                    $normal = $nilai > 0 ? $min / $nilai : 0;
                }

                // Utility = normalisasi x bobot.
                $utility = $normal * (float) $kriteria['bobot'];
                $score += $utility;
            }

            $finalScores[] = [
                'cafe_id'     => $cafe['id'],
                'nilai_akhir' => round($score, 6),
            ];
        }

        usort($finalScores, static fn($a, $b) => $b['nilai_akhir'] <=> $a['nilai_akhir']);
        return $finalScores;
    }
}

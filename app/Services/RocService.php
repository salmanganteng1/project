<?php

namespace App\Services;

class RocService
{
    /**
     * Hitung bobot ROC berdasarkan urutan prioritas kriteria.
     */
    public function calculateWeights(array $kriterias): array
    {
        $k = count($kriterias);
        if ($k === 0) {
            return [];
        }

        $weights = [];
        for ($j = 1; $j <= $k; $j++) {
            $sum = 0;
            for ($i = $j; $i <= $k; $i++) {
                $sum += 1 / $i;
            }
            $weights[] = round((1 / $k) * $sum, 6);
        }

        return $weights;
    }
}

<?php

namespace App\Controllers;

use App\Models\CafeModel;
use App\Models\KriteriaModel;
use App\Models\PenilaianModel;

class Penilaian extends BaseController
{
    public function index()
    {
        $cafes    = (new CafeModel())->findAll();
        $kriterias = (new KriteriaModel())->orderBy('prioritas_roc', 'ASC')->findAll();
        $nilaiMap = [];

        foreach ((new PenilaianModel())->findAll() as $item) {
            $nilaiMap[$item['cafe_id']][$item['kriteria_id']] = $item['nilai'];
        }

        return view('penilaian/index', compact('cafes', 'kriterias', 'nilaiMap'));
    }

    public function store()
    {
        $penilaianModel = new PenilaianModel();
        $dataNilai = $this->request->getPost('nilai') ?? [];

        foreach ($dataNilai as $cafeId => $perKriteria) {
            foreach ($perKriteria as $kriteriaId => $nilai) {
                $existing = $penilaianModel
                    ->where('cafe_id', $cafeId)
                    ->where('kriteria_id', $kriteriaId)
                    ->first();

                $payload = [
                    'cafe_id'     => $cafeId,
                    'kriteria_id' => $kriteriaId,
                    'nilai'       => (float) $nilai,
                ];

                if ($existing) {
                    $penilaianModel->update($existing['id'], $payload);
                } else {
                    $penilaianModel->insert($payload);
                }
            }
        }

        return redirect()->to('/penilaian')->with('success', 'Data penilaian berhasil disimpan.');
    }
}

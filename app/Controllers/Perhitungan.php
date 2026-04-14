<?php

namespace App\Controllers;

use App\Models\CafeModel;
use App\Models\HasilModel;
use App\Models\KriteriaModel;
use App\Models\PenilaianModel;
use App\Services\RocService;
use App\Services\SmartService;

class Perhitungan extends BaseController
{
    public function rocForm()
    {
        $kriterias = (new KriteriaModel())->orderBy('prioritas_roc', 'ASC')->findAll();
        return view('kriteria/roc', compact('kriterias'));
    }

    public function saveRoc()
    {
        $kriteriaModel = new KriteriaModel();
        $kriterias = $kriteriaModel->orderBy('prioritas_roc', 'ASC')->findAll();

        $weights = (new RocService())->calculateWeights($kriterias);

        foreach ($kriterias as $idx => $kriteria) {
            $kriteriaModel->update($kriteria['id'], ['bobot' => $weights[$idx]]);
        }

        return redirect()->to('/kriteria')->with('success', 'Bobot ROC berhasil dihitung dan disimpan.');
    }

    public function hitungSmart()
    {
        $cafes      = (new CafeModel())->findAll();
        $kriterias  = (new KriteriaModel())->orderBy('prioritas_roc', 'ASC')->findAll();
        $penilaians = (new PenilaianModel())->findAll();
        $hasilModel = new HasilModel();

        $smart = new SmartService();
        $result = $smart->calculate($cafes, $kriterias, $penilaians);

        $hasilModel->truncate();
        foreach ($result as $idx => $item) {
            $hasilModel->insert([
                'cafe_id'     => $item['cafe_id'],
                'nilai_akhir' => $item['nilai_akhir'],
                'ranking'     => $idx + 1,
            ]);
        }

        return redirect()->to('/hasil')->with('success', 'Perhitungan SMART berhasil dilakukan.');
    }

    public function hasil()
    {
        $hasil = (new HasilModel())
            ->select('hasil.*, cafe.nama, cafe.alamat')
            ->join('cafe', 'cafe.id = hasil.cafe_id')
            ->orderBy('ranking', 'ASC')
            ->findAll();

        return view('hasil/index', compact('hasil'));
    }
}

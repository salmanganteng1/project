<?php

namespace App\Controllers;

use App\Models\CafeModel;
use App\Models\HasilModel;
use App\Models\KriteriaModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $data = [
            'totalCafe'     => (new CafeModel())->countAllResults(),
            'totalKriteria' => (new KriteriaModel())->countAllResults(),
            'totalHasil'    => (new HasilModel())->countAllResults(),
        ];

        return view('dashboard/index', $data);
    }
}

<?php

namespace App\Controllers;

use App\Models\KriteriaModel;

class Kriteria extends BaseController
{
    private KriteriaModel $kriteriaModel;

    public function __construct()
    {
        $this->kriteriaModel = new KriteriaModel();
    }

    public function index()
    {
        return view('kriteria/index', ['kriterias' => $this->kriteriaModel->orderBy('prioritas_roc', 'ASC')->findAll()]);
    }

    public function new()
    {
        return view('kriteria/form', ['mode' => 'create']);
    }

    public function create()
    {
        $rules = [
            'nama_kriteria' => 'required',
            'tipe'          => 'required|in_list[benefit,cost]',
            'prioritas_roc' => 'required|integer|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->kriteriaModel->insert($this->request->getPost(['nama_kriteria', 'tipe', 'prioritas_roc']));
        return redirect()->to('/kriteria')->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        return view('kriteria/form', ['mode' => 'edit', 'kriteria' => $this->kriteriaModel->find($id)]);
    }

    public function update($id = null)
    {
        $this->kriteriaModel->update($id, $this->request->getPost(['nama_kriteria', 'tipe', 'prioritas_roc']));
        return redirect()->to('/kriteria')->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        $this->kriteriaModel->delete($id);
        return redirect()->to('/kriteria')->with('success', 'Kriteria berhasil dihapus.');
    }
}

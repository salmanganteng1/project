<?php

namespace App\Controllers;

use App\Models\CafeModel;

class Cafe extends BaseController
{
    private CafeModel $cafeModel;

    public function __construct()
    {
        $this->cafeModel = new CafeModel();
    }

    public function index()
    {
        return view('cafe/index', ['cafes' => $this->cafeModel->findAll()]);
    }

    public function new()
    {
        return view('cafe/form', ['mode' => 'create']);
    }

    public function create()
    {
        $rules = [
            'nama'      => 'required',
            'alamat'    => 'required',
            'fasilitas' => 'required',
            'harga'     => 'required|numeric',
            'rating'    => 'required|numeric|greater_than_equal_to[1]|less_than_equal_to[5]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->cafeModel->insert($this->request->getPost(['nama', 'alamat', 'fasilitas', 'harga', 'rating']));
        return redirect()->to('/cafe')->with('success', 'Data café berhasil ditambahkan.');
    }

    public function edit($id = null)
    {
        return view('cafe/form', ['mode' => 'edit', 'cafe' => $this->cafeModel->find($id)]);
    }

    public function update($id = null)
    {
        $this->cafeModel->update($id, $this->request->getPost(['nama', 'alamat', 'fasilitas', 'harga', 'rating']));
        return redirect()->to('/cafe')->with('success', 'Data café berhasil diperbarui.');
    }

    public function delete($id = null)
    {
        $this->cafeModel->delete($id);
        return redirect()->to('/cafe')->with('success', 'Data café berhasil dihapus.');
    }
}

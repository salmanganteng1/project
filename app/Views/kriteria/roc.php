<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h4>Perhitungan Bobot ROC</h4>
<p>Urutan prioritas saat ini akan digunakan untuk menghitung bobot otomatis ROC.</p>
<table class="table table-bordered">
<thead><tr><th>Prioritas</th><th>Nama Kriteria</th></tr></thead>
<tbody>
<?php foreach ($kriterias as $k): ?>
<tr><td><?= esc($k['prioritas_roc']) ?></td><td><?= esc($k['nama_kriteria']) ?></td></tr>
<?php endforeach; ?>
</tbody>
</table>
<form method="post" action="/perhitungan/roc">
    <?= csrf_field() ?>
    <button class="btn btn-success">Hitung & Simpan Bobot ROC</button>
</form>
<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h3 class="mb-4">Dashboard Admin</h3>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card"><div class="card-body"><h6>Total Café</h6><h2><?= $totalCafe ?></h2></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><h6>Total Kriteria</h6><h2><?= $totalKriteria ?></h2></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><h6>Total Hasil</h6><h2><?= $totalHasil ?></h2></div></div></div>
</div>
<div class="d-flex gap-2 flex-wrap">
    <a href="/cafe" class="btn btn-outline-primary">Kelola Café</a>
    <a href="/kriteria" class="btn btn-outline-primary">Kelola Kriteria</a>
    <a href="/penilaian" class="btn btn-outline-primary">Input Penilaian</a>
    <a href="/perhitungan/roc" class="btn btn-outline-success">Hitung ROC</a>
    <a href="/perhitungan/hitung" class="btn btn-success">Proses SMART</a>
    <a href="/hasil" class="btn btn-dark">Lihat Hasil</a>
</div>
<?= $this->endSection() ?>

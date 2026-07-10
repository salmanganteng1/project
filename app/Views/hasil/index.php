<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h4>Hasil Perankingan SMART</h4>
<?php if (! empty($hasil)): ?>
<div class="card border-success mb-3">
    <div class="card-body">
        <h5 class="card-title">Rekomendasi Café Terbaik</h5>
        <p class="mb-0"><strong><?= esc($hasil[0]['nama']) ?></strong> (Skor: <?= esc($hasil[0]['nilai_akhir']) ?>)</p>
    </div>
</div>
<?php endif; ?>
<table class="table table-striped table-bordered">
    <thead><tr><th>Ranking</th><th>Nama Café</th><th>Alamat</th><th>Nilai Akhir</th></tr></thead>
    <tbody>
    <?php foreach ($hasil as $h): ?>
        <tr>
            <td><?= esc($h['ranking']) ?></td>
            <td><?= esc($h['nama']) ?></td>
            <td><?= esc($h['alamat']) ?></td>
            <td><?= esc($h['nilai_akhir']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>

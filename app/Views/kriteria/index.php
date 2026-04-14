<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3">
    <h4>Data Kriteria</h4>
    <a href="/kriteria/new" class="btn btn-primary">Tambah Kriteria</a>
</div>
<table class="table table-bordered table-striped">
<thead><tr><th>Nama</th><th>Tipe</th><th>Prioritas ROC</th><th>Bobot</th><th>Aksi</th></tr></thead>
<tbody>
<?php foreach ($kriterias as $k): ?>
<tr>
<td><?= esc($k['nama_kriteria']) ?></td><td><?= esc($k['tipe']) ?></td><td><?= esc($k['prioritas_roc']) ?></td><td><?= esc($k['bobot']) ?></td>
<td>
    <a class="btn btn-sm btn-warning" href="/kriteria/<?= $k['id'] ?>/edit">Edit</a>
    <form action="/kriteria/<?= $k['id'] ?>" method="post" class="d-inline">
        <?= csrf_field() ?><input type="hidden" name="_method" value="DELETE">
        <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus data?')">Hapus</button>
    </form>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?= $this->endSection() ?>

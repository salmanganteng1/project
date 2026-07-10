<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3">
    <h4>Data Café</h4>
    <a href="/cafe/new" class="btn btn-primary">Tambah Café</a>
</div>
<table class="table table-bordered table-striped">
<thead><tr><th>Nama</th><th>Alamat</th><th>Fasilitas</th><th>Harga</th><th>Rating</th><th>Aksi</th></tr></thead>
<tbody>
<?php foreach ($cafes as $c): ?>
<tr>
<td><?= esc($c['nama']) ?></td><td><?= esc($c['alamat']) ?></td><td><?= esc($c['fasilitas']) ?></td><td><?= esc($c['harga']) ?></td><td><?= esc($c['rating']) ?></td>
<td>
    <a class="btn btn-sm btn-warning" href="/cafe/<?= $c['id'] ?>/edit">Edit</a>
    <form action="/cafe/<?= $c['id'] ?>" method="post" class="d-inline">
        <?= csrf_field() ?><input type="hidden" name="_method" value="DELETE">
        <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus data?')">Hapus</button>
    </form>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?= $this->endSection() ?>

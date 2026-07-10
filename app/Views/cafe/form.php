<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h4><?= $mode === 'create' ? 'Tambah' : 'Edit' ?> Café</h4>
<form method="post" action="<?= $mode === 'create' ? '/cafe' : '/cafe/' . $cafe['id'] ?>">
    <?= csrf_field() ?>
    <?php if ($mode === 'edit'): ?><input type="hidden" name="_method" value="PUT"><?php endif; ?>
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nama</label><input name="nama" class="form-control" value="<?= esc($cafe['nama'] ?? old('nama')) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Alamat</label><input name="alamat" class="form-control" value="<?= esc($cafe['alamat'] ?? old('alamat')) ?>" required></div>
        <div class="col-md-6"><label class="form-label">Fasilitas</label><input name="fasilitas" class="form-control" value="<?= esc($cafe['fasilitas'] ?? old('fasilitas')) ?>" required></div>
        <div class="col-md-3"><label class="form-label">Harga</label><input type="number" name="harga" class="form-control" value="<?= esc($cafe['harga'] ?? old('harga')) ?>" required></div>
        <div class="col-md-3"><label class="form-label">Rating</label><input type="number" step="0.1" name="rating" class="form-control" value="<?= esc($cafe['rating'] ?? old('rating')) ?>" required></div>
    </div>
    <button class="btn btn-primary mt-3">Simpan</button>
    <a href="/cafe" class="btn btn-secondary mt-3">Kembali</a>
</form>
<?= $this->endSection() ?>

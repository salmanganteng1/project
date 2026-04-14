<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h4><?= $mode === 'create' ? 'Tambah' : 'Edit' ?> Kriteria</h4>
<form method="post" action="<?= $mode === 'create' ? '/kriteria' : '/kriteria/' . $kriteria['id'] ?>">
    <?= csrf_field() ?>
    <?php if ($mode === 'edit'): ?><input type="hidden" name="_method" value="PUT"><?php endif; ?>
    <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Nama Kriteria</label><input name="nama_kriteria" class="form-control" value="<?= esc($kriteria['nama_kriteria'] ?? old('nama_kriteria')) ?>" required></div>
        <div class="col-md-4"><label class="form-label">Tipe</label><select name="tipe" class="form-select"><option value="benefit">Benefit</option><option value="cost">Cost</option></select></div>
        <div class="col-md-4"><label class="form-label">Prioritas ROC</label><input type="number" name="prioritas_roc" class="form-control" value="<?= esc($kriteria['prioritas_roc'] ?? old('prioritas_roc')) ?>" required></div>
    </div>
    <button class="btn btn-primary mt-3">Simpan</button>
    <a href="/kriteria" class="btn btn-secondary mt-3">Kembali</a>
</form>
<?= $this->endSection() ?>

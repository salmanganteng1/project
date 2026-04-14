<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h4>Input Penilaian Alternatif</h4>
<form method="post" action="/penilaian/store">
    <?= csrf_field() ?>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Café</th>
                    <?php foreach ($kriterias as $k): ?><th><?= esc($k['nama_kriteria']) ?></th><?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cafes as $c): ?>
                    <tr>
                        <td><?= esc($c['nama']) ?></td>
                        <?php foreach ($kriterias as $k): ?>
                            <td>
                                <input type="number" step="0.01" class="form-control"
                                       name="nilai[<?= $c['id'] ?>][<?= $k['id'] ?>]"
                                       value="<?= esc($nilaiMap[$c['id']][$k['id']] ?? 0) ?>" required>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <button class="btn btn-primary">Simpan Penilaian</button>
</form>
<?= $this->endSection() ?>

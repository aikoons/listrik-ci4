<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title mb-0"><i class="fas fa-user-plus me-2"></i>Tambah Pelanggan</h4>
    <a href="<?= base_url('pelanggan') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li>
                            <?= $error ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('pelanggan/store') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">No. Pelanggan</label>
                <input type="text" class="form-control" name="no_pelanggan" value="<?= $no_pelanggan ?>" readonly>
                <small class="text-muted">Nomor pelanggan akan digenerate otomatis</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nama" value="<?= old('nama') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat <span class="text-danger">*</span></label>
                <textarea class="form-control" name="alamat" rows="3" required><?= old('alamat') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="text" class="form-control" name="no_telepon" value="<?= old('no_telepon') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Daya Listrik <span class="text-danger">*</span></label>
                <select class="form-select" name="daya_listrik" required>
                    <option value="">-- Pilih Daya --</option>
                    <?php foreach ($tarif as $t): ?>
                        <option value="<?= $t['daya_listrik'] ?>" <?= old('daya_listrik') == $t['daya_listrik'] ? 'selected' : '' ?>>
                            <?= number_format($t['daya_listrik']) ?> Watt - Rp
                            <?= number_format($t['tarif_per_kwh']) ?>/kWh
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="reset" class="btn btn-secondary"><i class="fas fa-undo me-2"></i>Reset</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Simpan</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
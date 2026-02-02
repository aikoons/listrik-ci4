<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title mb-0"><i class="fas fa-edit me-2"></i>Edit Penggunaan Listrik</h4>
    <a href="<?= base_url('penggunaan') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('penggunaan/update/' . $penggunaan['id_penggunaan']) ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Pelanggan</label>
                <select class="form-select" disabled>
                    <?php foreach ($pelanggan as $p): ?>
                        <option value="<?= $p['id_pelanggan'] ?>" <?= $penggunaan['id_pelanggan'] == $p['id_pelanggan'] ? 'selected' : '' ?>>
                            <?= $p['no_pelanggan'] ?> -
                            <?= $p['nama'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted">Pelanggan tidak dapat diubah</small>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Bulan <span class="text-danger">*</span></label>
                        <select class="form-select" name="bulan" required>
                            <?php foreach ($bulan as $key => $val): ?>
                                <option value="<?= $key ?>" <?= $penggunaan['bulan'] == $key ? 'selected' : '' ?>>
                                    <?= $val ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Tahun <span class="text-danger">*</span></label>
                        <select class="form-select" name="tahun" required>
                            <?php foreach ($tahun as $t): ?>
                                <option value="<?= $t ?>" <?= $penggunaan['tahun'] == $t ? 'selected' : '' ?>>
                                    <?= $t ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Meter Awal (kWh) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="meter_awal"
                            value="<?= $penggunaan['meter_awal'] ?>" min="0" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Meter Akhir (kWh) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="meter_akhir"
                            value="<?= $penggunaan['meter_akhir'] ?>" min="0" required>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Update</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
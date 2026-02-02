<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title mb-0"><i class="fas fa-plus me-2"></i>Input Penggunaan Listrik</h4>
    <a href="<?= base_url('penggunaan') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('penggunaan/store') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Pelanggan <span class="text-danger">*</span></label>
                <select class="form-select" name="id_pelanggan" id="id_pelanggan" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    <?php foreach ($pelanggan as $p): ?>
                        <option value="<?= $p['id_pelanggan'] ?>">
                            <?= $p['no_pelanggan'] ?> -
                            <?= $p['nama'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Bulan <span class="text-danger">*</span></label>
                        <select class="form-select" name="bulan" required>
                            <?php foreach ($bulan as $key => $val): ?>
                                <option value="<?= $key ?>" <?= $key == date('n') ? 'selected' : '' ?>>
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
                                <option value="<?= $t ?>" <?= $t == date('Y') ? 'selected' : '' ?>>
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
                        <input type="number" class="form-control" name="meter_awal" id="meter_awal" min="0" required>
                        <small class="text-muted" id="meter_hint">Pilih pelanggan untuk auto-fill</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Meter Akhir (kWh) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="meter_akhir" id="meter_akhir" min="0" required>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="reset" class="btn btn-secondary"><i class="fas fa-undo me-2"></i>Reset</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Simpan</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.getElementById('id_pelanggan').addEventListener('change', function () {
        const idPelanggan = this.value;
        if (idPelanggan) {
            fetch('<?= base_url('penggunaan/getLastMeter') ?>?id_pelanggan=' + idPelanggan)
                .then(res => res.json())
                .then(data => {
                    document.getElementById('meter_awal').value = data.meter_awal;
                    document.getElementById('meter_hint').textContent = 'Meter terakhir: ' + data.meter_awal + ' kWh';
                });
        }
    });
</script>
<?= $this->endSection() ?>
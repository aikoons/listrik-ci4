<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<h4 class="page-title">
    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
</h4>

<?php if ($is_admin): ?>
    <!-- Admin Dashboard -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>
                            <?= $total_pelanggan ?>
                        </h3>
                        <p>Total Pelanggan</p>
                    </div>
                    <div class="icon primary"><i class="fas fa-users"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>
                            <?= $statistics['total_tagihan'] ?>
                        </h3>
                        <p>Total Tagihan</p>
                    </div>
                    <div class="icon info"><i class="fas fa-file-invoice"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>
                            <?= $statistics['total_lunas'] ?>
                        </h3>
                        <p>Tagihan Lunas</p>
                    </div>
                    <div class="icon success"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>
                            <?= $statistics['total_belum_bayar'] ?>
                        </h3>
                        <p>Belum Bayar</p>
                    </div>
                    <div class="icon danger"><i class="fas fa-exclamation-circle"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>Rp
                            <?= number_format($statistics['total_pendapatan'], 0, ',', '.') ?>
                        </h3>
                        <p><i class="fas fa-arrow-up text-success me-1"></i>Total Pendapatan</p>
                    </div>
                    <div class="icon success"><i class="fas fa-wallet"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>Rp
                            <?= number_format($statistics['total_piutang'], 0, ',', '.') ?>
                        </h3>
                        <p><i class="fas fa-exclamation-triangle text-warning me-1"></i>Total Piutang</p>
                    </div>
                    <div class="icon warning"><i class="fas fa-hand-holding-usd"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Tagihan Belum Dibayar</h5>
                    <a href="<?= base_url('tagihan') ?>" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No. Pelanggan</th>
                                    <th>Nama</th>
                                    <th>Periode</th>
                                    <th>Jumlah</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($tagihan_belum_bayar)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="fas fa-check-circle fa-2x mb-2 text-success"></i>
                                            <p class="mb-0">Semua tagihan sudah lunas!</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach (array_slice($tagihan_belum_bayar, 0, 5) as $t): ?>
                                        <tr>
                                            <td><strong>
                                                    <?= $t['no_pelanggan'] ?>
                                                </strong></td>
                                            <td>
                                                <?= $t['nama'] ?>
                                            </td>
                                            <td>
                                                <?= $t['bulan'] ?>/
                                                <?= $t['tahun'] ?>
                                            </td>
                                            <td><strong>Rp
                                                    <?= number_format($t['jumlah_bayar'], 0, ',', '.') ?>
                                                </strong></td>
                                            <td>
                                                <a href="<?= base_url('tagihan/bayar/' . $t['id_tagihan']) ?>"
                                                    class="btn btn-success btn-sm">
                                                    <i class="fas fa-money-bill-wave"></i> Bayar
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Pelanggan per Daya</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartDaya" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- Pelanggan Dashboard -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <div class="icon primary mx-auto mb-3 mb-md-0"
                                style="width: 80px; height: 80px; border-radius: 20px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="fas fa-user fa-2x text-white"></i>
                            </div>
                        </div>
                        <div class="col-md-10">
                            <h4 class="mb-1">
                                <?= $pelanggan['nama'] ?? '-' ?>
                            </h4>
                            <p class="text-muted mb-2"><i class="fas fa-id-card me-2"></i>
                                <?= $pelanggan['no_pelanggan'] ?? '-' ?>
                            </p>
                            <p class="mb-0">
                                <span class="badge bg-primary me-2"><i class="fas fa-bolt me-1"></i>
                                    <?= $pelanggan['daya_listrik'] ?? '-' ?> Watt
                                </span>
                                <span class="text-muted"><i class="fas fa-map-marker-alt me-1"></i>
                                    <?= $pelanggan['alamat'] ?? '-' ?>
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>
                            <?= $total_tagihan ?>
                        </h3>
                        <p>Total Tagihan</p>
                    </div>
                    <div class="icon info"><i class="fas fa-file-invoice"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>Rp
                            <?= number_format($total_belum_bayar, 0, ',', '.') ?>
                        </h3>
                        <p>Belum Dibayar</p>
                    </div>
                    <div class="icon warning"><i class="fas fa-exclamation-circle"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3>
                            <?= count($penggunaan) ?>
                        </h3>
                        <p>Riwayat Penggunaan</p>
                    </div>
                    <div class="icon primary"><i class="fas fa-chart-line"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Tagihan Anda</h5>
            <a href="<?= base_url('tagihan') ?>" class="btn btn-sm btn-primary">Lihat Semua</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Periode</th>
                            <th>Total kWh</th>
                            <th>Jumlah Bayar</th>
                            <th>Status</th>
                            <th>Jatuh Tempo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($tagihan)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada tagihan</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($tagihan as $t): ?>
                                <tr>
                                    <td>
                                        <?= $t['bulan'] ?>/
                                        <?= $t['tahun'] ?>
                                    </td>
                                    <td>
                                        <?= number_format($t['total_kwh'], 0, ',', '.') ?> kWh
                                    </td>
                                    <td><strong>Rp
                                            <?= number_format($t['jumlah_bayar'], 0, ',', '.') ?>
                                        </strong></td>
                                    <td>
                                        <?php if ($t['status'] === 'LUNAS'): ?>
                                            <span class="badge badge-lunas"><i class="fas fa-check-circle me-1"></i>LUNAS</span>
                                        <?php else: ?>
                                            <span class="badge badge-belum"><i class="fas fa-clock me-1"></i>BELUM BAYAR</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= date('d/m/Y', strtotime($t['tanggal_jatuh_tempo'])) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if ($is_admin && !empty($pelanggan_by_daya)): ?>
    <script>
        const ctx = document.getElementById('chartDaya').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: [<?php foreach ($pelanggan_by_daya as $p)
                    echo "'{$p['daya_listrik']} Watt',"; ?>],
            datasets: [{
                data: [<?php foreach ($pelanggan_by_daya as $p)
                    echo "{$p['total']},"; ?>],
            backgroundColor: ['rgba(102, 126, 234, 0.8)', 'rgba(72, 187, 120, 0.8)', 'rgba(237, 137, 54, 0.8)', 'rgba(245, 101, 101, 0.8)', 'rgba(66, 153, 225, 0.8)'],
            borderWidth: 0
        }]
            },
            options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
        });
    </script>
<?php endif; ?>
<?= $this->endSection() ?>
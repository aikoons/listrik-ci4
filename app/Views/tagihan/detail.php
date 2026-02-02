<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title mb-0">
        <i class="fas fa-file-invoice me-2"></i>Detail Tagihan
    </h4>
    <div>
        <a href="<?= base_url('tagihan/print/' . $tagihan['id_tagihan']) ?>" class="btn btn-secondary" target="_blank">
            <i class="fas fa-print me-2"></i>Cetak
        </a>
        <a href="<?= base_url('tagihan') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Tagihan</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">Data Pelanggan</h6>
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th width="40%">No. Pelanggan</th>
                                <td><strong><?= $tagihan['no_pelanggan'] ?></strong></td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td><?= $tagihan['nama'] ?></td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td><?= $tagihan['alamat'] ?></td>
                            </tr>
                            <tr>
                                <th>Daya Listrik</th>
                                <td><span class="badge bg-primary"><?= number_format($tagihan['daya_listrik']) ?> W</span></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">Data Penggunaan</h6>
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th width="40%">Periode</th>
                                <td>
                                    <?php
                                    $bulanNama = [
                                        1 => 'Januari',
                                        2 => 'Februari',
                                        3 => 'Maret',
                                        4 => 'April',
                                        5 => 'Mei',
                                        6 => 'Juni',
                                        7 => 'Juli',
                                        8 => 'Agustus',
                                        9 => 'September',
                                        10 => 'Oktober',
                                        11 => 'November',
                                        12 => 'Desember'
                                    ];
                                    ?>
                                    <strong><?= $bulanNama[$tagihan['bulan']] ?> <?= $tagihan['tahun'] ?></strong>
                                </td>
                            </tr>
                            <tr>
                                <th>Meter Awal</th>
                                <td><?= number_format($tagihan['meter_awal'], 0, ',', '.') ?> kWh</td>
                            </tr>
                            <tr>
                                <th>Meter Akhir</th>
                                <td><?= number_format($tagihan['meter_akhir'], 0, ',', '.') ?> kWh</td>
                            </tr>
                            <tr>
                                <th>Total Penggunaan</th>
                                <td><strong><?= number_format($tagihan['total_kwh'], 0, ',', '.') ?> kWh</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">Perhitungan</h6>
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th>Tarif per kWh</th>
                                <td>Rp <?= number_format($tagihan['tarif_per_kwh'], 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <th>Total kWh</th>
                                <td><?= number_format($tagihan['total_kwh'], 0, ',', '.') ?></td>
                            </tr>
                            <tr class="fw-bold">
                                <th>Jumlah Bayar</th>
                                <td class="text-primary fs-5">Rp <?= number_format($tagihan['jumlah_bayar'], 0, ',', '.') ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">Status Pembayaran</h6>
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th>Status</th>
                                <td>
                                    <?php if ($tagihan['status'] === 'LUNAS'): ?>
                                            <span class="badge badge-lunas fs-6">
                                                <i class="fas fa-check-circle me-1"></i>LUNAS
                                            </span>
                                    <?php else: ?>
                                            <span class="badge badge-belum fs-6">
                                                <i class="fas fa-clock me-1"></i>BELUM BAYAR
                                            </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Jatuh Tempo</th>
                                <td><?= date('d F Y', strtotime($tagihan['tanggal_jatuh_tempo'])) ?></td>
                            </tr>
                            <?php if ($tagihan['tanggal_bayar']): ?>
                                    <tr>
                                        <th>Tanggal Bayar</th>
                                        <td><?= date('d F Y H:i', strtotime($tagihan['tanggal_bayar'])) ?></td>
                                    </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>

                <?php if ($tagihan['status'] !== 'LUNAS'): ?>
                        <hr>
                        <div class="text-end">
                            <a href="<?= base_url('tagihan/bayar/' . $tagihan['id_tagihan']) ?>" 
                               class="btn btn-success btn-lg"
                               onclick="return confirm('Konfirmasi pembayaran tagihan ini?')">
                                <i class="fas fa-money-bill-wave me-2"></i>Bayar Sekarang
                            </a>
                        </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="icon <?= $tagihan['status'] === 'LUNAS' ? 'success' : 'warning' ?> mx-auto mb-3"
                    style="width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas <?= $tagihan['status'] === 'LUNAS' ? 'fa-check' : 'fa-hourglass-half' ?> fa-2x"></i>
                </div>
                <h4 class="mb-1">Rp <?= number_format($tagihan['jumlah_bayar'], 0, ',', '.') ?></h4>
                <p class="text-muted mb-3">Periode <?= $bulanNama[$tagihan['bulan']] ?> <?= $tagihan['tahun'] ?></p>
                <?php if ($tagihan['status'] === 'LUNAS'): ?>
                        <div class="alert alert-success mb-0">
                            <i class="fas fa-check-circle me-2"></i>Tagihan sudah dibayar
                        </div>
                <?php else: ?>
                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Jatuh tempo: <?= date('d/m/Y', strtotime($tagihan['tanggal_jatuh_tempo'])) ?>
                        </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

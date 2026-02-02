<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title mb-0">
        <i class="fas fa-file-invoice-dollar me-2"></i>Data Tagihan
    </h4>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>No</th>
                        <?php if ($is_admin): ?>
                            <th>No. Pelanggan</th>
                            <th>Nama</th>
                        <?php endif; ?>
                        <th>Periode</th>
                        <th>Total kWh</th>
                        <th>Jumlah Bayar</th>
                        <th>Status</th>
                        <th>Jatuh Tempo</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($tagihan as $t): ?>
                        <tr>
                            <td>
                                <?= $no++ ?>
                            </td>
                            <?php if ($is_admin): ?>
                                <td><strong>
                                        <?= $t['no_pelanggan'] ?>
                                    </strong></td>
                                <td>
                                    <?= $t['nama'] ?>
                                </td>
                            <?php endif; ?>
                            <td>
                                <?php
                                $bulanNama = [
                                    1 => 'Jan',
                                    2 => 'Feb',
                                    3 => 'Mar',
                                    4 => 'Apr',
                                    5 => 'Mei',
                                    6 => 'Jun',
                                    7 => 'Jul',
                                    8 => 'Agu',
                                    9 => 'Sep',
                                    10 => 'Okt',
                                    11 => 'Nov',
                                    12 => 'Des'
                                ];
                                ?>
                                <?= $bulanNama[$t['bulan']] ?>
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
                                    <span class="badge badge-lunas">
                                        <i class="fas fa-check-circle me-1"></i>LUNAS
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-belum">
                                        <i class="fas fa-clock me-1"></i>BELUM BAYAR
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $jatuhTempo = strtotime($t['tanggal_jatuh_tempo']);
                                $isOverdue = $jatuhTempo < time() && $t['status'] !== 'LUNAS';
                                ?>
                                <span class="<?= $isOverdue ? 'text-danger fw-bold' : '' ?>">
                                    <?= date('d/m/Y', $jatuhTempo) ?>
                                    <?php if ($isOverdue): ?>
                                        <i class="fas fa-exclamation-triangle ms-1"></i>
                                    <?php endif; ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= base_url('tagihan/detail/' . $t['id_tagihan']) ?>" class="btn btn-info"
                                        title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <?php if ($t['status'] !== 'LUNAS'): ?>
                                        <a href="<?= base_url('tagihan/bayar/' . $t['id_tagihan']) ?>" class="btn btn-success"
                                            title="Bayar Tagihan"
                                            onclick="return confirm('Konfirmasi pembayaran tagihan ini?')">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?= base_url('tagihan/print/' . $t['id_tagihan']) ?>" class="btn btn-secondary"
                                        title="Print" target="_blank">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
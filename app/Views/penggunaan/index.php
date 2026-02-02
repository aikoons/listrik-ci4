<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title mb-0"><i class="fas fa-chart-line me-2"></i>Data Penggunaan Listrik</h4>
    <?php if ($is_admin): ?>
        <a href="<?= base_url('penggunaan/create') ?>" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Input
            Penggunaan</a>
    <?php endif; ?>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i>
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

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
                        <th>Meter Awal</th>
                        <th>Meter Akhir</th>
                        <th>Total kWh</th>
                        <?php if ($is_admin): ?>
                            <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($penggunaan as $p): ?>
                        <tr>
                            <td>
                                <?= $no++ ?>
                            </td>
                            <?php if ($is_admin): ?>
                                <td><strong>
                                        <?= $p['no_pelanggan'] ?>
                                    </strong></td>
                                <td>
                                    <?= $p['nama'] ?>
                                </td>
                            <?php endif; ?>
                            <td>
                                <?= $p['bulan'] ?>/
                                <?= $p['tahun'] ?>
                            </td>
                            <td>
                                <?= number_format($p['meter_awal'], 0, ',', '.') ?>
                            </td>
                            <td>
                                <?= number_format($p['meter_akhir'], 0, ',', '.') ?>
                            </td>
                            <td><strong>
                                    <?= number_format($p['meter_akhir'] - $p['meter_awal'], 0, ',', '.') ?> kWh
                                </strong></td>
                            <?php if ($is_admin): ?>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('penggunaan/edit/' . $p['id_penggunaan']) ?>"
                                            class="btn btn-warning" title="Edit"><i class="fas fa-edit"></i></a>
                                        <a href="<?= base_url('penggunaan/delete/' . $p['id_penggunaan']) ?>"
                                            class="btn btn-danger" title="Hapus"
                                            onclick="return confirm('Yakin ingin menghapus?')"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
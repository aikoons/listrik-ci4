<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title mb-0"><i class="fas fa-users me-2"></i>Data Pelanggan</h4>
    <a href="<?= base_url('pelanggan/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Tambah Pelanggan
    </a>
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
                        <th>No. Pelanggan</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>No. Telepon</th>
                        <th>Daya</th>
                        <th>Tarif/kWh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($pelanggan as $p): ?>
                        <tr>
                            <td>
                                <?= $no++ ?>
                            </td>
                            <td><strong>
                                    <?= $p['no_pelanggan'] ?>
                                </strong></td>
                            <td>
                                <?= $p['nama'] ?>
                            </td>
                            <td>
                                <?= $p['alamat'] ?>
                            </td>
                            <td>
                                <?= $p['no_telepon'] ?: '-' ?>
                            </td>
                            <td><span class="badge bg-primary">
                                    <?= number_format($p['daya_listrik']) ?> W
                                </span></td>
                            <td>Rp
                                <?= number_format($p['tarif_per_kwh'] ?? 0, 0, ',', '.') ?>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= base_url('pelanggan/view/' . $p['id_pelanggan']) ?>" class="btn btn-info"
                                        title="Detail"><i class="fas fa-eye"></i></a>
                                    <a href="<?= base_url('pelanggan/edit/' . $p['id_pelanggan']) ?>"
                                        class="btn btn-warning" title="Edit"><i class="fas fa-edit"></i></a>
                                    <a href="<?= base_url('pelanggan/delete/' . $p['id_pelanggan']) ?>"
                                        class="btn btn-danger" title="Hapus"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')"><i
                                            class="fas fa-trash"></i></a>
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
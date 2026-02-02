<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title mb-0"><i class="fas fa-user me-2"></i>Detail Pelanggan</h4>
    <div>
        <a href="<?= base_url('pelanggan/edit/' . $pelanggan['id_pelanggan']) ?>" class="btn btn-warning"><i
                class="fas fa-edit me-2"></i>Edit</a>
        <a href="<?= base_url('pelanggan') ?>" class="btn btn-secondary"><i
                class="fas fa-arrow-left me-2"></i>Kembali</a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Pelanggan</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">No. Pelanggan</th>
                        <td><strong>
                                <?= $pelanggan['no_pelanggan'] ?>
                            </strong></td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>
                            <?= $pelanggan['nama'] ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>
                            <?= $pelanggan['alamat'] ?>
                        </td>
                    </tr>
                    <tr>
                        <th>No. Telepon</th>
                        <td>
                            <?= $pelanggan['no_telepon'] ?: '-' ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Daya Listrik</th>
                        <td><span class="badge bg-primary">
                                <?= number_format($pelanggan['daya_listrik']) ?> Watt
                            </span></td>
                    </tr>
                    <tr>
                        <th>Tarif per kWh</th>
                        <td>Rp
                            <?= number_format($tarif['tarif_per_kwh'] ?? 0, 0, ',', '.') ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Terdaftar</th>
                        <td>
                            <?= date('d F Y H:i', strtotime($pelanggan['created_at'])) ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
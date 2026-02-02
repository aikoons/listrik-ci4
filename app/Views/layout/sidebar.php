<div class="sidebar">
    <div class="brand">
        <h4><i class="fas fa-bolt me-2"></i><span>PLN</span> Pascabayar</h4>
    </div>

    <nav class="nav flex-column mt-3">
        <a class="nav-link <?= uri_string() == 'dashboard' ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>

        <?php if (session()->get('nama_level') === 'Admin'): ?>
            <a class="nav-link <?= strpos(uri_string(), 'pelanggan') !== false ? 'active' : '' ?>"
                href="<?= base_url('pelanggan') ?>">
                <i class="fas fa-users"></i> Data Pelanggan
            </a>
        <?php endif; ?>

        <a class="nav-link <?= strpos(uri_string(), 'penggunaan') !== false ? 'active' : '' ?>"
            href="<?= base_url('penggunaan') ?>">
            <i class="fas fa-chart-line"></i> Penggunaan Listrik
        </a>

        <a class="nav-link <?= strpos(uri_string(), 'tagihan') !== false ? 'active' : '' ?>"
            href="<?= base_url('tagihan') ?>">
            <i class="fas fa-file-invoice-dollar"></i> Tagihan
        </a>

        <hr class="my-3" style="border-color: rgba(255,255,255,0.1);">

        <a class="nav-link text-danger" href="<?= base_url('auth/logout') ?>">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</div>
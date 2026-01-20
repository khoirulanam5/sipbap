<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center m-4" href="">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-building fa-2x text-light"></i>
                </div>
                <div class="sidebar-brand-text ml-2">Dinas Pertanian</div>
            </a>
            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- MENU KEPALA DINAS -->
            <?php if($this->session->userdata('role') == 'Kepala Dinas'): ?>
                <li class="nav-item <?= ($this->uri->segment(2) == 'dashboard') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('kepala/dashboard') ?>">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item <?= ($this->uri->segment(2) == 'pengajuan') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('kepala/pengajuan') ?>">
                        <i class="fas fa-stamp"></i>
                        <span>Verifikasi Pengajuan</span>
                    </a>
                </li>
            <?php endif; ?>

            <!-- MENU ADMIN DINAS -->
            <?php if($this->session->userdata('role') == 'Admin Dinas'): ?>
                <li class="nav-item <?= ($this->uri->segment(2) == 'dashboard') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('admin/dashboard') ?>">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item <?= ($this->uri->segment(2) == 'pengajuan') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('admin/pengajuan') ?>">
                        <i class="fas fa-check-circle"></i>
                        <span>Verifikasi Pengajuan</span>
                    </a>
                </li>
                <li class="nav-item <?= ($this->uri->segment(2) == 'penerima') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('admin/penerima') ?>">
                        <i class="fas fa-clipboard-check"></i>
                        <span>Daftar Penerima</span>
                    </a>
                </li>
                <li class="nav-item <?= ($this->uri->segment(2) == 'stockalat') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('admin/stockalat') ?>">
                        <i class="fas fa-warehouse"></i>
                        <span>Stock Alat</span>
                    </a>
                </li>
                <li class="nav-item <?= ($this->uri->segment(2) == 'petani') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('admin/petani') ?>">
                        <i class="fas fa-fw fa-users"></i>
                        <span>Data Petani</span>
                    </a>
                </li>
                <li class="nav-item <?= ($this->uri->segment(2) == 'user') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('admin/user') ?>">
                        <i class="fas fa-fw fa-user"></i>
                        <span>Data User</span>
                    </a>
                </li>
            <?php endif; ?>

            <!-- MENU PETANI/KELompok TANI -->
            <?php if($this->session->userdata('role') == 'Petani/Kelompok Tani'): ?>
                <li class="nav-item <?= ($this->uri->segment(2) == 'dashboard') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('petani/dashboard') ?>">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item <?= ($this->uri->segment(2) == 'pengajuan') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('petani/pengajuan') ?>">
                        <i class="fas fa-file-upload"></i>
                        <span>Pengajuan Bantuan</span>
                    </a>
                </li>
                <li class="nav-item <?= ($this->uri->segment(2) == 'penerima') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('petani/penerima') ?>">
                        <i class="fas fa-hands-helping"></i>
                        <span>Penerima Bantuan</span>
                    </a>
                </li>
            <?php endif; ?>

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->
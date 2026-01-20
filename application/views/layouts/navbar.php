<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">
        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

            <!-- Sidebar Toggle (Topbar) -->
            <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                <i class="fa fa-bars"></i>
            </button>

            <!-- Topbar Navbar -->
            <ul class="navbar-nav ml-auto">

                <div class="navbar">

                    <div class="topbar-divider d-none d-sm-block"></div>
                        <ul class="nav navbar-nav navbar-right">

                            <div class="sidebar-brand-text ml-2">
                                <p class="d-inline"><?= $this->session->userdata('role') ?></p>
                            </div>
                            <a class="btn btn-default btn-sm logout ml-3" href="<?= base_url('auth/logout') ?>">
                                <i class="fas fa-fw fa-power-off"></i>
                            </a>
                        </ul>

                    </div>
                </ul>
            </nav>
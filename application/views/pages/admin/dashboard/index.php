<div class="container-fluid">

    <div class="row">
    <?= $this->session->flashdata('message') ?>
        <!-- Earnings (Monthly) Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Menunggu Verifikasi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $menunggu ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Earnings (Monthly) Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Verifikasi Admin</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $verifikasi_admin ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Earnings (Monthly) Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Verifikasi Kepala</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $verifikasi_kepala ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-tie fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Requests Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Daftar Penerima Bantuan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $penerima ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-12 col-sm-12 col-12">
        <div class="card shadow-lg border-0" style="border-radius: 18px;">
            <div class="card-body">

                <center>
                    <h3 class="header-title mb-2">
                        Selamat Datang <?= $this->session->userdata('nama') ?>
                    </h3>
                    <p class="text-muted">
                        Anda login sebagai <strong><?= $this->session->userdata('role') ?></strong>
                    </p>
                </center>

                <div class="row text-center mt-4">

                    <!-- Step 1 -->
                    <div class="col-md-4 mb-4">
                        <div class="p-4 shadow-sm rounded bg-light h-100">
                            <i class="fas fa-file-alt fa-3x mb-3 text-primary"></i>
                            <h5 class="mt-2">1. Pengajuan Berkas</h5>
                            <p class="text-muted">
                                Petani mengisi formulir dan mengunggah berkas persyaratan bantuan alat pertanian.
                            </p>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="col-md-4 mb-4">
                        <div class="p-4 shadow-sm rounded bg-light h-100">
                            <i class="fas fa-check-circle fa-3x mb-3 text-warning"></i>
                            <h5 class="mt-2">2. Verifikasi Admin</h5>
                            <p class="text-muted">
                                Admin memeriksa kelengkapan serta kesesuaian data pengajuan.
                            </p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="col-md-4 mb-4">
                        <div class="p-4 shadow-sm rounded bg-light h-100">
                            <i class="fas fa-user-check fa-3x mb-3 text-success"></i>
                            <h5 class="mt-2">3. Persetujuan Kepala Dinas</h5>
                            <p class="text-muted">
                                Kepala dinas memberikan persetujuan akhir terhadap pengajuan bantuan.
                            </p>
                        </div>
                    </div>

                </div>

                <center class="mt-3">
                    <i class="fas fa-seedling fa-4x text-success"></i>
                    <p class="text-muted mt-2">
                        Sistem Informasi Pengajuan Bantuan Alat Pertanian<br>
                        Dinas Pertanian & Pangan Kabupaten Kudus
                    </p>
                </center>

            </div>
        </div>
    </div>

</div>
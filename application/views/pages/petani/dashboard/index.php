<div class="container-fluid">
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
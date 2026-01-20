<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Home | Dinas Pertanian</title>
    <link rel="shortcut icon" href="<?= base_url('assets/img/logo.png') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        .hero {
            background: url('https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;
            height: 90vh;
            color: #fff;
            display: flex;
            align-items: center;
            text-shadow: 1px 1px 8px rgba(0,0,0,0.6);
        }
        .step-box {
            border-radius: 15px;
            background: #fff;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        footer {
            background: #fda90dff;
            color: #fff;
            padding: 20px 0;
        }
        /* Efek ketika card diklik */
    .step-card:active {
        transform: scale(0.97);
        transition: 0.1s ease-in-out;
    }
    /* Efek hover dan klik card */
    .info-card {
        cursor: pointer;
        transition: 0.25s ease;
        border-radius: 18px;
    }
    .info-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 25px rgba(0,0,0,0.12);
    }
    .info-card:active {
        transform: scale(0.96);
    }
    /* Efek hover untuk semua .step-box */
    .step-box {
        background: #ffffff;
        padding: 25px;
        border-radius: 18px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: 0.3s ease;
        cursor: pointer;
    }
    .step-box:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.18);
    }
    .step-box:active {
        transform: scale(0.96);
    }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3 sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" style="color: #fda90dff;" href="#">🌾 Sistem Bantuan Alat Pertanian</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
            </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                <a class="nav-link fw-semibold" href="#persyaratan">📄 Persyaratan</a>
                </li>

                <li class="nav-item">
                <a class="nav-link fw-semibold" href="#langkah">🛠️ Langkah Pengajuan</a>
                </li>

                <li class="nav-item ms-2">
                    <a class="nav-link px-4 py-2 shadow-sm text-white fw-semibold" 
                    style="background: linear-gradient(45deg, #f4b400, #ffca28); 
                            border-radius: 30px; 
                            transition: 0.3s;" 
                    onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 20px rgba(244,180,0,0.4)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 10px rgba(0,0,0,0.1)'"
                    href="<?= base_url('auth/login') ?>">
                    🚪 Masuk
                    </a>
                </li>

                <li class="nav-item ms-2">
                    <a class="nav-link px-4 py-2 fw-semibold" 
                    style="border: 2px solid #f4b400; 
                            color: #f4b400; 
                            border-radius: 30px;
                            transition: 0.3s;" 
                    onmouseover="this.style.background='#f4b400'; this.style.color='#fff'; this.style.transform='translateY(-4px)'"
                    onmouseout="this.style.background='transparent'; this.style.color='#f4b400'; this.style.transform='translateY(0)'"
                    href="<?= base_url('auth/register') ?>">
                    ✏️ Daftar
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

    <!-- HERO SECTION -->
    <section class="hero d-flex">
        <div class="container text-center">
            <h1 class="fw-bold display-4">Program Bantuan Alat Pertanian</h1>
            <p class="fs-5 mt-3">Dukung peningkatan produktivitas petani dengan mempermudah akses bantuan alat pertanian modern.</p>
            <a href="#persyaratan" class="btn btn-warning btn-lg mt-3">Lihat Persyaratan</a>
        </div>
    </section>

    <!-- PERSYARATAN -->
    <section id="persyaratan" class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-4">Persyaratan Pengajuan</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="step-box h-100">
                        <h5 class="fw-bold">1. Identitas Diri</h5>
                        <p>• KTP (asli & fotokopi)<br>• KK<br>• NIK valid 16 digit</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-box h-100">
                        <h5 class="fw-bold">2. Data Kelompok Tani</h5>
                        <p>• Surat keterangan aktif kelompok tani<br>• SK Ketua Kelompok</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-box h-100">
                        <h5 class="fw-bold">3. Dokumen Pendukung</h5>
                        <p>• Proposal permohonan bantuan<br>• Foto lahan pertanian<br>• Rencana penggunaan alat</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- LANGKAH PENGAJUAN -->
    <section id="langkah" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold mb-4">Langkah Pengajuan Bantuan</h2>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="step-box h-100 text-center">
                        <h5 class="fw-bold">1. Daftar Akun</h5>
                        <p>Buat akun baru melalui menu register.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="step-box h-100 text-center">
                        <h5 class="fw-bold">2. Lengkapi Data</h5>
                        <p>Isi seluruh profil dan dokumen persyaratan.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="step-box h-100 text-center">
                        <h5 class="fw-bold">3. Ajukan Permohonan</h5>
                        <p>Pilih jenis bantuan dan ajukan permohonan.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="step-box h-100 text-center">
                        <h5 class="fw-bold">4. Proses Verifikasi</h5>
                        <p>Permohonan akan diverifikasi oleh petugas.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class=" text-white text-center py-4 mt-5">
    <div class="container">
        <h5 class="fw-bold mb-1">Dinas Pertanian dan Pangan Kabupaten Kudus</h5>
        <p class="mb-2">Jl. Perkantoran Mejobo I, Area Sawah, Mlati Lor, Kec. Kota Kudus</p>
        <small>© 2025 Dinas Pertanian Kudus • All Rights Reserved</small>
    </div>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

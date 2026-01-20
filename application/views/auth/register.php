<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Register | Dinas Pertanian</title>

    <link rel="shortcut icon" href="<?= base_url('assets/img/logo.png') ?>">
    <link href="<?= base_url() ?>assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,900" rel="stylesheet">
    <link href="<?= base_url() ?>assets/css/sb-admin-2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            min-height: 100vh;
        }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(6px);
        }

        .navbar-brand {
            font-weight: 700;
            color: #27ae60 !important;
        }

        .nav-link {
            font-weight: 600;
            color: #27ae60 !important;
        }

        .nav-link:hover {
            color: #1e824c !important;
        }

        .register-card {
            border-radius: 20px;
            overflow: hidden;
        }

        .register-card input,
        .register-card textarea {
            border-radius: 30px;
        }

        .btn-custom {
            border-radius: 30px;
            padding: 10px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light navbar-custom shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url() ?>">🌱 Dinas Pertanian Kudus</a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item ml-2">
                        <a class="nav-link" href="<?= base_url() ?>">Home</a>
                    </li>
                    <li class="nav-item ml-2">
                        <a class="nav-link" href="<?= base_url('auth/login') ?>">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- REGISTER FORM -->
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-8 col-md-10">

                <div class="card shadow-lg register-card">
                    <div class="card-body p-5">

                        <div class="text-center mb-4">
                            <img src="<?= base_url('assets/img/logo.png') ?>" style="width: 90px;" class="mb-3" alt="logo">
                            <h3 class="text-gray-900">Registrasi Akun Petani</h3>
                            <p class="small text-muted">Silakan isi data dengan benar</p>
                        </div>

                        <form method="post" action="<?= base_url('auth/signUp') ?>">

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" required>
                                </div>

                                <div class="form-group col-md-6">
                                    <label>NIK</label>
                                    <input type="number" name="nik" class="form-control" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Tanggal Lahir</label>
                                    <input type="date" name="tgl_lahir" class="form-control" required>
                                </div>

                                <div class="form-group col-md-6">
                                    <label>No HP</label>
                                    <input type="number" name="no_telp" class="form-control" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Alamat Lengkap</label>
                                <textarea name="alamat" rows="2" class="form-control" required></textarea>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Username</label>
                                    <input type="text" name="username" class="form-control" required>
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success btn-custom col-12 mt-3 shadow-sm">
                                Daftar Sekarang
                            </button>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>


    <script src="<?= base_url() ?>assets/vendor/jquery/jquery.min.js"></script>
    <script src="<?= base_url() ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>

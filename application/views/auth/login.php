<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login | Dinas Pertanian</title>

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

        .login-card {
            border-radius: 20px;
            overflow: hidden;
        }

        .btn-custom {
            border-radius: 30px;
            padding: 10px;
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
            color: #27ae60 !important;
            font-weight: 600;
        }

        .nav-link:hover {
            color: #1e824c !important;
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
                        <a class="nav-link" href="<?= base_url('auth/register') ?>">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- LOGIN FORM -->
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8">

                <div class="card shadow-lg login-card">
                    <div class="card-body p-5">

                        <div class="text-center">
                            <img src="<?= base_url('assets/img/logo.png') ?>" style="width: 90px;" class="mb-3" alt="logo">
                            <h4 class="text-gray-900">Login Sistem</h4>
                            <p class="small text-muted mb-4">Dinas Pertanian Kab. Kudus</p>
                        </div>

                        <?= $this->session->flashdata('message') ?>

                        <form method="post" action="<?= base_url('auth/signIn') ?>">
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" class="form-control" name="username" style="border-radius: 30px;">
                                <?= form_error('username', '<small class="text-danger">', '</small>') ?>
                            </div>

                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" class="form-control" name="password" style="border-radius: 30px;">
                                <?= form_error('password', '<small class="text-danger">', '</small>') ?>
                            </div>

                            <button type="submit" class="btn btn-success btn-custom col-12 mt-3 shadow-sm">
                                Masuk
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

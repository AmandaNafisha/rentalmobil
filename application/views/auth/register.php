
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | Rental Mobil ARTA</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background:
                linear-gradient(rgba(0,0,0,.78), rgba(0,0,0,.88)),
                url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1920&q=85');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 15px;
        }

        .register-container {
            width: 100%;
            max-width: 1000px;
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            box-shadow: 0 15px 50px rgba(0,0,0,.4);
        }

        .register-info {
            width: 42%;
            padding: 55px 40px;
            background:
                linear-gradient(rgba(0,0,0,.72), rgba(0,0,0,.88)),
                url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1000&q=85');
            background-size: cover;
            background-position: center;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 25px;
        }

        .brand span {
            color: #e50914;
        }

        .register-info h2 {
            font-size: 27px;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 15px;
        }

        .register-info p {
            font-size: 13px;
            line-height: 1.9;
            color: #ddd;
        }

        .info-line {
            width: 55px;
            height: 4px;
            background: #e50914;
            margin: 5px 0 22px;
            border-radius: 5px;
        }

        .register-form {
            width: 58%;
            padding: 45px 50px;
        }

        .form-title {
            font-size: 25px;
            font-weight: 700;
            color: #151515;
            margin-bottom: 7px;
        }

        .form-subtitle {
            color: #888;
            font-size: 12px;
            margin-bottom: 27px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            font-size: 12px;
            font-weight: 600;
            color: #333;
            margin-bottom: 7px;
        }

        .input-group-text {
            background: #f5f5f5;
            border: 1px solid #ddd;
            border-right: none;
            color: #e50914;
            border-radius: 8px 0 0 8px;
        }

        .form-control {
            height: 45px;
            font-size: 12px;
            border: 1px solid #ddd;
            border-radius: 0 8px 8px 0;
            box-shadow: none !important;
        }

        .form-control:focus {
            border-color: #e50914;
        }

        .btn-register {
            width: 100%;
            height: 47px;
            background: #e50914;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            transition: .3s;
            margin-top: 8px;
        }

        .btn-register:hover {
            background: #bd0009;
            color: #fff;
            transform: translateY(-2px);
        }

        .login-link {
            text-align: center;
            font-size: 12px;
            color: #777;
            margin-top: 22px;
        }

        .login-link a {
            color: #e50914;
            font-weight: 700;
            text-decoration: none;
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 12px;
            font-size: 12px;
            color: #777;
            text-decoration: none;
        }

        .back-home:hover {
            color: #e50914;
        }

        .alert {
            font-size: 12px;
            border-radius: 8px;
        }

        @media (max-width: 768px) {
            .register-container {
                flex-direction: column;
                max-width: 480px;
            }

            .register-info {
                width: 100%;
                padding: 30px;
                min-height: 210px;
            }

            .register-info h2 {
                font-size: 22px;
            }

            .register-form {
                width: 100%;
                padding: 30px 25px;
            }
        }
    </style>
</head>

<body>

<div class="register-container">

    <div class="register-info">
        <div class="brand">ARTA<span>.</span></div>

        <h2>Mulai Perjalananmu Bersama Kami</h2>
        <div class="info-line"></div>

        <p>
            Buat akun Rental Mobil ARTA untuk menikmati kemudahan
            memilih kendaraan dan melakukan pemesanan secara online.
        </p>

        <p style="margin-top:20px;">
            <i class="fas fa-car" style="color:#e50914;"></i>
            Perjalanan nyaman, mudah, dan terpercaya.
        </p>
    </div>

    <div class="register-form">

        <h3 class="form-title">Buat Akun</h3>
        <p class="form-subtitle">
            Silakan isi data berikut untuk membuat akun customer.
        </p>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <?php if (validation_errors()): ?>
            <div class="alert alert-danger">
                <?= validation_errors(); ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('auth/proses_register'); ?>" method="post">

            <?php if ($this->config->item('csrf_protection')): ?>
                <input type="hidden"
                       name="<?= $this->security->get_csrf_token_name(); ?>"
                       value="<?= $this->security->get_csrf_hash(); ?>">
            <?php endif; ?>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="fas fa-user"></i>
                        </span>
                    </div>
                    <input type="text"
                           name="nama"
                           class="form-control"
                           placeholder="Masukkan nama lengkap"
                           value="<?= set_value('nama'); ?>"
                           required>
                </div>
            </div>

            <div class="form-group">
                <label>Username</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="fas fa-user-tag"></i>
                        </span>
                    </div>
                    <input type="text"
                           name="username"
                           class="form-control"
                           placeholder="Buat username"
                           value="<?= set_value('username'); ?>"
                           required>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                    </div>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Buat password"
                           required>
                </div>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                    </div>
                    <input type="password"
                           name="password_confirm"
                           class="form-control"
                           placeholder="Ulangi password"
                           required>
                </div>
            </div>

            <button type="submit" class="btn-register">
                <i class="fas fa-user-plus mr-2"></i> DAFTAR SEKARANG
            </button>

        </form>

        <div class="login-link">
            Sudah punya akun?
            <a href="<?= site_url('auth'); ?>">Login di sini</a>
        </div>

        <a href="<?= site_url('home'); ?>" class="back-home">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Home
        </a>

    </div>
</div>

</body>
</html>


<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Rental Mobil ARTA</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
            overflow-x: hidden;
            position: relative;
        }

        body::before {
            content: "";
            position: fixed;
            top: -160px;
            left: -120px;
            width: 420px;
            height: 300px;
            background: #c91d2b;
            transform: rotate(-35deg);
            opacity: .95;
            z-index: -1;
        }

        body::after {
            content: "";
            position: fixed;
            bottom: -180px;
            right: -100px;
            width: 500px;
            height: 330px;
            background: #171717;
            transform: rotate(-35deg);
            z-index: -1;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1120px;
            min-height: 620px;
            background: #fff;
            border-radius: 18px;
            display: flex;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,.16);
        }

        /* BAGIAN KIRI */
        .login-banner {
            width: 48%;
            background:
                linear-gradient(145deg, rgba(20,20,20,.96), rgba(80,10,16,.91)),
                #171717;
            color: white;
            padding: 55px 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-banner::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border: 65px solid rgba(220,35,48,.18);
            border-radius: 50%;
            right: -190px;
            top: 120px;
        }

        .login-banner::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            background: rgba(210,30,45,.16);
            transform: rotate(45deg);
            right: -130px;
            bottom: -100px;
        }

        .brand {
            position: relative;
            z-index: 2;
        }

        .brand-name {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .brand-name span {
            color: #e52b39;
        }

        .brand-subtitle {
            font-size: 11px;
            letter-spacing: 4px;
            font-weight: 500;
            color: #ddd;
            margin-top: -4px;
        }

        .banner-content {
            position: relative;
            z-index: 2;
            margin-top: 50px;
        }

        .banner-content .small-title {
            color: #ef4551;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .banner-content h1 {
            font-size: 39px;
            line-height: 1.3;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .banner-content h1 span {
            color: #e52b39;
        }

        .banner-content p {
            font-size: 14px;
            line-height: 1.9;
            color: #d0d0d0;
            max-width: 390px;
        }

        .car-illustration {
            position: relative;
            z-index: 2;
            text-align: center;
            margin-top: 30px;
        }

        .car-illustration i {
            font-size: 145px;
            color: rgba(255,255,255,.9);
            filter: drop-shadow(0 12px 12px rgba(0,0,0,.35));
        }

        .banner-footer {
            position: relative;
            z-index: 2;
            font-size: 11px;
            color: #aaa;
            letter-spacing: 1px;
            margin-top: 30px;
        }

        /* BAGIAN KANAN */
        .login-form-section {
            width: 52%;
            padding: 65px 75px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading {
            margin-bottom: 35px;
        }

        .form-heading .welcome {
            color: #d32130;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .form-heading h2 {
            color: #191919;
            font-size: 31px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .form-heading p {
            color: #888;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #333;
            margin-bottom: 9px;
        }

        .input-box {
            height: 54px;
            border: 1px solid #ddd;
            border-radius: 9px;
            display: flex;
            align-items: center;
            padding: 0 17px;
            transition: .3s;
            background: #fff;
        }

        .input-box:focus-within {
            border-color: #d32130;
            box-shadow: 0 0 0 3px rgba(211,33,48,.09);
        }

        .input-box i {
            color: #999;
            font-size: 15px;
            width: 25px;
        }

        .input-box input {
            width: 100%;
            height: 100%;
            border: none;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            color: #222;
            background: transparent;
            padding-left: 8px;
        }

        .input-box input::placeholder {
            color: #aaa;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 3px 0 25px;
            font-size: 12px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #777;
        }

        .remember input {
            accent-color: #d32130;
            width: 15px;
            height: 15px;
        }

        .forgot-link {
            color: #d32130;
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-link:hover {
            color: #99121d;
        }

        .btn-login {
            width: 100%;
            height: 53px;
            border: none;
            border-radius: 9px;
            background: #d32130;
            color: #fff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: .3s;
            box-shadow: 0 7px 17px rgba(211,33,48,.2);
        }

        .btn-login:hover {
            background: #a91623;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(211,33,48,.25);
        }

        .btn-login i {
            margin-left: 8px;
        }

        .register-text {
            text-align: center;
            margin-top: 28px;
            font-size: 12px;
            color: #888;
        }

        .register-text a {
            color: #d32130;
            text-decoration: none;
            font-weight: 700;
            margin-left: 4px;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        .back-home {
            text-align: center;
            margin-top: 17px;
        }

        .back-home a {
            color: #999;
            font-size: 12px;
            text-decoration: none;
        }

        .back-home a:hover {
            color: #d32130;
        }

        .alert-error {
            background: #fff0f1;
            color: #b51c29;
            border-left: 4px solid #d32130;
            padding: 12px 15px;
            border-radius: 5px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .alert-error p {
            margin: 0;
        }

        /* RESPONSIVE */
        @media (max-width: 850px) {
            .login-wrapper {
                max-width: 520px;
                min-height: auto;
            }

            .login-banner {
                display: none;
            }

            .login-form-section {
                width: 100%;
                padding: 55px 45px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 18px 12px;
            }

            .login-wrapper {
                border-radius: 13px;
            }

            .login-form-section {
                padding: 40px 25px;
            }

            .form-heading h2 {
                font-size: 26px;
            }

            .form-options {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <!-- BAGIAN BANNER -->
    <div class="login-banner">

        <div class="brand">
            <div class="brand-name">
                <span>ARTA</span> RENTAL
            </div>
            <div class="brand-subtitle">RENTAL MOBIL</div>
        </div>

        <div class="banner-content">
            <div class="small-title">Welcome to ARTA</div>

            <h1>
                Perjalanan Nyaman
                <span>Dimulai Dari Sini.</span>
            </h1>

            <p>
                Temukan kendaraan yang sesuai dengan kebutuhan perjalanan Anda.
                Nikmati kemudahan pemesanan mobil bersama Rental Mobil ARTA.
            </p>

            <div class="car-illustration">
                <i class="fas fa-car-side"></i>
            </div>
        </div>

        <div class="banner-footer">
            © <?= date('Y'); ?> RENTAL MOBIL ARTA. ALL RIGHTS RESERVED.
        </div>

    </div>


    <!-- BAGIAN FORM LOGIN -->
    <div class="login-form-section">

        <div class="form-heading">
            <div class="welcome">ARTA RENTAL MOBIL</div>
            <h2>Selamat Datang Kembali!</h2>
            <p>Silakan masuk menggunakan akun Anda.</p>
        </div>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert-error">
                <p>
                    <i class="fas fa-exclamation-circle"></i>
                    <?= $this->session->flashdata('error'); ?>
                </p>
            </div>
        <?php endif; ?>

        <?php if (validation_errors()): ?>
            <div class="alert-error">
                <?= validation_errors(); ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('auth/login'); ?>" method="post">

            <div class="form-group">
                <label>Username</label>

                <div class="input-box">
                    <i class="fas fa-user"></i>
                    <input
                        type="text"
                        name="username"
                        placeholder="Masukkan username"
                        value="<?= set_value('username'); ?>"
                        autocomplete="username"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>

                <div class="input-box">
                    <i class="fas fa-lock"></i>
                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                </div>
            </div>

            <div class="form-options">
                <label class="remember">
                    <input type="checkbox" name="remember">
                    Ingat Saya
                </label>
            </div>

            <button type="submit" class="btn-login">
                Login <i class="fas fa-arrow-right"></i>
            </button>

        </form>

        <div class="register-text">
            Belum memiliki akun?
            <a href="<?= site_url('auth/register'); ?>">Daftar Sekarang</a>
        </div>

        <div class="back-home">
            <a href="<?= site_url('home'); ?>">
                <i class="fas fa-arrow-left"></i>
                Kembali ke halaman utama
            </a>
        </div>

    </div>

</div>

</body>
</html>

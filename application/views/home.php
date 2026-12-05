
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$is_login = $this->session->userdata('is_login');
$role     = $this->session->userdata('role');
$nama     = $this->session->userdata('nama');

$url_login  = site_url('auth');
$url_daftar = site_url('auth/register');
$url_logout = site_url('auth/logout');

$url_pesan = ($is_login && $role === 'customer')
    ? site_url('customer/pemesanan')
    : $url_daftar;

$initial = !empty($nama)
    ? strtoupper(mb_substr($nama, 0, 1, 'UTF-8'))
    : 'U';

// Gambar sementara berdasarkan tipe mobil.
// Tabel mobil saat ini belum memiliki kolom gambar.
$gambar_mobil = [
    'avanza' => 'https://imgcdn.oto.com/large/gallery/color/38/1654/toyota-avanza-color-523617.jpg',
    'innova reborn' => 'https://www.carscoops.com/wp-content/uploads/2022/11/Toyota-Innova-Zenix-Indonesia-17s.jpg',
    'pajero sport' => 'https://media.drive.com.au/obj/tx_q:50,rs:auto:1920:1080:1/driveau/upload/cms/uploads/uvc3yrcwinuv0yrbw9sg',
    'brio' => 'https://tse2.mm.bing.net/th/id/OIP.5mGXsv4iVeWESWoe64fPDgHaHa?rs=1&pid=ImgDetMain&o=7&rm=3',
    'ertiga' => 'https://i.pinimg.com/originals/65/48/a5/6548a5a40e1f5ede3f550396e9b9e884.jpg',
    'xenia' => 'https://tse3.mm.bing.net/th/id/OIP.2BkHoMNkyyksnX5UiaxwaAHaFj?r=0&pid=Api&h=220&P=0',
    'fortuner' => 'https://tse3.mm.bing.net/th/id/OIP._OicVTo1bgKig4SotzJzdgHaEK?rs=1&pid=ImgDetMain&o=7&rm=3',
    'hr-v' => 'https://cdn.wheel-size.com/thumbs/81/a1/81a1deda27382230506581395f8a7953.jpg',
    'xpander' => 'https://microsite.mitsubishi-motors.co.id/owner-manual/media/image/originals/post/2023/11/03/xpander-cross.png',
    'rush' => 'https://assets.promediateknologi.id/crop/0x0:0x0/1200x0/webp/photo/2023/04/30/Toyota-Rush-2023-4070691500.jpg'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ARTA Rental Mobil | Sewa Mobil Mudah dan Nyaman</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --arta-red: #df2935;
            --arta-red-dark: #bd1f2a;
            --arta-dark: #151515;
            --arta-text: #252525;
            --arta-muted: #777;
            --arta-light: #f6f6f6;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            color: var(--arta-text);
            background: #fff;
        }

        a { text-decoration: none !important; }

        .arta-navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(17, 17, 17, .98);
            box-shadow: 0 3px 15px rgba(0, 0, 0, .12);
        }

        .arta-navbar .container {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .arta-brand {
            color: #fff !important;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: .5px;
            line-height: 1.15;
        }

        .arta-brand span { color: var(--arta-red); }

        .arta-brand small {
            display: block;
            color: #ddd;
            font-size: 9px;
            letter-spacing: 3px;
            font-weight: 500;
        }

        .arta-nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .arta-nav-links a:not(.arta-btn):not(.arta-account-toggle) {
            color: #eee;
            font-size: 12px;
            font-weight: 500;
            transition: color .2s;
        }

        .arta-nav-links a:not(.arta-btn):hover {
            color: #ff6871;
        }

        .arta-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 22px;
            border: 0;
            border-radius: 30px;
            background: var(--arta-red);
            color: #fff !important;
            font-size: 13px;
            font-weight: 600;
            transition: .2s ease;
        }

        .arta-btn:hover {
            background: var(--arta-red-dark);
            color: #fff;
            transform: translateY(-1px);
        }

        .arta-btn-outline {
            background: transparent;
            border: 1px solid rgba(255,255,255,.7);
        }

        .arta-btn-outline:hover {
            background: #fff;
            color: #222 !important;
        }

        .arta-btn-admin {
            background: #dc3545;
            border: 1px solid #dc3545;
            color: #fff !important;
        }

        .arta-btn-admin:hover {
            background: #bd1f2a;
            border-color: #bd1f2a;
            color: #fff !important;
        }

        .arta-account {
            position: relative;
            display: inline-block;
        }

        .arta-account-toggle {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 7px 13px;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 30px;
            background: transparent;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .arta-account-toggle:hover,
        .arta-account-toggle:focus {
            border-color: var(--arta-red);
            outline: none;
        }

        .arta-avatar {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--arta-red);
            color: #fff;
            font-size: 14px;
            font-weight: 700;
        }

        .arta-account-menu {
            display: none;
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            width: 225px;
            padding: 10px;
            border: 1px solid #333;
            border-radius: 12px;
            background: #171717;
            box-shadow: 0 10px 30px rgba(0,0,0,.35);
            z-index: 1100;
        }

        .arta-account-menu.show { display: block; }

        .arta-account-name {
            padding: 10px;
            margin-bottom: 5px;
            border-bottom: 1px solid #333;
        }

        .arta-account-name strong {
            display: block;
            color: #fff;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .arta-account-name small {
            color: #aaa;
            font-size: 10px;
        }

        .arta-account-menu a {
            display: block;
            padding: 10px;
            border-radius: 7px;
            color: #ddd;
            font-size: 12px;
        }

        .arta-account-menu a:hover {
            background: #292929;
            color: #fff;
        }

        .arta-account-menu a.logout {
            margin-top: 5px;
            border-top: 1px solid #333;
            border-radius: 0 0 7px 7px;
            color: #ff5555;
        }

        .arta-hero {
            min-height: 510px;
            display: flex;
            align-items: center;
            color: #fff;
            background:
                linear-gradient(90deg, rgba(0,0,0,.88) 0%, rgba(0,0,0,.62) 48%, rgba(0,0,0,.12) 100%),
                url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1800&q=85') center/cover no-repeat;
        }

        .arta-hero-content {
            max-width: 620px;
            padding: 75px 0;
        }

        .arta-eyebrow {
            color: #ff6871;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .arta-hero h1 {
            margin: 15px 0 18px;
            color: #fff;
            font-size: clamp(36px, 5vw, 57px);
            line-height: 1.15;
            font-weight: 800;
        }

        .arta-hero h1 span { color: #f0444f; }

        .arta-hero p {
            max-width: 520px;
            margin-bottom: 28px;
            color: #e5e5e5;
            font-size: 14px;
            line-height: 1.9;
        }

        .arta-section { padding: 75px 0; }

        .arta-section-heading {
            margin-bottom: 38px;
            text-align: center;
        }

        .arta-section-heading h2 {
            margin: 0;
            font-size: 30px;
            font-weight: 800;
        }

        .arta-section-heading p {
            margin: 10px 0 0;
            color: var(--arta-muted);
            font-size: 13px;
        }

        .arta-heading-line {
            width: 52px;
            height: 4px;
            margin: 13px auto 0;
            border-radius: 5px;
            background: var(--arta-red);
        }

        .arta-features {
            padding: 28px 0;
            color: #fff;
            background: var(--arta-dark);
        }

        .arta-feature {
            height: 100%;
            padding: 10px 12px;
            text-align: center;
        }

        .arta-feature i {
            display: block;
            margin-bottom: 12px;
            color: #f05a64;
            font-size: 27px;
        }

        .arta-feature h6 {
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: 700;
        }

        .arta-feature p {
            margin: 0;
            color: #aaa;
            font-size: 11px;
        }

        .arta-car-card {
            height: 100%;
            overflow: hidden;
            border: 1px solid #ededed;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 5px 22px rgba(0,0,0,.055);
            transition: transform .25s, box-shadow .25s;
        }

        .arta-car-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(0,0,0,.11);
        }

        .arta-car-image-wrap {
            height: 190px;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f7f7f7;
        }

        .arta-car-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .arta-car-body {
            display: flex;
            flex-direction: column;
            padding: 19px;
        }

        .arta-car-body h5 {
            margin-bottom: 9px;
            font-size: 17px;
            font-weight: 700;
        }

        .arta-tag {
            display: inline-block;
            margin: 0 3px 3px 0;
            padding: 5px 10px;
            border-radius: 20px;
            background: #fff0f1;
            color: #c92330;
            font-size: 10px;
            font-weight: 600;
        }

        .arta-car-info {
            margin: 12px 0;
            color: #777;
            font-size: 11px;
            line-height: 2.1;
        }

        .arta-car-info i {
            width: 17px;
            color: #999;
        }

        .arta-price {
            margin-top: auto;
            margin-bottom: 15px;
            padding: 12px;
            border-radius: 9px;
            background: #f7f7f7;
            text-align: center;
        }

        .arta-price strong {
            display: block;
            margin-bottom: 4px;
            color: var(--arta-red);
            font-size: 17px;
        }

        .arta-price small {
            color: #777;
            font-size: 10px;
            line-height: 1.8;
        }

        .arta-car-body .arta-btn { width: 100%; }

        .arta-about { background: #f7f7f7; }

        .arta-about-image {
            width: 100%;
            height: 350px;
            border-radius: 15px;
            object-fit: cover;
            box-shadow: 0 10px 25px rgba(0,0,0,.1);
        }

        .arta-about-content h2 {
            margin: 12px 0 15px;
            font-size: 30px;
            font-weight: 800;
        }

        .arta-about-content > p {
            color: #666;
            font-size: 13px;
            line-height: 1.9;
        }

        .arta-about-list {
            margin: 20px 0 25px;
            padding: 0;
            list-style: none;
        }

        .arta-about-list li {
            margin-bottom: 12px;
            color: #444;
            font-size: 13px;
        }

        .arta-about-list i {
            margin-right: 9px;
            color: var(--arta-red);
        }

        .arta-review {
            height: 100%;
            padding: 24px;
            border: 1px solid #eee;
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 5px 20px rgba(0,0,0,.05);
        }

        .arta-stars {
            margin-bottom: 12px;
            color: #f3ad28;
            letter-spacing: 2px;
        }

        .arta-review p {
            min-height: 72px;
            color: #666;
            font-size: 12px;
            line-height: 1.8;
        }

        .arta-review strong { font-size: 13px; }

        .arta-cta {
            padding: 43px 0;
            color: #fff;
            background: linear-gradient(100deg, #151515, #333);
        }

        .arta-cta h2 {
            margin-bottom: 8px;
            color: #fff;
            font-size: 25px;
            font-weight: 800;
        }

        .arta-cta p {
            margin: 0;
            color: #ccc;
            font-size: 12px;
        }

        .arta-footer {
            padding: 48px 0 20px;
            color: #fff;
            background: #101010;
        }

        .arta-footer h5 {
            margin-bottom: 17px;
            font-size: 14px;
            font-weight: 700;
        }

        .arta-footer p,
        .arta-footer a {
            color: #aaa;
            font-size: 11px;
            line-height: 1.9;
        }

        .arta-footer a:hover { color: #fff; }

        .arta-footer-links a {
            display: block;
            margin-bottom: 5px;
        }

        .arta-footer .arta-social a {
            display: inline-block;
            margin-right: 13px;
            font-size: 18px;
        }

        .arta-copyright {
            margin-top: 30px;
            padding-top: 18px;
            border-top: 1px solid #303030;
            color: #888;
            font-size: 10px;
        }

        @media (max-width: 991.98px) {
            .arta-navbar .container {
                padding-top: 13px;
                padding-bottom: 13px;
                flex-wrap: wrap;
            }

            .arta-nav-links {
                width: 100%;
                margin-top: 14px;
                gap: 15px;
                flex-wrap: wrap;
            }

            .arta-nav-links a:not(.arta-btn) { font-size: 11px; }
        }

        @media (max-width: 767.98px) {
            .arta-hero { min-height: 430px; }
            .arta-hero-content { padding: 60px 0; }
            .arta-section { padding: 55px 0; }
            .arta-section-heading h2 { font-size: 25px; }
            .arta-about-image { height: 260px; margin-bottom: 25px; }
            .arta-about-content h2 { font-size: 25px; }
            .arta-cta { text-align: center; }
            .arta-cta .arta-btn { margin-top: 20px; }
            .arta-footer .footer-column { margin-bottom: 25px; }
        }

        @media (max-width: 480px) {
            .arta-brand { font-size: 20px; }
            .arta-nav-links { gap: 12px; }
            .arta-nav-links .arta-btn { padding: 9px 15px; }
            .arta-hero h1 { font-size: 36px; }
            .arta-car-image-wrap { height: 175px; }

            .arta-account-toggle {
                padding: 6px 9px;
                font-size: 11px;
            }

            .arta-account-menu {
                right: auto;
                left: 0;
            }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="arta-navbar">
    <div class="container">
        <a href="#beranda" class="arta-brand">
            <span>ARTA</span> RENTAL MOBIL
            <small>PERJALANAN LEBIH MUDAH</small>
        </a>

        <div class="arta-nav-links">
            <a href="#beranda">Beranda</a>
            <a href="#tentang">Tentang Kami</a>
            <a href="#mobil">Daftar Mobil</a>
            <a href="#harga">Harga</a>
            <a href="#testimoni">Testimoni</a>
            <a href="#kontak">Kontak</a>

            <?php if ($is_login && $role === 'customer'): ?>

                <div class="arta-account">
                    <button type="button"
                            class="arta-account-toggle"
                            id="accountToggle"
                            aria-expanded="false"
                            aria-controls="accountMenu">

                        <span class="arta-avatar">
                            <?= html_escape($initial); ?>
                        </span>

                        <span><?= html_escape($nama); ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>

                    <div class="arta-account-menu" id="accountMenu">
                        <div class="arta-account-name">
                            <strong><?= html_escape($nama); ?></strong>
                            <small>Akun Customer ARTA</small>
                        </div>

                        <a href="<?= site_url('customer/riwayat'); ?>">
                            <i class="fas fa-history mr-2"></i>
                            Riwayat Pemesanan
                        </a>

                        <a href="<?= $url_logout; ?>" class="logout">
                            <i class="fas fa-sign-out-alt mr-2"></i>
                            Logout
                        </a>
                    </div>
                </div>

            <?php elseif ($is_login && $role === 'admin'): ?>

                <a href="<?= site_url('admin'); ?>" class="arta-btn arta-btn-admin">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard Admin
                </a>

                <a href="<?= $url_logout; ?>" class="arta-btn arta-btn-outline">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>

            <?php else: ?>

                <a href="<?= $url_login; ?>" class="arta-btn arta-btn-outline">
                    <i class="fas fa-sign-in-alt"></i>
                    Login
                </a>

                <a href="<?= $url_daftar; ?>" class="arta-btn">
                    <i class="fas fa-user-plus"></i>
                    Daftar
                </a>

            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- HERO -->
<header class="arta-hero" id="beranda">
    <div class="container">
        <div class="arta-hero-content">
            <span class="arta-eyebrow">ARTA RENTAL MOBIL</span>

            <h1>Sewa Mobilnya,<br>Jadi <span>Lebih Mudah!</span></h1>

            <p>
                Perjalanan lebih nyaman dan fleksibel bersama ARTA Rental Mobil.
                Temukan kendaraan yang sesuai dengan kebutuhan perjalanan Anda,
                dengan pilihan armada dan layanan yang praktis.
            </p>

            <div class="d-flex flex-wrap align-items-center" style="gap: 12px;">
                <a href="#mobil" class="arta-btn">
                    Lihat Pilihan Mobil
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</header>

<!-- KEUNGGULAN -->
<section class="arta-features">
    <div class="container">
        <div class="row">
            <div class="col-6 col-lg-3 mb-3 mb-lg-0">
                <div class="arta-feature">
                    <i class="fas fa-shield-alt"></i>
                    <h6>Aman & Terpercaya</h6>
                    <p>Perjalanan lebih tenang</p>
                </div>
            </div>

            <div class="col-6 col-lg-3 mb-3 mb-lg-0">
                <div class="arta-feature">
                    <i class="fas fa-headset"></i>
                    <h6>Layanan Responsif</h6>
                    <p>Siap membantu kebutuhan Anda</p>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="arta-feature">
                    <i class="fas fa-car"></i>
                    <h6>Mobil Terawat</h6>
                    <p>Kendaraan dijaga kondisinya</p>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="arta-feature">
                    <i class="fas fa-tags"></i>
                    <h6>Harga Bersaing</h6>
                    <p>Pilihan harga sewa beragam</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- DAFTAR ARMADA DARI DATABASE -->
<section class="arta-section" id="mobil">
    <div class="container">

        <div class="arta-section-heading">
            <h2>Pilihan Armada Kami</h2>
            <div class="arta-heading-line"></div>
            <p>Pilih kendaraan sesuai kebutuhan perjalanan Anda</p>
        </div>

        <div class="row">

            <?php if (!empty($mobil)): ?>

                <?php foreach ($mobil as $index => $m): ?>

                    <?php
                    $tipe_gambar = strtolower(trim($m['tipe']));

                    $gambar = isset($gambar_mobil[$tipe_gambar])
                        ? $gambar_mobil[$tipe_gambar]
                        : 'https://placehold.co/600x350/f3f3f3/777?text=Mobil+ARTA';

                    $nama_mobil = $m['merk'] . ' ' . $m['tipe'];
                    ?>

                    <div class="col-12 col-sm-6 col-lg-3 mb-4">
                        <div class="arta-car-card">

                            <div class="arta-car-image-wrap">
                                <img
                                    src="<?= html_escape($gambar); ?>"
                                    class="arta-car-image"
                                    alt="<?= html_escape($nama_mobil); ?>"
                                    loading="lazy"
                                    onerror="this.onerror=null;this.src='https://placehold.co/600x350/f3f3f3/777?text=Mobil+ARTA';"
                                >
                            </div>

                            <div class="arta-car-body">

                                <h5><?= html_escape($nama_mobil); ?></h5>

                                <div>
                                    <span class="arta-tag">
                                        <?= html_escape($m['tipe']); ?>
                                    </span>

                                    <span class="arta-tag">
                                        <?= (int) $m['kapasitas_kursi']; ?> Kursi
                                    </span>
                                </div>

                                <div class="arta-car-info">
                                    <div>
                                        <i class="fas fa-cog"></i>
                                        <?= html_escape($m['transmisi']); ?>
                                    </div>

                                    <div>
                                        <i class="fas fa-gas-pump"></i>
                                        <?= html_escape($m['bahan_bakar']); ?>
                                    </div>

                                    <div>
                                        <i class="fas fa-calendar"></i>
                                        Tahun <?= (int) $m['tahun']; ?>
                                    </div>
                                </div>

                                <div class="arta-price" <?= $index === 0 ? 'id="harga"' : ''; ?>>
                                    <strong>
                                        Rp<?= number_format((float) $m['harga_harian'], 0, ',', '.'); ?>
                                        / Hari
                                    </strong>

                                    <small>
                                        Minggu Rp<?= number_format((float) $m['harga_mingguan'], 0, ',', '.'); ?>
                                        <br>
                                        Bulan Rp<?= number_format((float) $m['harga_bulanan'], 0, ',', '.'); ?>
                                    </small>
                                </div>

                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12 text-center">
                    <div class="alert alert-light border">
                        <i class="fas fa-car fa-2x mb-3 text-secondary"></i>
                        <h5>Belum Ada Mobil Tersedia</h5>
                        <p class="text-muted mb-0">
                            Saat ini belum ada mobil dengan status tersedia.
                        </p>
                    </div>
                </div>

            <?php endif; ?>

        </div>
    </div>
</section>

<!-- TENTANG KAMI -->
<section class="arta-section arta-about" id="tentang">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img
                    class="arta-about-image"
                    src="https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1000&q=85"
                    alt="Kendaraan ARTA Rental Mobil"
                    loading="lazy"
                >
            </div>

            <div class="col-lg-6">
                <div class="arta-about-content">
                    <span class="arta-eyebrow">TENTANG KAMI</span>
                    <h2>Perjalanan Nyaman Bersama ARTA</h2>

                    <p>
                        ARTA Rental Mobil menyediakan pilihan kendaraan untuk
                        mendukung kebutuhan perjalanan Anda. Kami berkomitmen
                        memberikan pengalaman penyewaan mobil yang nyaman,
                        praktis, dan mudah.
                    </p>

                    <ul class="arta-about-list">
                        <li><i class="fas fa-check-circle"></i> Pilihan armada untuk berbagai kebutuhan</li>
                        <li><i class="fas fa-check-circle"></i> Informasi harga sewa yang jelas</li>
                        <li><i class="fas fa-check-circle"></i> Pilihan sewa dengan atau tanpa supir</li>
                        <li><i class="fas fa-check-circle"></i> Proses pemesanan melalui website</li>
                    </ul>

                    <a href="#mobil" class="arta-btn">
                        Lihat Armada <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONI -->
<section class="arta-section" id="testimoni">
    <div class="container">
        <div class="arta-section-heading">
            <h2>Apa Kata Pelanggan Kami?</h2>
            <div class="arta-heading-line"></div>
            <p>Pengalaman pelanggan bersama ARTA Rental Mobil</p>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="arta-review">
                    <div class="arta-stars">★★★★★</div>
                    <p>"Pelayanannya cepat, mobilnya bersih dan nyaman. Sangat membantu perjalanan saya."</p>
                    <strong>Raka Pratama</strong>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="arta-review">
                    <div class="arta-stars">★★★★★</div>
                    <p>"Harga terjangkau dan proses pemesanan mudah. Pilihan mobilnya juga banyak."</p>
                    <strong>Sinta Dewi</strong>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="arta-review">
                    <div class="arta-stars">★★★★★</div>
                    <p>"Mobil bagus, pelayanan ramah dan perjalanan menjadi lebih menyenangkan."</p>
                    <strong>Andi Saputra</strong>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- AJAKAN PEMESANAN -->
<section class="arta-cta">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2>Siap Memulai Perjalanan Anda?</h2>
                <p>Pilih mobil favorit Anda dan lakukan pemesanan bersama ARTA Rental Mobil.</p>
            </div>

            <div class="col-lg-4 text-lg-right">
                <a href="<?= $url_pesan; ?>" class="arta-btn">
                    Pesan Sekarang <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="arta-footer" id="kontak">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-lg-3 footer-column">
                <a href="#beranda" class="arta-brand">
                    <span>ARTA</span> RENTAL MOBIL
                    <small>PERJALANAN LEBIH MUDAH</small>
                </a>

                <p class="mt-3">Solusi penyewaan mobil untuk menemani kebutuhan perjalanan Anda.</p>
            </div>

            <div class="col-6 col-lg-2 footer-column">
                <h5>Navigasi</h5>
                <div class="arta-footer-links">
                    <a href="#beranda">Beranda</a>
                    <a href="#tentang">Tentang Kami</a>
                    <a href="#mobil">Daftar Mobil</a>
                    <a href="#testimoni">Testimoni</a>
                </div>
            </div>

            <div class="col-6 col-lg-4 footer-column">
                <h5>Kontak Kami</h5>
                <p><i class="fas fa-phone mr-2"></i> 0812 3456 7890</p>
                <p><i class="fas fa-envelope mr-2"></i> info@artarentalmobil.id</p>
                <p><i class="fas fa-map-marker-alt mr-2"></i> Alamat ARTA Rental Mobil</p>
            </div>

            <div class="col-md-6 col-lg-3 footer-column">
                <h5>Ikuti Kami</h5>
                <div class="arta-social">
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>

        <div class="arta-copyright d-flex flex-wrap justify-content-between">
            <span>&copy; <?= date('Y'); ?> ARTA Rental Mobil. All rights reserved.</span>
            <span>Website Rental Mobil ARTA</span>
        </div>
    </div>
</footer>

<!-- JAVASCRIPT DROPDOWN AKUN -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('accountToggle');
    const menu = document.getElementById('accountMenu');

    if (toggle && menu) {
        toggle.addEventListener('click', function (event) {
            event.stopPropagation();

            const isOpen = menu.classList.toggle('show');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        document.addEventListener('click', function (event) {
            if (!menu.contains(event.target) && !toggle.contains(event.target)) {
                menu.classList.remove('show');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    }
});
</script>

</body>
</html>

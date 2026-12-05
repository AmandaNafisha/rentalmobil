
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$nama    = isset($pelanggan->nama) ? $pelanggan->nama : '';
$alamat  = isset($pelanggan->alamat) ? $pelanggan->alamat : '';
$telepon = isset($pelanggan->telepon) ? $pelanggan->telepon : '';
$nik     = isset($pelanggan->nik) ? $pelanggan->nik : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan | ARTA Rental Mobil</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            min-height: 100%;
            font-family: 'Poppins', sans-serif;
            color: #252525;
        }

        body {
            position: relative;
            min-height: 100vh;
            background-image:
                linear-gradient(rgba(18,18,18,.68), rgba(95,15,25,.60)),
                url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=2000&q=85');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }

        #accordionSidebar, .sidebar, .sidebar-dark,
        #sidebar, .sidebar-wrapper {
            display: none !important;
        }

        #wrapper, #content-wrapper, #content, .container-fluid {
            width: 100% !important;
            margin: 0 !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        .navbar-arta {
            position: relative;
            z-index: 2;
            background: rgba(20,20,20,.78);
            backdrop-filter: blur(15px);
            padding: 17px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,.12);
            box-shadow: 0 4px 18px rgba(0,0,0,.13);
        }

        .brand {
            color: white;
            font-size: 23px;
            font-weight: 800;
            text-decoration: none;
            letter-spacing: 1.5px;
        }

        .brand span { color: #df2935; }

        .nav-back {
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            padding: 10px 17px;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 8px;
            transition: .3s;
        }

        .nav-back:hover {
            background: #df2935;
            border-color: #df2935;
            color: white;
        }

        .page-container {
            position: relative;
            z-index: 1;
            max-width: 1120px;
            width: calc(100% - 40px);
            margin: 35px auto 60px;
            padding: 0 10px;
        }

        .page-heading {
            position: relative;
            overflow: hidden;
            background: linear-gradient(115deg, rgba(20,20,20,.91), rgba(40,40,40,.86) 60%, rgba(167,25,40,.88));
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 18px;
            padding: 38px;
            color: white;
            margin-bottom: 25px;
            box-shadow: 0 10px 28px rgba(0,0,0,.18);
            backdrop-filter: blur(12px);
        }

        .page-heading::after {
            content: "\f1b9";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            position: absolute;
            right: 55px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 110px;
            color: rgba(255,255,255,.09);
        }

        .heading-content { position: relative; z-index: 1; }

        .heading-label {
            display: inline-block;
            background: rgba(255,255,255,.13);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 10px;
            margin-bottom: 13px;
            letter-spacing: 1px;
        }

        .page-heading h2 {
            font-size: 26px;
            font-weight: 700;
            margin: 0 0 9px;
        }

        .page-heading p {
            font-size: 12px;
            color: rgba(255,255,255,.82);
            margin: 0;
            max-width: 570px;
            line-height: 1.8;
        }

        .alert-info {
            background: rgba(255,255,255,.88);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,.55);
            border-left: 4px solid #d32130;
            color: #555;
            border-radius: 9px;
            padding: 15px 18px;
            font-size: 11px;
            line-height: 1.8;
            margin-bottom: 22px;
            box-shadow: 0 5px 18px rgba(0,0,0,.08);
        }

        .form-card {
            background: rgba(255,255,255,.86);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,.65);
            border-radius: 15px;
            padding: 27px 30px;
            margin-bottom: 22px;
            box-shadow: 0 8px 25px rgba(0,0,0,.10);
            transition: .25s;
        }

        .form-card:hover {
            background: rgba(255,255,255,.93);
            box-shadow: 0 10px 30px rgba(0,0,0,.14);
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 14px;
            border-bottom: 1px solid rgba(0,0,0,.08);
            padding-bottom: 19px;
            margin-bottom: 23px;
        }

        .section-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 12px;
            background: rgba(211,33,48,.10);
            color: #d32130;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .section-heading h5 {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: #242424;
        }

        .section-heading small {
            display: block;
            color: #777;
            font-size: 11px;
            margin-top: 5px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 9px;
            color: #444;
            display: block;
        }

        .form-control, .form-select {
            width: 100%;
            height: 47px;
            padding: 11px 14px;
            border: 1px solid rgba(0,0,0,.12);
            border-radius: 9px;
            background: rgba(255,255,255,.85);
            color: #333;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            outline: none;
            transition: .2s;
        }

        textarea.form-control {
            height: 90px;
            resize: vertical;
        }

        .form-control:focus, .form-select:focus {
            background: white;
            border-color: #d32130;
            box-shadow: 0 0 0 3px rgba(211,33,48,.09);
        }

        .form-group { margin-bottom: 19px; }

        .choice-wrapper {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .choice-option {
            display: block;
            position: relative;
            cursor: pointer;
        }

        .choice-option input {
            position: absolute;
            opacity: 0;
        }

        .choice-box {
            min-height: 95px;
            padding: 19px;
            border: 1.5px solid rgba(0,0,0,.12);
            border-radius: 12px;
            background: rgba(255,255,255,.65);
            transition: .25s;
            position: relative;
        }

        .choice-box strong {
            display: block;
            font-size: 13px;
            color: #282828;
            margin-bottom: 7px;
        }

        .choice-box small {
            color: #777;
            font-size: 10px;
            line-height: 1.6;
        }

        .choice-box i {
            color: #d32130;
            margin-right: 8px;
        }

        .choice-option input:checked + .choice-box {
            border-color: #d32130;
            background: rgba(255,245,245,.96);
            box-shadow: 0 4px 13px rgba(211,33,48,.10);
        }

        .choice-option input:checked + .choice-box::after {
            content: "\f00c";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            position: absolute;
            top: 13px;
            right: 14px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #d32130;
            color: white;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .driver-field {
            display: none;
            margin-top: 20px;
        }

        .price-card {
            background: linear-gradient(135deg, rgba(25,25,25,.97), rgba(45,45,45,.96));
            color: white;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 14px;
            padding: 27px;
            margin-top: 8px;
            box-shadow: 0 8px 20px rgba(0,0,0,.15);
        }

        .price-card h5 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 23px;
            color: white;
        }

        .price-card h5 i {
            color: #ed3947;
            margin-right: 8px;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            font-size: 12px;
            color: #c7c7c7;
            margin-bottom: 16px;
        }

        .price-row strong {
            color: white;
            text-align: right;
        }

        .price-total {
            border-top: 1px solid #4b4b4b;
            margin-top: 22px;
            padding-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .price-total span {
            font-size: 13px;
            font-weight: 600;
        }

        .price-total strong {
            color: #ff5965;
            font-size: 24px;
            font-weight: 700;
        }

        .price-note {
            color: #aaa;
            font-size: 10px;
            margin-top: 17px;
            line-height: 1.8;
        }

        .btn-submit {
            width: 100%;
            border: none;
            border-radius: 10px;
            padding: 16px;
            margin-top: 22px;
            background: linear-gradient(100deg, #d32130, #a91422);
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 6px 15px rgba(211,33,48,.20);
            transition: .25s;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            background: linear-gradient(100deg, #b91f2a, #8f101c);
            box-shadow: 0 9px 20px rgba(211,33,48,.27);
        }

        .btn-submit i { margin-left: 8px; }

        @media(max-width: 650px) {
            .navbar-arta { padding: 15px 20px; }

            .page-container {
                margin-top: 22px;
                padding: 0;
                width: calc(100% - 24px);
            }

            .page-heading { padding: 28px 22px; }
            .page-heading h2 { font-size: 21px; }

            .page-heading::after {
                right: 15px;
                font-size: 65px;
            }

            .form-card { padding: 21px 18px; }
            .choice-wrapper { grid-template-columns: 1fr; }
            .price-card { padding: 21px 17px; }
            .price-total strong { font-size: 19px; }
            body { background-attachment: scroll; }
        }
    </style>
</head>

<body>

<nav class="navbar-arta">
    <a href="<?= site_url('home'); ?>" class="brand">
        ARTA<span>.</span>
    </a>

    <a href="<?= site_url('home'); ?>" class="nav-back">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</nav>

<div class="page-container">

    <div class="page-heading">
        <div class="heading-content">
            <span class="heading-label">
                <i class="fas fa-car"></i> ARTA RENTAL MOBIL
            </span>
            <h2>Form Pemesanan Mobil</h2>
            <p>
                Lengkapi informasi pemesanan dan pilih kendaraan sesuai kebutuhan perjalananmu.
                Nikmati kemudahan rental mobil bersama ARTA.
            </p>
        </div>
    </div>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert-info">
            <i class="fas fa-exclamation-circle"></i>
            <?= html_escape($this->session->flashdata('error')); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert-info">
            <i class="fas fa-check-circle"></i>
            <?= html_escape($this->session->flashdata('success')); ?>
        </div>
    <?php endif; ?>

    <div class="alert-info">
        <strong><i class="fas fa-info-circle"></i> Informasi Pemesanan</strong><br>
        Pilih mobil, tanggal sewa, dan layanan supir sesuai kebutuhan.
        Pemesanan luar kota dikenakan tambahan biaya sebesar 20% dari total harga sewa normal.
    </div>

    <form id="formPemesanan"
          action="<?= site_url('customer/proses_pemesanan'); ?>"
          method="post">

        <!-- DATA CUSTOMER -->
        <div class="form-card">
            <div class="section-heading">
                <div class="section-icon"><i class="fas fa-user"></i></div>
                <div>
                    <h5>Data Customer</h5>
                    <small>Informasi penyewa kendaraan</small>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_customer" class="form-control"
                       value="<?= html_escape($nama); ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">NIK</label>
                <input type="text" name="nik" class="form-control"
                       maxlength="16" inputmode="numeric"
                       value="<?= html_escape($nik); ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Nomor Telepon</label>
                <input type="text" name="telepon" class="form-control"
                       value="<?= html_escape($telepon); ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" required><?= html_escape($alamat); ?></textarea>
            </div>
        </div>

        <!-- INFORMASI KENDARAAN -->
        <div class="form-card">
            <div class="section-heading">
                <div class="section-icon"><i class="fas fa-car"></i></div>
                <div>
                    <h5>Informasi Kendaraan</h5>
                    <small>Pilih kendaraan yang ingin disewa</small>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Pilih Mobil</label>
                <select name="id_mobil" id="id_mobil" class="form-select" required>
                    <option value="">-- Pilih Mobil --</option>

                    <?php foreach ($mobil as $m): ?>
                        <option value="<?= $m->id_mobil; ?>"
                                data-harga="<?= (float) $m->harga_harian; ?>"
                                data-nama="<?= html_escape($m->merk . ' ' . $m->tipe); ?>">
                            <?= html_escape($m->merk . ' ' . $m->tipe); ?>
                            - Rp<?= number_format($m->harga_harian, 0, ',', '.'); ?>/hari
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Tanggal Mulai Sewa</label>
                <input type="date" name="tanggal_sewa" id="tanggal_sewa"
                       class="form-control" min="<?= date('Y-m-d'); ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" id="tanggal_kembali"
                       class="form-control" min="<?= date('Y-m-d'); ?>" required>
            </div>
        </div>

        <!-- LAYANAN SUPIR -->
        <div class="form-card">
            <div class="section-heading">
                <div class="section-icon"><i class="fas fa-user-tie"></i></div>
                <div>
                    <h5>Layanan Supir</h5>
                    <small>Pilih menggunakan layanan supir atau lepas kunci</small>
                </div>
            </div>

            <div class="choice-wrapper">
                <label class="choice-option">
                    <input type="radio" name="pakai_supir" value="Ya"
                           id="pakai_supir" required>
                    <div class="choice-box">
                        <strong><i class="fas fa-user-tie"></i> Pakai Supir</strong>
                        <small>Kendaraan digunakan dengan layanan supir</small>
                    </div>
                </label>

                <label class="choice-option">
                    <input type="radio" name="pakai_supir" value="Tidak"
                           id="tanpa_supir" required>
                    <div class="choice-box">
                        <strong><i class="fas fa-key"></i> Tanpa Supir</strong>
                        <small>Kendaraan digunakan sendiri (lepas kunci)</small>
                    </div>
                </label>
            </div>

            <div class="form-group driver-field" id="driverField">
                <label class="form-label">Pilih Supir</label>
                <select name="id_supir" id="id_supir" class="form-select">
                    <option value="">-- Pilih Supir --</option>
                    <?php foreach ($supir as $s): ?>
                        <option value="<?= $s->id_supir; ?>">
                            <?= html_escape($s->nama); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- INFORMASI TUJUAN -->
        <div class="form-card">
            <div class="section-heading">
                <div class="section-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div>
                    <h5>Informasi Tujuan</h5>
                    <small>Tentukan wilayah penggunaan kendaraan</small>
                </div>
            </div>

            <div class="choice-wrapper">
                <label class="choice-option">
                    <input type="radio" name="luar_kota" value="Tidak"
                           id="dalam_kota" required>
                    <div class="choice-box">
                        <strong><i class="fas fa-city"></i> Dalam Kota</strong>
                        <small>Tidak ada tambahan biaya luar kota</small>
                    </div>
                </label>

                <label class="choice-option">
                    <input type="radio" name="luar_kota" value="Ya"
                           id="luar_kota" required>
                    <div class="choice-box">
                        <strong><i class="fas fa-road"></i> Luar Kota</strong>
                        <small>Tambahan biaya 20% dari harga sewa normal</small>
                    </div>
                </label>
            </div>
        </div>

        <!-- RINGKASAN PEMESANAN -->
        <div class="form-card">
            <div class="section-heading">
                <div class="section-icon"><i class="fas fa-receipt"></i></div>
                <div>
                    <h5>Ringkasan Pemesanan</h5>
                    <small>Perkiraan biaya sewa kendaraan</small>
                </div>
            </div>

            <div class="price-card">
                <h5><i class="fas fa-file-invoice-dollar"></i> Detail Biaya</h5>

                <div class="price-row">
                    <span>Mobil</span>
                    <strong id="namaMobil">Belum dipilih</strong>
                </div>

                <div class="price-row">
                    <span>Harga per hari</span>
                    <strong id="hargaHarian">Rp0</strong>
                </div>

                <div class="price-row">
                    <span>Lama sewa</span>
                    <strong id="lamaSewa">0 hari</strong>
                </div>

                <div class="price-row">
                    <span>Harga sewa normal</span>
                    <strong id="hargaNormal">Rp0</strong>
                </div>

                <div class="price-row">
                    <span>Tambahan luar kota (20%)</span>
                    <strong id="biayaLuarKota">Rp0</strong>
                </div>

                <div class="price-total">
                    <span>Total Perkiraan</span>
                    <strong id="totalHarga">Rp0</strong>
                </div>

                <p class="price-note">
                    * Harga akhir akan diperiksa kembali oleh admin.
                    Tambahan luar kota sebesar 20% dihitung dari total harga sewa normal.
                </p>
            </div>

            <button type="submit" class="btn-submit">
                Lanjutkan ke Pembayaran
                <i class="fas fa-arrow-right"></i>
            </button>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formPemesanan');
    const mobilSelect = document.getElementById('id_mobil');
    const tanggalMulai = document.getElementById('tanggal_sewa');
    const tanggalKembali = document.getElementById('tanggal_kembali');

    const driverField = document.getElementById('driverField');
    const driverSelect = document.getElementById('id_supir');

    const radioPakaiSupir = document.getElementById('pakai_supir');
    const radioTanpaSupir = document.getElementById('tanpa_supir');

    const radioDalamKota = document.getElementById('dalam_kota');
    const radioLuarKota = document.getElementById('luar_kota');

    function formatRupiah(angka) {
        return 'Rp' + new Intl.NumberFormat('id-ID').format(angka);
    }

    function hitungHarga() {

        const option = mobilSelect.options[mobilSelect.selectedIndex];
        const harga = Number(option?.dataset.harga || 0);
        const nama = option?.dataset.nama || 'Belum dipilih';

        let lamaSewa = 0;

        if (tanggalMulai.value && tanggalKembali.value) {
            const mulai = new Date(tanggalMulai.value + 'T00:00:00');
            const kembali = new Date(tanggalKembali.value + 'T00:00:00');

            lamaSewa = Math.max(
                0,
                Math.ceil((kembali - mulai) / (1000 * 60 * 60 * 24))
            );
        }

        const hargaNormal = harga * lamaSewa;
        const biayaTambahan = radioLuarKota.checked
            ? hargaNormal * 0.20
            : 0;

        const total = hargaNormal + biayaTambahan;

        document.getElementById('namaMobil').textContent = nama;
        document.getElementById('hargaHarian').textContent = formatRupiah(harga);
        document.getElementById('lamaSewa').textContent = lamaSewa + ' hari';
        document.getElementById('hargaNormal').textContent = formatRupiah(hargaNormal);
        document.getElementById('biayaLuarKota').textContent = formatRupiah(biayaTambahan);
        document.getElementById('totalHarga').textContent = formatRupiah(total);
    }

    function aturSupir() {

        if (radioPakaiSupir.checked) {
            driverField.style.display = 'block';
            driverSelect.required = true;
        } else {
            driverField.style.display = 'none';
            driverSelect.required = false;
            driverSelect.value = '';
        }
    }

    mobilSelect.addEventListener('change', hitungHarga);

    tanggalMulai.addEventListener('change', function () {
        tanggalKembali.min = tanggalMulai.value;

        if (
            tanggalKembali.value &&
            tanggalKembali.value <= tanggalMulai.value
        ) {
            tanggalKembali.value = '';
        }

        hitungHarga();
    });

    tanggalKembali.addEventListener('change', hitungHarga);

    radioPakaiSupir.addEventListener('change', aturSupir);
    radioTanpaSupir.addEventListener('change', aturSupir);

    radioDalamKota.addEventListener('change', hitungHarga);
    radioLuarKota.addEventListener('change', hitungHarga);

    form.addEventListener('submit', function (event) {

        if (!mobilSelect.value) {
            event.preventDefault();
            alert('Silakan pilih mobil terlebih dahulu.');
            return;
        }

        if (
            !tanggalMulai.value ||
            !tanggalKembali.value ||
            tanggalKembali.value <= tanggalMulai.value
        ) {
            event.preventDefault();
            alert('Tanggal kembali harus setelah tanggal mulai sewa.');
            return;
        }

        if (
            !radioPakaiSupir.checked &&
            !radioTanpaSupir.checked
        ) {
            event.preventDefault();
            alert('Silakan pilih layanan supir terlebih dahulu.');
            return;
        }

        if (radioPakaiSupir.checked && !driverSelect.value) {
            event.preventDefault();
            alert('Silakan pilih supir terlebih dahulu.');
            return;
        }

        if (
            !radioDalamKota.checked &&
            !radioLuarKota.checked
        ) {
            event.preventDefault();
            alert('Silakan pilih tujuan penggunaan mobil.');
            return;
        }
    });

    hitungHarga();
    aturSupir();
});
</script>

</body>
</html>

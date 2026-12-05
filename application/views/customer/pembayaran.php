
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$pemesanan = $pemesanan ?? null;
$pembayaran = $pembayaran ?? null;

if (!$pemesanan) {
    echo '<div class="alert alert-danger">Data pemesanan tidak ditemukan.</div>';
    return;
}

$status_pemesanan = strtolower($pemesanan->status ?? '');
$status_pembayaran = strtolower($pembayaran->status_pembayaran ?? 'belum bayar');
?>

<style>
    .arta-title {
        color: #343a40;
        font-weight: 700;
    }

    .arta-card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,.07);
    }

    .arta-card-header {
        background: linear-gradient(135deg, #e3263a, #a30d25);
        color: white;
        padding: 18px 22px;
        font-weight: 700;
    }

    .arta-total {
        background: #fff3f4;
        border: 1px dashed #d51b32;
        border-radius: 10px;
        padding: 20px;
    }

    .arta-total h3 {
        color: #a30d25;
        font-weight: 800;
    }

    .btn-arta {
        background: linear-gradient(135deg, #e3263a, #a30d25);
        border: none;
        color: white;
        border-radius: 7px;
        padding: 10px 22px;
    }

    .btn-arta:hover {
        color: white;
        opacity: .9;
    }

    .table-detail td {
        padding: 10px;
        vertical-align: top;
    }
</style>

<div class="container-fluid">

    <div class="mb-4">
        <h1 class="h3 arta-title">Pembayaran</h1>
        <p class="text-muted">Selesaikan pembayaran pemesanan mobil Anda.</p>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success">
            <?= $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger">
            <?= $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>

    <div class="row">

        <div class="col-lg-7 mb-4">
            <div class="card arta-card">
                <div class="arta-card-header">
                    <i class="fas fa-file-invoice-dollar mr-2"></i>
                    Detail Pemesanan
                </div>

                <div class="card-body">
                    <table class="table-detail w-100">
                        <tr>
                            <td width="38%">ID Pemesanan</td>
                            <td>: <strong><?= html_escape($pemesanan->id_pemesanan); ?></strong></td>
                        </tr>
                        <tr>
                            <td>Nama Customer</td>
                            <td>: <?= html_escape($pemesanan->nama_customer); ?></td>
                        </tr>
                        <tr>
                            <td>Mobil</td>
                            <td>: <?= html_escape(($pemesanan->merk ?? '') . ' ' . ($pemesanan->tipe ?? '')); ?></td>
                        </tr>
                        <tr>
                            <td>Tanggal Sewa</td>
                            <td>: <?= html_escape($pemesanan->tanggal_sewa); ?></td>
                        </tr>
                        <tr>
                            <td>Tanggal Kembali</td>
                            <td>: <?= html_escape($pemesanan->tanggal_kembali); ?></td>
                        </tr>
                        <tr>
                            <td>Metode Pembayaran</td>
                            <td>: <?= html_escape($pemesanan->metode_pembayaran ?? '-'); ?></td>
                        </tr>
                        <tr>
                            <td>Status Pemesanan</td>
                            <td>:
                                <?php if ($status_pemesanan === 'disetujui'): ?>
                                    <span class="badge badge-success">Disetujui</span>
                                <?php elseif ($status_pemesanan === 'ditolak'): ?>
                                    <span class="badge badge-danger">Ditolak</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Menunggu Persetujuan</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>

                    <hr>

                    <div class="arta-total text-center">
                        <p class="mb-1 text-muted">Total Pembayaran</p>
                        <h3 class="mb-0">
                            Rp <?= number_format((float) $pemesanan->total_harga, 0, ',', '.'); ?>
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5 mb-4">
            <div class="card arta-card">
                <div class="arta-card-header">
                    <i class="fas fa-upload mr-2"></i>
                    Bukti Pembayaran
                </div>

                <div class="card-body">

                    <?php if ($status_pemesanan === 'ditolak'): ?>

                        <div class="alert alert-danger">
                            Pemesanan ditolak oleh admin. Pembayaran tidak dapat dilakukan.
                        </div>

                    <?php elseif ($status_pemesanan !== 'disetujui'): ?>

                        <div class="text-center py-4">
                            <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                            <h5>Menunggu Persetujuan Admin</h5>
                            <p class="text-muted">
                                Silakan menunggu sampai pemesanan disetujui.
                                Form pembayaran akan tersedia setelah persetujuan.
                            </p>
                        </div>

                    <?php elseif ($status_pembayaran === 'verified'): ?>

                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h5 class="text-success">Pembayaran Terverifikasi</h5>
                            <p class="text-muted">
                                Bukti pembayaran Anda sudah diperiksa dan disetujui admin.
                            </p>
                        </div>

                    <?php else: ?>

                        <?php if (!empty($pembayaran->bukti_pembayaran)): ?>
                            <div class="alert alert-info">
                                Bukti pembayaran sudah diunggah.
                                Status:
                                <strong><?= html_escape($pembayaran->status_pembayaran); ?></strong>
                            </div>
                        <?php endif; ?>

                        <p class="text-muted">
                            Silakan lakukan pembayaran sesuai total tagihan,
                            kemudian unggah bukti pembayaran.
                        </p>

                        <form method="post"
                              action="<?= site_url('customer/upload_bukti_pembayaran/' . $pemesanan->id_pemesanan); ?>"
                              enctype="multipart/form-data">

                            <div class="form-group">
                                <label>Upload Bukti Pembayaran</label>
                                <input type="file"
                                       name="bukti_pembayaran"
                                       class="form-control-file"
                                       accept=".jpg,.jpeg,.png,.pdf"
                                       required>
                                <small class="text-muted">
                                    Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.
                                </small>
                            </div>

                            <button type="submit" class="btn btn-arta btn-block">
                                <i class="fas fa-paper-plane mr-1"></i>
                                Kirim Bukti Pembayaran
                            </button>
                        </form>

                    <?php endif; ?>

                </div>
            </div>
        </div>

    </div>
</div>


<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<style>
    .arta-title {
        color: #343a40;
        font-weight: 700;
    }

    .arta-card {
        border: none;
        border-radius: 10px;
        overflow: hidden;
    }

    .arta-card-header {
        background: #ffffff;
        border-bottom: 1px solid #eeeeee;
    }

    .arta-card-header h6 {
        color: #bd142b;
        font-weight: 700;
    }

    .table-arta thead {
        background: linear-gradient(90deg, #e3263a, #a30d25);
        color: #ffffff;
    }

    .table-arta thead th {
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
        border-color: #bd142b;
    }

    .table-arta tbody td {
        vertical-align: middle;
        font-size: 13px;
    }

    .table-arta tbody tr:hover {
        background-color: #fff3f4;
    }

    .btn-arta {
        background: linear-gradient(135deg, #e3263a, #a30d25);
        border: none;
        color: #ffffff;
    }

    .btn-arta:hover {
        background: #80091d;
        color: #ffffff;
    }

    .btn-bukti {
        background: #495057;
        color: #ffffff;
    }

    .btn-bukti:hover {
        background: #343a40;
        color: #ffffff;
    }
</style>

<div class="container-fluid">

    <!-- JUDUL HALAMAN -->
    <h1 class="h3 mb-4 arta-title">
        Data Pembayaran
    </h1>

    <!-- NOTIFIKASI -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= html_escape($this->session->flashdata('success')); ?>

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= html_escape($this->session->flashdata('error')); ?>

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <!-- CARD PEMBAYARAN -->
    <div class="card shadow mb-4 arta-card">

        <div class="card-header py-3 arta-card-header">
            <h6 class="m-0">
                <i class="fas fa-money-bill-wave mr-2"></i>
                Daftar Pembayaran Customer
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover table-arta"
                       width="100%">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Pemesanan</th>
                            <th>Nama Customer</th>
                            <th>Mobil</th>
                            <th>Total Harga</th>
                            <th>Tanggal Bayar</th>
                            <th>Bukti Pembayaran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($pembayaran)): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($pembayaran as $p): ?>

                            <?php
                                $status = strtolower(
                                    trim($p->status_pembayaran ?? 'pending')
                                );

                                $nama_customer = !empty($p->nama_customer)
                                    ? $p->nama_customer
                                    : ($p->nama_pelanggan ?? '-');

                                $mobil = trim(
                                    ($p->merk ?? '') . ' ' . ($p->tipe ?? '')
                                );

                                $ada_bukti = !empty($p->bukti_pembayaran);
                            ?>

                            <tr>

                                <td class="text-center">
                                    <?= $no++; ?>
                                </td>

                                <td class="text-center">
                                    <?= html_escape($p->id_pemesanan ?? '-'); ?>
                                </td>

                                <td>
                                    <?= html_escape($nama_customer); ?>
                                </td>

                                <td>
                                    <?= html_escape($mobil !== '' ? $mobil : '-'); ?>
                                </td>

                                <td>
                                    Rp <?= number_format(
                                        (float) ($p->total_harga ?? 0),
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                </td>

                                <td class="text-center">
                                    <?php if (!empty($p->tanggal_bayar)): ?>
                                        <?= date(
                                            'd-m-Y H:i',
                                            strtotime($p->tanggal_bayar)
                                        ); ?>
                                    <?php else: ?>
                                        <span class="text-muted">
                                            Belum membayar
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- BUKTI PEMBAYARAN -->
                                <td class="text-center">

                                    <?php if ($ada_bukti): ?>

                                        <a href="<?= base_url(
                                            'uploads/bukti_pembayaran/' .
                                            rawurlencode($p->bukti_pembayaran)
                                        ); ?>"
                                           target="_blank"
                                           rel="noopener"
                                           class="btn btn-bukti btn-sm">

                                            <i class="fas fa-file-image"></i>
                                            Lihat Bukti

                                        </a>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            Belum ada bukti
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <!-- STATUS PEMBAYARAN -->
                                <td class="text-center">

                                    <?php if ($status === 'verified'): ?>

                                        <span class="badge badge-success">
                                            Verified
                                        </span>

                                    <?php else: ?>

                                        <span class="badge badge-warning">
                                            Pending
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <!-- AKSI VERIFIKASI -->
                                <td class="text-center">

                                    <?php if ($status === 'verified'): ?>

                                        <span class="text-success">
                                            <i class="fas fa-check-circle"></i>
                                            Selesai
                                        </span>

                                    <?php elseif ($ada_bukti): ?>

                                        <form
                                            action="<?= site_url(
                                                'admin/verifikasi_pembayaran/' .
                                                $p->id_pembayaran
                                            ); ?>"
                                            method="post"
                                            onsubmit="return confirm('Yakin ingin memverifikasi pembayaran ini?');"
                                        >

                                            <?php if ($this->config->item('csrf_protection')): ?>
                                                <input type="hidden"
                                                       name="<?= $this->security->get_csrf_token_name(); ?>"
                                                       value="<?= $this->security->get_csrf_hash(); ?>">
                                            <?php endif; ?>

                                            <button type="submit"
                                                    class="btn btn-arta btn-sm">

                                                <i class="fas fa-check"></i>
                                                Verifikasi

                                            </button>

                                        </form>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            Menunggu bukti
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9"
                                class="text-center text-muted py-4">

                                <i class="fas fa-money-bill-wave fa-2x mb-2"></i>

                                <br>

                                Belum ada data pembayaran.

                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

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
        background: linear-gradient(
            90deg,
            #e3263a,
            #a30d25
        );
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
    }

    .table-arta tbody tr:hover {
        background-color: #fff3f4;
    }

    .btn-arta {
        background: linear-gradient(
            135deg,
            #e3263a,
            #a30d25
        );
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

    <h1 class="h3 mb-4 arta-title">
        Data Pembayaran
    </h1>

    <div class="card shadow mb-4 arta-card">

        <div class="card-header py-3 arta-card-header">
            <h6 class="m-0">
                Daftar Pembayaran Customer
            </h6>
        </div>

        <div class="card-body">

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
                            <th>Metode Pembayaran</th>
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
                                    trim(isset($p->status_pembayaran) ? $p->status_pembayaran : '')
                                );
                                $metode = (isset($p->metode_pembayaran) && trim($p->metode_pembayaran) !== '')
                                    ? $p->metode_pembayaran
                                    : '-';
                                $tanggal_bayar = (isset($p->tanggal_bayar) && trim($p->tanggal_bayar) !== '')
                                    ? $p->tanggal_bayar
                                    : '-';
                                $mobil = trim(
                                    (isset($p->merk) ? $p->merk : '') . ' ' . (isset($p->tipe) ? $p->tipe : '')
                                );
                            ?>

                            <tr>

                                <td align="center">
                                    <?= $no++; ?>
                                </td>

                                <td align="center">
                                    <?= html_escape(isset($p->id_pemesanan) ? $p->id_pemesanan : '-'); ?>
                                </td>

                                <td>
                                    <?= html_escape(isset($p->nama_customer) ? $p->nama_customer : '-'); ?>
                                </td>

                                <td>
                                    <?= html_escape($mobil !== '' ? $mobil : '-'); ?>
                                </td>

                                <td>
                                    Rp <?= number_format(
                                        isset($p->total_harga) ? (float) $p->total_harga : 0,
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                </td>

                                <td align="center">
                                    <?= html_escape($metode); ?>
                                </td>

                                <td align="center">
                                    <?= html_escape($tanggal_bayar); ?>
                                </td>

                                <td align="center">

                                    <?php if (!empty($p->bukti_pembayaran)): ?>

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

                                <td align="center">

                                    <?php if ($status == 'verified'): ?>

                                        <span class="badge badge-success">
                                            Verified
                                        </span>

                                    <?php else: ?>

                                        <span class="badge badge-warning">
                                            Pending
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td align="center">

                                    <?php if ($status != 'verified'): ?>

                                        <a href="<?= site_url(
                                            'admin/verifikasi_pembayaran/' .
                                            (isset($p->id_pembayaran) ? $p->id_pembayaran : '')
                                        ); ?>"
                                           class="btn btn-arta btn-sm"
                                           onclick="return confirm('Yakin ingin memverifikasi pembayaran ini?')">

                                            <i class="fas fa-check"></i>
                                            Verifikasi

                                        </a>

                                    <?php else: ?>

                                        <span class="text-success">
                                            <i class="fas fa-check-circle"></i>
                                            Selesai
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="10" class="text-center text-muted">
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

<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<style>
    .arta-title {
        color: #d32130;
        font-weight: 700;
    }

    .arta-card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
    }

    .arta-card .card-header {
        background: linear-gradient(135deg, #d32130, #a91420);
        color: #fff;
        font-weight: 600;
    }

    .table-arta thead {
        background: #f8f9fc;
        color: #333;
    }

    .table-arta th,
    .table-arta td {
        vertical-align: middle;
        font-size: 13px;
    }

    .status-badge {
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
        white-space: nowrap;
    }

    .status-diproses {
        background: #fff3cd;
        color: #856404;
    }

    .status-disetujui {
        background: #d4edda;
        color: #155724;
    }

    .status-ditolak {
        background: #f8d7da;
        color: #721c24;
    }

    .btn-arta {
        background: #d32130;
        color: #fff;
        border: none;
    }

    .btn-arta:hover {
        background: #a91420;
        color: #fff;
    }

    .status-form {
        min-width: 130px;
    }
</style>

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="arta-title mb-1">Data Pemesanan</h4>
        <p class="text-muted mb-0">
            Kelola dan konfirmasi pemesanan mobil customer.
        </p>
    </div>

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

    <!-- TABEL PEMESANAN -->
    <div class="card arta-card shadow mb-4">

        <div class="card-header py-3">
            <i class="fas fa-clipboard-list mr-2"></i>
            Daftar Pemesanan Customer
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover table-arta"
                       width="100%" cellspacing="0">

                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>ID Pemesanan</th>
                            <th>Nama Customer</th>
                            <th>NIK</th>
                            <th>Telepon</th>
                            <th>Mobil</th>
                            <th>Plat Nomor</th>
                            <th>Tanggal Sewa</th>
                            <th>Tanggal Kembali</th>
                            <th>Total Harga</th>
                            <th>Luar Kota</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($pemesanan)): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($pemesanan as $p): ?>

                            <?php
                            $status = strtolower(trim($p->status ?? 'diproses'));

                            $nama = !empty($p->nama_customer)
                                ? $p->nama_customer
                                : ($p->nama_pelanggan ?? '-');

                            $badge = 'status-diproses';

                            if ($status === 'disetujui') {
                                $badge = 'status-disetujui';
                            } elseif ($status === 'ditolak') {
                                $badge = 'status-ditolak';
                            }
                            ?>

                            <tr>

                                <td class="text-center">
                                    <?= $no++; ?>
                                </td>

                                <td class="text-center">
                                    #<?= (int) $p->id_pemesanan; ?>
                                </td>

                                <td>
                                    <?= html_escape($nama); ?>
                                </td>

                                <td>
                                    <?= html_escape($p->nik ?? '-'); ?>
                                </td>

                                <td>
                                    <?= html_escape($p->telepon ?? '-'); ?>
                                </td>

                                <td>
                                    <?= html_escape(
                                        trim(($p->merk ?? '-') . ' ' . ($p->tipe ?? ''))
                                    ); ?>
                                </td>

                                <td>
                                    <?= html_escape($p->plat_nomor ?? '-'); ?>
                                </td>

                                <td class="text-center">
                                    <?= !empty($p->tanggal_sewa)
                                        ? date('d-m-Y', strtotime($p->tanggal_sewa))
                                        : '-'; ?>
                                </td>

                                <td class="text-center">
                                    <?= !empty($p->tanggal_kembali)
                                        ? date('d-m-Y', strtotime($p->tanggal_kembali))
                                        : '-'; ?>
                                </td>

                                <td class="text-right">
                                    Rp <?= number_format(
                                        (float) $p->total_harga,
                                        0,
                                        ',',
                                        '.'
                                    ); ?>
                                </td>

                                <td class="text-center">
                                    <?= html_escape($p->luar_kota ?? '-'); ?>
                                </td>

                                <td class="text-center">
                                    <span class="status-badge <?= $badge; ?>">
                                        <?= html_escape($p->status ?? 'Diproses'); ?>
                                    </span>
                                </td>

                                <td style="min-width: 160px;">

                                    <form
                                        action="<?= site_url(
                                            'admin/update_status/' .
                                            (int) $p->id_pemesanan
                                        ); ?>"
                                        method="post">

                                        <?php if ($this->config->item('csrf_protection')): ?>
                                            <input
                                                type="hidden"
                                                name="<?= $this->security->get_csrf_token_name(); ?>"
                                                value="<?= $this->security->get_csrf_hash(); ?>">
                                        <?php endif; ?>

                                        <select
                                            name="status"
                                            class="form-control form-control-sm mb-2 status-form"
                                            required>

                                            <option value="Diproses"
                                                <?= $status === 'diproses' ? 'selected' : ''; ?>>
                                                Diproses
                                            </option>

                                            <option value="Disetujui"
                                                <?= $status === 'disetujui' ? 'selected' : ''; ?>>
                                                Disetujui
                                            </option>

                                            <option value="Ditolak"
                                                <?= $status === 'ditolak' ? 'selected' : ''; ?>>
                                                Ditolak
                                            </option>

                                        </select>

                                        <button type="submit"
                                                class="btn btn-arta btn-sm btn-block">
                                            <i class="fas fa-save mr-1"></i>
                                            Simpan Status
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="13"
                                class="text-center text-muted py-4">

                                <i class="fas fa-inbox fa-2x mb-2"></i>

                                <p class="mb-0">
                                    Belum ada data pemesanan customer.
                                </p>

                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>
        </div>
    </div>
</div>

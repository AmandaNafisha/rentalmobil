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
        background: linear-gradient(135deg, #e3263a, #a30d25);
        border: none;
        color: #ffffff;
    }

    .btn-arta:hover {
        background: #80091d;
        color: #ffffff;
    }

    .status-form {
        min-width: 125px;
    }
</style>

<div class="container-fluid">

    <h1 class="h3 mb-4 arta-title">Data Pemesanan</h1>

    <div class="card shadow mb-4 arta-card">

        <div class="card-header py-3 arta-card-header">
            <h6 class="m-0">Daftar Pemesanan Mobil</h6>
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
                            <th>ID</th>
                            <th>Nama Customer</th>
                            <th>Mobil</th>
                            <th>Tanggal Sewa</th>
                            <th>Tanggal Kembali</th>
                            <th>Total Harga</th>
                            <th>Status Pemesanan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($pemesanan)): ?>

                        <?php foreach ($pemesanan as $p): ?>

                            <?php
                                $status = strtolower(trim(isset($p->status) ? $p->status : ''));
                                $nama_mobil = trim(
                                    (isset($p->merk) ? $p->merk : '') . ' ' . (isset($p->tipe) ? $p->tipe : '')
                                );
                            ?>

                            <tr>
                                <td align="center">
                                    <?= isset($p->id_pemesanan) ? (int) $p->id_pemesanan : '-'; ?>
                                </td>

                                <td>
                                    <?= html_escape(isset($p->nama_customer) && $p->nama_customer !== '' ? $p->nama_customer : '-'); ?>
                                </td>

                                <td>
                                    <?= html_escape($nama_mobil !== '' ? $nama_mobil : (isset($p->id_mobil) ? 'ID #' . $p->id_mobil : '-')); ?>
                                </td>

                                <td align="center">
                                    <?= html_escape(isset($p->tanggal_sewa) ? $p->tanggal_sewa : '-'); ?>
                                </td>

                                <td align="center">
                                    <?= html_escape(isset($p->tanggal_kembali) ? $p->tanggal_kembali : '-'); ?>
                                </td>

                                <td>
                                    Rp <?= number_format(isset($p->total_harga) ? (float) $p->total_harga : 0, 0, ',', '.'); ?>
                                </td>

                                <td align="center">
                                    <?php if ($status == 'disetujui'): ?>
                                        <span class="badge badge-success">
                                            Disetujui
                                        </span>

                                    <?php elseif ($status == 'ditolak'): ?>
                                        <span class="badge badge-danger">
                                            Ditolak
                                        </span>

                                    <?php else: ?>
                                        <span class="badge badge-warning">
                                            Diproses
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td align="center">

                                    <form
                                        action="<?= site_url('admin/update_status/' . (isset($p->id_pemesanan) ? $p->id_pemesanan : '')); ?>"
                                        method="POST"
                                        class="status-form"
                                    >

                                        <select name="status"
                                                class="form-control form-control-sm mb-2"
                                                required>

                                            <option value="diproses"
                                                <?= $status == 'diproses' ? 'selected' : ''; ?>>
                                                Diproses
                                            </option>

                                            <option value="disetujui"
                                                <?= $status == 'disetujui' ? 'selected' : ''; ?>>
                                                Disetujui
                                            </option>

                                            <option value="ditolak"
                                                <?= $status == 'ditolak' ? 'selected' : ''; ?>>
                                                Ditolak
                                            </option>

                                        </select>

                                        <button type="submit"
                                                class="btn btn-arta btn-sm">
                                            <i class="fas fa-save"></i>
                                            Simpan
                                        </button>

                                    </form>

                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Belum ada data pemesanan.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>
        </div>
    </div>
</div>

<style>
    /* Judul halaman */
    .arta-title {
        color: #343a40;
        font-weight: 700;
    }

    /* Card */
    .arta-card {
        border: none;
        border-radius: 10px;
        overflow: hidden;
    }

    .arta-card .card-body {
        padding: 25px;
    }

    /* Header card */
    .arta-card-header {
        background: #ffffff;
        border-bottom: 1px solid #eeeeee;
    }

    .arta-card-header h6 {
        color: #bd142b;
        font-weight: 700;
    }

    /* Tombol utama */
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
        background: linear-gradient(
            135deg,
            #bd142b,
            #80091d
        );
        color: #ffffff;
    }

    /* Header tabel */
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

    /* Tombol edit */
    .btn-edit-arta {
        background-color: #f0ad4e;
        border-color: #f0ad4e;
        color: #ffffff;
    }

    .btn-edit-arta:hover {
        background-color: #d99432;
        color: #ffffff;
    }

    /* Tombol hapus */
    .btn-hapus-arta {
        background-color: #a30d25;
        border-color: #a30d25;
        color: #ffffff;
    }

    .btn-hapus-arta:hover {
        background-color: #80091d;
        color: #ffffff;
    }
</style>

<div class="container-fluid">

    <h1 class="h3 mb-4 arta-title">Data Supir</h1>

    <div class="card shadow mb-4 arta-card">

        <div class="card-header py-3 d-flex justify-content-between align-items-center arta-card-header">

            <h6 class="m-0">
                Daftar Supir
            </h6>

            <a href="<?= base_url('supir/tambah'); ?>"
               class="btn btn-arta btn-sm">
                <i class="fas fa-plus"></i> Tambah Supir
            </a>

        </div>

        <div class="card-body">

            <?php if ($this->session->flashdata('success')) : ?>
                <div class="alert alert-success">
                    <?= $this->session->flashdata('success'); ?>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')) : ?>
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
                            <th>Nama Supir</th>
                            <th>Telepon</th>
                            <th>Alamat</th>
                            <th>Status Supir</th>
                            <th width="130">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($supir)) : ?>

                            <?php $no = 1; foreach ($supir as $s) : ?>

                                <?php
                                    $status = trim((string) $s->status);
                                    $status_normal = strtolower($status);
                                ?>

                                <tr>
                                    <td align="center">
                                        <?= $no++; ?>
                                    </td>

                                    <td>
                                        <?= html_escape($s->nama); ?>
                                    </td>

                                    <td>
                                        <?= html_escape($s->telepon); ?>
                                    </td>

                                    <td>
                                        <?= html_escape($s->alamat); ?>
                                    </td>

                                    <td align="center">

                                        <?php if ($status_normal == 'tersedia') : ?>

                                            <span class="badge badge-success">
                                                <i class="fas fa-check-circle"></i>
                                                Tersedia
                                            </span>

                                        <?php elseif ($status_normal == 'tidak tersedia') : ?>

                                            <span class="badge badge-danger">
                                                <i class="fas fa-times-circle"></i>
                                                Tidak Tersedia
                                            </span>

                                        <?php else : ?>

                                            <span class="badge badge-secondary">
                                                <?= $status !== '' ? html_escape($status) : 'Belum Diatur'; ?>
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td align="center">

                                        <a href="<?= base_url('supir/edit/'.$s->id_supir); ?>"
                                           class="btn btn-edit-arta btn-sm"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <a href="<?= base_url('supir/hapus/'.$s->id_supir); ?>"
                                           class="btn btn-hapus-arta btn-sm"
                                           onclick="return confirm('Yakin ingin menghapus data supir ini?')"
                                           title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>

                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    <i class="fas fa-id-card fa-2x mb-2"></i>
                                    <br>
                                    Belum ada data supir.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>
        </div>
    </div>
</div>

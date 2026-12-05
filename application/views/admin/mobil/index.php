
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

    /* Tombol tambah */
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

    /* Header tabel gradasi */
    .table-arta thead {
        background: linear-gradient(
            90deg,
            #e3263a 0%,
            #d51b32 35%,
            #bd142b 70%,
            #a30d25 100%
        );
        color: #ffffff;
    }

    .table-arta thead th {
        text-align: center;
        vertical-align: middle;
        border-color: #bd142b;
        white-space: nowrap;
    }

    .table-arta tbody td {
        vertical-align: middle;
    }

    .table-arta tbody tr:hover {
        background-color: #fff3f4;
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
        background: linear-gradient(
            135deg,
            #e3263a,
            #a30d25
        );
        border: none;
        color: #ffffff;
    }

    .btn-hapus-arta:hover {
        background: #80091d;
        color: #ffffff;
    }
</style>

<div class="container-fluid">

    <h1 class="h3 mb-4 arta-title">Data Mobil</h1>

    <a href="<?= site_url('mobil/tambah'); ?>"
       class="btn btn-arta mb-3">
        <i class="fas fa-plus"></i> Tambah Mobil
    </a>

    <div class="card shadow mb-4 arta-card">

        <div class="card-header py-3 arta-card-header">
            <h6 class="m-0">
                Daftar Mobil Rental ARTA
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover table-arta"
                       width="100%">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Merk</th>
                            <th>Tipe</th>
                            <th>Plat Nomor</th>
                            <th>Tahun</th>
                            <th>Transmisi</th>
                            <th>Kursi</th>
                            <th>Bahan Bakar</th>
                            <th>Harian</th>
                            <th>Mingguan</th>
                            <th>Bulanan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($mobil)): ?>

                        <?php $no = 1; foreach ($mobil as $m): ?>

                        <tr>
                            <td align="center"><?= $no++; ?></td>
                            <td><?= html_escape($m->merk); ?></td>
                            <td><?= html_escape($m->tipe); ?></td>
                            <td><?= html_escape($m->plat_nomor); ?></td>
                            <td align="center"><?= $m->tahun; ?></td>
                            <td align="center"><?= html_escape($m->transmisi); ?></td>
                            <td align="center"><?= $m->kapasitas_kursi; ?></td>
                            <td><?= html_escape($m->bahan_bakar); ?></td>

                            <td>
                                Rp <?= number_format($m->harga_harian, 0, ',', '.'); ?>
                            </td>

                            <td>
                                Rp <?= number_format($m->harga_mingguan, 0, ',', '.'); ?>
                            </td>

                            <td>
                                Rp <?= number_format($m->harga_bulanan, 0, ',', '.'); ?>
                            </td>

                            <td align="center">

                                <?php if ($m->status == 'Tersedia'): ?>
                                    <span class="badge badge-success">
                                        Tersedia
                                    </span>

                                <?php elseif ($m->status == 'Disewa'): ?>
                                    <span class="badge badge-warning">
                                        Disewa
                                    </span>

                                <?php else: ?>
                                    <span class="badge badge-danger">
                                        Servis
                                    </span>
                                <?php endif; ?>

                            </td>

                            <td align="center">

                                <a href="<?= site_url('mobil/edit/'.$m->id_mobil); ?>"
                                   class="btn btn-edit-arta btn-sm mb-1">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <a href="<?= site_url('mobil/hapus/'.$m->id_mobil); ?>"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')"
                                   class="btn btn-hapus-arta btn-sm mb-1">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>

                            </td>
                        </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="13" class="text-center text-muted">
                                <i class="fas fa-car fa-2x mb-2"></i>
                                <br>
                                Data mobil belum tersedia
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

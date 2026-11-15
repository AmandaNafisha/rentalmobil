<div class="container-fluid">
 
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-file-alt mr-2"></i>Laporan Pemesanan
        </h1>
    </div>
 
    <!-- Kartu Ringkasan -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Transaksi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_transaksi; ?> Pemesanan</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-clipboard-list fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Pendapatan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></div>
                        </div>
                        <div class="col-auto"><i class="fas fa-money-bill-wave fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Tanggal Laporan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= date('d M Y'); ?></div>
                        </div>
                        <div class="col-auto"><i class="fas fa-calendar fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
 
    <!-- Form Filter -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-filter mr-1"></i> Filter Laporan</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="<?= site_url('admin/laporan'); ?>">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="font-weight-bold small">Tanggal Dari</label>
                            <input type="date" name="tanggal_dari" class="form-control"
                                   value="<?= $tanggal_dari; ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="font-weight-bold small">Tanggal Sampai</label>
                            <input type="date" name="tanggal_sampai" class="form-control"
                                   value="<?= $tanggal_sampai; ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="font-weight-bold small">Status</label>
                            <select name="status" class="form-control">
                                <option value="">-- Semua --</option>
                                <option value="Diproses"  <?= $filter_status == 'Diproses'  ? 'selected' : ''; ?>>Diproses</option>
                                <option value="Disetujui" <?= $filter_status == 'Disetujui' ? 'selected' : ''; ?>>Disetujui</option>
                                <option value="Ditolak"   <?= $filter_status == 'Ditolak'   ? 'selected' : ''; ?>>Ditolak</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="font-weight-bold small">Luar Kota</label>
                            <select name="luar_kota" class="form-control">
                                <option value="">-- Semua --</option>
                                <option value="Ya"    <?= $filter_luar_kota == 'Ya'    ? 'selected' : ''; ?>>Ya</option>
                                <option value="Tidak" <?= $filter_luar_kota == 'Tidak' ? 'selected' : ''; ?>>Tidak</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="font-weight-bold small">Metode Bayar</label>
                            <select name="metode_pembayaran" class="form-control">
                                <option value="">-- Semua --</option>
                                <option value="Transfer Bank" <?= $filter_metode == 'Transfer Bank' ? 'selected' : ''; ?>>Transfer Bank</option>
                                <option value="QRIS"          <?= $filter_metode == 'QRIS'          ? 'selected' : ''; ?>>QRIS</option>
                                <option value="E-Wallet"      <?= $filter_metode == 'E-Wallet'      ? 'selected' : ''; ?>>E-Wallet</option>
                                <option value="Cash"          <?= $filter_metode == 'Cash'          ? 'selected' : ''; ?>>Cash</option>
                            </select>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-sm mr-2">
                    <i class="fas fa-search mr-1"></i> Tampilkan
                </button>
                <a href="<?= site_url('admin/laporan'); ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-sync-alt mr-1"></i> Reset
                </a>
            </form>
        </div>
    </div>
 
    <!-- Tabel Data -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-table mr-1"></i> Data Pemesanan</h6>
            <span class="badge badge-primary badge-pill"><?= $total_transaksi; ?> Data</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm" id="tabelLaporan" width="100%">
                    <thead class="thead-dark">
                        <tr>
                            <th class="text-center">No</th>
                            <th>ID Pesan</th>
                            <th>Nama Customer</th>
                            <th>No. Telp</th>
                            <th>NIK</th>
                            <th>Mobil</th>
                            <th>Plat Nomor</th>
                            <th>Supir</th>
                            <th class="text-center">Tgl Sewa</th>
                            <th class="text-center">Tgl Kembali</th>
                            <th class="text-center">Lama</th>
                            <th class="text-center">Luar Kota</th>
                            <th>Metode Bayar</th>
                            <th class="text-right">Total Harga</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($pemesanan)) : $no = 1; foreach ($pemesanan as $p) : ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td>#<?= str_pad($p->id_pemesanan, 4, '0', STR_PAD_LEFT); ?></td>
                            <td><?= htmlspecialchars($p->nama_customer); ?></td>
                            <td><?= htmlspecialchars($p->telepon ?? '-'); ?></td>
                            <td><?= htmlspecialchars($p->nik ?? '-'); ?></td>
                            <td><?= htmlspecialchars($p->merk . ' ' . $p->tipe); ?></td>
                            <td><?= htmlspecialchars($p->plat_nomor); ?></td>
                            <td>
                                <?= !empty($p->nama_supir)
                                    ? htmlspecialchars($p->nama_supir)
                                    : '<span class="text-muted font-italic">Lepas Kunci</span>'; ?>
                            </td>
                            <td class="text-center"><?= date('d/m/Y', strtotime($p->tanggal_sewa)); ?></td>
                            <td class="text-center"><?= date('d/m/Y', strtotime($p->tanggal_kembali)); ?></td>
                            <td class="text-center"><?= $p->lama_sewa; ?> Hari</td>
                            <td class="text-center">
                                <?php if ($p->luar_kota == 'Ya'): ?>
                                    <span class="badge badge-warning">Ya</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Tidak</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($p->metode_pembayaran ?? '-'); ?></td>
                            <td class="text-right font-weight-bold">
                                Rp <?= number_format($p->total_harga, 0, ',', '.'); ?>
                            </td>
                            <td class="text-center">
                                <?php
                                    $badge = ['Diproses'=>'warning','Disetujui'=>'success','Ditolak'=>'danger'];
                                    $b = $badge[$p->status] ?? 'secondary';
                                ?>
                                <span class="badge badge-<?= $b; ?>"><?= $p->status; ?></span>
                            </td>
                            <td class="text-center">
                                <a href="<?= site_url('admin/kwitansi/' . $p->id_pemesanan); ?>"
                                   target="_blank"
                                   class="btn btn-success btn-sm">
                                    <i class="fas fa-print mr-1"></i> Kwitansi
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr>
                            <td colspan="16" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                Tidak ada data pemesanan.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                    <?php if (!empty($pemesanan)): ?>
                    <tfoot>
                        <tr class="table-dark font-weight-bold">
                            <td colspan="13" class="text-right">TOTAL PENDAPATAN</td>
                            <td class="text-right">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
 
</div>
 
<script>
document.querySelectorAll('select[name="status"], select[name="luar_kota"], select[name="metode_pembayaran"]')
    .forEach(el => el.addEventListener('change', function(){ this.closest('form').submit(); }));
</script>
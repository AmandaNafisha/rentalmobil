<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi #<?= str_pad($p->id_pemesanan, 4, '0', STR_PAD_LEFT); ?></title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
 
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            background: #e0e0e0;
            display: flex;
            justify-content: center;
            padding: 30px 20px;
        }
 
        .kwitansi {
            background: #fff;
            width: 720px;
            padding: 36px 40px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            border-radius: 8px;
        }
 
        .kop {
            display: flex;
            align-items: center;
            gap: 16px;
            border-bottom: 3px solid #1a1a2e;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }
        .kop .logo {
            width: 62px; height: 62px;
            background: #1a1a2e;
            border-radius: 50%;
            color: #fff;
            font-size: 22px;
            font-weight: 800;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .kop .info h1 { font-size: 18px; font-weight: 800; color: #1a1a2e; text-transform: uppercase; }
        .kop .info p  { font-size: 11px; color: #666; line-height: 1.6; margin-top: 2px; }
 
        .judul {
            text-align: center;
            margin-bottom: 20px;
        }
        .judul h2 {
            font-size: 16px; font-weight: 800;
            text-transform: uppercase; letter-spacing: 1px; color: #1a1a2e;
        }
        .judul .no-kwitansi { font-size: 12px; color: #666; margin-top: 4px; }
 
        .detail-box {
            border: 1px solid #dde1ec;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 18px;
        }
        .detail-box .section-title {
            background: #1a1a2e; color: #fff;
            padding: 7px 14px; font-size: 12px;
            font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }
        .detail-item {
            padding: 9px 14px;
            border-bottom: 1px solid #eef0f6;
            border-right: 1px solid #eef0f6;
        }
        .detail-item:nth-child(even) { border-right: none; }
        .detail-item .label {
            font-size: 10px; color: #999;
            text-transform: uppercase; font-weight: 600; letter-spacing: 0.3px;
        }
        .detail-item .value { font-size: 13px; color: #222; font-weight: 600; margin-top: 2px; }
 
        .total-box {
            background: #1a1a2e; color: #fff;
            border-radius: 6px; padding: 14px 20px;
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 24px;
        }
        .total-box .total-label { font-size: 13px; font-weight: 600; opacity: 0.8; }
        .total-box .total-nilai  { font-size: 22px; font-weight: 800; }
 
        .catatan {
            background: #fffbea; border: 1px solid #ffe58f;
            border-radius: 5px; padding: 10px 14px;
            font-size: 11px; color: #7a5c00;
            margin-bottom: 24px; line-height: 1.6;
        }
 
        .ttd-area { display: flex; justify-content: space-between; margin-top: 10px; }
        .ttd-box { text-align: center; width: 180px; }
        .ttd-box .ttd-label { font-size: 11px; color: #555; margin-bottom: 55px; }
        .ttd-box .ttd-garis { border-top: 1px solid #333; padding-top: 5px; }
        .ttd-box .ttd-nama  { font-size: 12px; font-weight: 700; }
        .ttd-box .ttd-jabatan { font-size: 10px; color: #777; }
 
        .footer {
            margin-top: 20px; padding-top: 10px;
            border-top: 1px dashed #ccc;
            font-size: 10px; color: #aaa;
            display: flex; justify-content: space-between;
        }
 
        .badge {
            display: inline-block; padding: 3px 10px;
            border-radius: 10px; font-size: 11px; font-weight: 700;
        }
        .badge-warning { background:#fff3cd; color:#856404; }
        .badge-success { background:#d1e7dd; color:#0a5c37; }
        .badge-danger  { background:#f8d7da; color:#842029; }
 
        .no-print {
            position: fixed; top: 16px; right: 16px;
            display: flex; gap: 8px; z-index: 999;
        }
        .btn-back {
            padding: 8px 16px; background: #6c757d; color: #fff;
            border: none; border-radius: 5px;
            font-size: 13px; font-weight: 600; cursor: pointer;
        }
        .btn-print {
            padding: 8px 16px; background: #1a1a2e; color: #fff;
            border: none; border-radius: 5px;
            font-size: 13px; font-weight: 600; cursor: pointer;
        }
 
        @media print {
            body { background:#fff; padding:0; }
            .kwitansi { box-shadow:none; border-radius:0; }
            .no-print { display:none !important; }
            @page { size: A5; margin: 10mm; }
        }
    </style>
</head>
<body>
 
    <div class="no-print">
        <button class="btn-back" onclick="window.close(); window.opener && window.opener.focus();">
            &#8592; Kembali
        </button>
        <button class="btn-print" onclick="window.print()">
            &#128424; Cetak / PDF
        </button>
    </div>
 
    <div class="kwitansi">
 
        <div class="kop">
            <div class="logo">RM</div>
            <div class="info">
                <h1>Rental Mobil</h1>
                <p>Jl. Contoh No. 123, Kota Anda &nbsp;|&nbsp; Telp: 0800-0000-0000</p>
                <p>Email: info@rentalmobil.com &nbsp;|&nbsp; www.rentalmobil.com</p>
            </div>
        </div>
 
        <div class="judul">
            <h2>Kwitansi Sewa Mobil</h2>
            <div class="no-kwitansi">
                No. KWT-<?= str_pad($p->id_pemesanan, 4, '0', STR_PAD_LEFT); ?>
                &nbsp;|&nbsp;
                Dicetak: <?= date('d F Y, H:i'); ?> WIB
            </div>
        </div>
 
        <div class="detail-box">
            <div class="section-title">Data Customer</div>
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="label">Nama Customer</div>
                    <div class="value"><?= htmlspecialchars($p->nama_customer); ?></div>
                </div>
                <div class="detail-item">
                    <div class="label">No. Telepon</div>
                    <div class="value"><?= htmlspecialchars($p->telepon ?? '-'); ?></div>
                </div>
                <div class="detail-item">
                    <div class="label">NIK</div>
                    <div class="value"><?= htmlspecialchars($p->nik ?? '-'); ?></div>
                </div>
                <div class="detail-item">
                    <div class="label">Status Pemesanan</div>
                    <div class="value">
                        <?php
                            $badge = ['Diproses'=>'warning','Disetujui'=>'success','Ditolak'=>'danger'];
                            $b = $badge[$p->status] ?? 'secondary';
                        ?>
                        <span class="badge badge-<?= $b; ?>"><?= $p->status; ?></span>
                    </div>
                </div>
            </div>
        </div>
 
        <div class="detail-box">
            <div class="section-title">Detail Sewa</div>
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="label">Mobil</div>
                    <div class="value"><?= htmlspecialchars($p->merk . ' ' . $p->tipe); ?></div>
                </div>
                <div class="detail-item">
                    <div class="label">Plat Nomor</div>
                    <div class="value"><?= htmlspecialchars($p->plat_nomor); ?></div>
                </div>
                <div class="detail-item">
                    <div class="label">Tanggal Sewa</div>
                    <div class="value"><?= date('d F Y', strtotime($p->tanggal_sewa)); ?></div>
                </div>
                <div class="detail-item">
                    <div class="label">Tanggal Kembali</div>
                    <div class="value"><?= date('d F Y', strtotime($p->tanggal_kembali)); ?></div>
                </div>
                <div class="detail-item">
                    <div class="label">Lama Sewa</div>
                    <div class="value"><?= $p->lama_sewa; ?> Hari</div>
                </div>
                <div class="detail-item">
                    <div class="label">Supir</div>
                    <div class="value">
                        <?= !empty($p->nama_supir) ? htmlspecialchars($p->nama_supir) : 'Lepas Kunci'; ?>
                    </div>
                </div>
                <div class="detail-item">
                    <div class="label">Sewa Luar Kota</div>
                    <div class="value"><?= $p->luar_kota; ?><?= $p->luar_kota == 'Ya' ? ' (+20%)' : ''; ?></div>
                </div>
                <div class="detail-item">
                    <div class="label">Metode Pembayaran</div>
                    <div class="value"><?= htmlspecialchars($p->metode_pembayaran ?? '-'); ?></div>
                </div>
            </div>
        </div>
 
        <div class="total-box">
            <div class="total-label">TOTAL PEMBAYARAN</div>
            <div class="total-nilai">Rp <?= number_format($p->total_harga, 0, ',', '.'); ?></div>
        </div>
 
        <div class="catatan">
            <b>Catatan:</b><br>
            • Kwitansi ini merupakan bukti sah pemesanan sewa mobil.<br>
            • Mohon simpan kwitansi ini sebagai bukti transaksi.<br>
            • Pemesanan berlaku setelah pembayaran dikonfirmasi oleh admin.
        </div>
 
        <div class="ttd-area">
            <div class="ttd-box">
                <div class="ttd-label">Customer,</div>
                <div class="ttd-garis">
                    <div class="ttd-nama"><?= htmlspecialchars($p->nama_customer); ?></div>
                    <div class="ttd-jabatan">Penyewa</div>
                </div>
            </div>
            <div class="ttd-box">
                <div class="ttd-label"><?= date('d F Y'); ?>,<br>Petugas,</div>
                <div class="ttd-garis">
                    <div class="ttd-nama">Administrator</div>
                    <div class="ttd-jabatan">Rental Mobil</div>
                </div>
            </div>
        </div>
 
        <div class="footer">
            <span>Sistem Rental Mobil &copy; <?= date('Y'); ?></span>
            <span>KWT-<?= str_pad($p->id_pemesanan, 4, '0', STR_PAD_LEFT); ?> | <?= date('d/m/Y H:i'); ?></span>
        </div>
 
    </div>
 
</body>
</html>
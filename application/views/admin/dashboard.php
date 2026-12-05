
<style>
/* SIDEBAR ADMIN ARTA */
.sidebar {
    background: linear-gradient(180deg, #d32130 10%, #8f101c 100%) !important;
}

.sidebar .nav-item .nav-link {
    color: rgba(255,255,255,.85) !important;
}

.sidebar .nav-item .nav-link i {
    color: rgba(255,255,255,.65) !important;
}

.sidebar .nav-item .nav-link:hover {
    color: #fff !important;
    background: rgba(255,255,255,.12);
}

.sidebar .nav-item.active .nav-link {
    color: #fff !important;
    font-weight: 700;
    background: rgba(255,255,255,.13);
}

.sidebar .sidebar-brand,
.sidebar .sidebar-brand-icon i,
.sidebar .sidebar-brand-text {
    color: #fff !important;
}

.sidebar hr.sidebar-divider {
    border-top: 1px solid rgba(255,255,255,.20) !important;
}

.sidebar #sidebarToggle {
    background-color: rgba(255,255,255,.25) !important;
}

.sidebar #sidebarToggle:hover {
    background-color: rgba(255,255,255,.4) !important;
}

/* DASHBOARD ARTA */
.arta-dashboard {
    color: #292929;
    padding-bottom: 30px;
}

.arta-dashboard .welcome-panel {
    background: linear-gradient(120deg, #171717 0%, #292929 65%, #a81725 100%);
    border-radius: 15px;
    padding: 28px 32px;
    color: #fff;
    margin-bottom: 28px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,.10);
}

.arta-dashboard .welcome-panel::after {
    content: "\f1b9";
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    position: absolute;
    right: 35px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 105px;
    color: rgba(255,255,255,.09);
}

.arta-dashboard .welcome-panel h2 {
    font-size: 25px;
    font-weight: 700;
    margin-bottom: 8px;
}

.arta-dashboard .welcome-panel p {
    color: rgba(255,255,255,.78);
    font-size: 13px;
    margin: 0;
}

.arta-dashboard .section-title {
    font-size: 17px;
    font-weight: 700;
    color: #252525;
    margin-bottom: 17px;
}

/* KARTU STATISTIK */
.arta-dashboard .stat-card {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 12px;
    padding: 21px;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 4px 15px rgba(0,0,0,.045);
    transition: .25s;
    position: relative;
    overflow: hidden;
}

.arta-dashboard .stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 9px 22px rgba(0,0,0,.09);
}

.arta-dashboard .stat-card::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    width: 4px;
    height: 100%;
    background: #d32130;
}

.arta-dashboard .stat-info {
    min-width: 0;
}

.arta-dashboard .stat-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .7px;
    color: #888;
    margin-bottom: 9px;
}

.arta-dashboard .stat-value {
    font-size: 23px;
    font-weight: 700;
    color: #252525;
    margin: 0;
    word-break: break-word;
}

.arta-dashboard .stat-icon {
    width: 49px;
    height: 49px;
    min-width: 49px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff0f1;
    color: #d32130;
    font-size: 21px;
    margin-left: 12px;
}

/* KARTU KONTEN */
.arta-dashboard .content-card {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,.045);
    height: 100%;
    overflow: hidden;
}

.arta-dashboard .content-card-header {
    padding: 19px 22px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.arta-dashboard .content-card-header h5 {
    font-size: 14px;
    font-weight: 700;
    color: #252525;
    margin: 0;
}

.arta-dashboard .content-card-header i {
    color: #d32130;
    font-size: 17px;
}

.arta-dashboard .content-card-body {
    padding: 22px;
}

.arta-dashboard .chart-container {
    position: relative;
    height: 310px;
    width: 100%;
}

/* STATISTIK DETAIL */
.arta-dashboard .stat-group-title {
    font-size: 13px;
    font-weight: 700;
    color: #292929;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 9px;
}

.arta-dashboard .stat-group-title i {
    color: #d32130;
    font-size: 16px;
}

.arta-dashboard .detail-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
    font-size: 12px;
    color: #777;
}

.arta-dashboard .detail-item:last-child {
    border-bottom: none;
}

.arta-dashboard .detail-number {
    font-size: 13px;
    font-weight: 700;
    color: #292929;
    background: #f7f7f7;
    padding: 5px 11px;
    border-radius: 7px;
    min-width: 34px;
    text-align: center;
}

.arta-dashboard .detail-number.red {
    background: #fff0f1;
    color: #d32130;
}

.arta-dashboard .stat-divider {
    border-top: 1px solid #eee;
    margin: 20px 0;
}

.arta-dashboard .dashboard-note {
    font-size: 11px;
    color: #999;
    margin-top: 15px;
    margin-bottom: 0;
}

@media (max-width: 767px) {
    .arta-dashboard .welcome-panel {
        padding: 24px 20px;
    }

    .arta-dashboard .welcome-panel h2 {
        font-size: 20px;
    }

    .arta-dashboard .welcome-panel::after {
        right: 12px;
        font-size: 65px;
    }

    .arta-dashboard .stat-value {
        font-size: 19px;
    }

    .arta-dashboard .stat-card {
        padding: 17px;
    }

    .arta-dashboard .chart-container {
        height: 250px;
    }
}
</style>

<div class="container-fluid arta-dashboard">

    <!-- WELCOME PANEL -->
    <div class="welcome-panel">
        <h2>Selamat Datang di Dashboard ARTA!</h2>
        <p>
            Kelola rental mobil dengan mudah dan pantau seluruh aktivitas
            penyewaan kendaraan melalui halaman admin.
        </p>
    </div>

    <!-- RINGKASAN DASHBOARD -->
    <h5 class="section-title">Ringkasan Dashboard</h5>

    <div class="row">

        <!-- TOTAL PENDAPATAN -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-info">
                    <div class="stat-label">Total Pendapatan</div>
                    <h3 class="stat-value">
                        Rp<?= number_format($total_pendapatan ?? 0, 0, ',', '.'); ?>
                    </h3>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
        </div>

        <!-- PENDAPATAN BULAN INI -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-info">
                    <div class="stat-label">Pendapatan Bulan Ini</div>
                    <h3 class="stat-value">
                        Rp<?= number_format($pendapatan_bulan_ini ?? 0, 0, ',', '.'); ?>
                    </h3>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>

        <!-- TOTAL RENTAL -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-info">
                    <div class="stat-label">Total Rental</div>
                    <h3 class="stat-value">
                        <?= $total_rental ?? 0; ?>
                    </h3>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-file-contract"></i>
                </div>
            </div>
        </div>

        <!-- MOBIL TERSEDIA -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-info">
                    <div class="stat-label">Mobil Tersedia</div>
                    <h3 class="stat-value">
                        <?= $mobil_tersedia ?? 0; ?>
                    </h3>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-car"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- ANALISIS RENTAL -->
    <h5 class="section-title mt-2">Analisis Rental Mobil</h5>

    <div class="row">

        <!-- GRAFIK PENDAPATAN -->
        <div class="col-lg-8 mb-4">
            <div class="content-card">

                <div class="content-card-header">
                    <h5>Pendapatan Bulanan</h5>
                    <i class="fas fa-chart-area"></i>
                </div>

                <div class="content-card-body">
                    <div class="chart-container">
                        <canvas id="chartDashboard"></canvas>
                    </div>

                    <p class="dashboard-note">
                        Grafik pendapatan berdasarkan data pemesanan yang disetujui pada tahun <?= date('Y'); ?>.
                    </p>
                </div>

            </div>
        </div>

        <!-- STATISTIK MOBIL DAN DRIVER -->
        <div class="col-lg-4 mb-4">
            <div class="content-card">

                <div class="content-card-header">
                    <h5>Statistik Mobil & Driver</h5>
                    <i class="fas fa-chart-pie"></i>
                </div>

                <div class="content-card-body">

                    <!-- STATISTIK MOBIL -->
                    <div class="stat-group-title">
                        <i class="fas fa-car-side"></i>
                        Statistik Mobil
                    </div>

                    <div class="detail-item">
                        <span>Mobil Tersedia</span>
                        <span class="detail-number red">
                            <?= $mobil_tersedia ?? 0; ?>
                        </span>
                    </div>

                    <div class="detail-item">
                        <span>Mobil Disewa</span>
                        <span class="detail-number">
                            <?= $mobil_disewa ?? 0; ?>
                        </span>
                    </div>

                    <div class="detail-item">
                        <span>Mobil Servis</span>
                        <span class="detail-number">
                            <?= $mobil_servis ?? 0; ?>
                        </span>
                    </div>

                    <div class="detail-item">
                        <span>Total Mobil</span>
                        <span class="detail-number">
                            <?= $total_mobil ?? 0; ?>
                        </span>
                    </div>

                    <div class="stat-divider"></div>

                    <!-- STATISTIK DRIVER -->
                    <div class="stat-group-title">
                        <i class="fas fa-user-tie"></i>
                        Statistik Driver
                    </div>

                    <div class="detail-item">
                        <span>Driver Aktif</span>
                        <span class="detail-number red">
                            <?= $driver_aktif ?? 0; ?>
                        </span>
                    </div>

                    <div class="detail-item">
                        <span>Driver Cuti</span>
                        <span class="detail-number">
                            <?= $driver_cuti ?? 0; ?>
                        </span>
                    </div>

                    <div class="detail-item">
                        <span>Driver Bertugas</span>
                        <span class="detail-number">
                            <?= $driver_bertugas ?? 0; ?>
                        </span>
                    </div>

                    <div class="detail-item">
                        <span>Total Driver</span>
                        <span class="detail-number">
                            <?= $total_driver ?? 0; ?>
                        </span>
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('chartDashboard');

    if (!canvas) {
        return;
    }

    const dataPendapatan = <?= json_encode($grafik_pendapatan ?? array_fill(0, 12, 0)); ?>;

    new Chart(canvas, {
        type: 'line',

        data: {
            labels: [
                'Jan', 'Feb', 'Mar', 'Apr',
                'Mei', 'Jun', 'Jul', 'Agu',
                'Sep', 'Okt', 'Nov', 'Des'
            ],

            datasets: [{
                label: 'Pendapatan',
                data: dataPendapatan,

                borderColor: '#d32130',
                backgroundColor: 'rgba(211, 33, 48, 0.10)',

                borderWidth: 3,
                pointBackgroundColor: '#d32130',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7,

                tension: 0.4,
                fill: true
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: 'index'
            },

            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    align: 'center',

                    labels: {
                        usePointStyle: true,
                        boxWidth: 8,
                        padding: 20
                    }
                },

                tooltip: {
                    backgroundColor: '#222222',
                    padding: 12,

                    callbacks: {
                        label: function(context) {
                            return ' Pendapatan: Rp' +
                                new Intl.NumberFormat('id-ID').format(context.raw);
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,

                    grid: {
                        color: '#eeeeee',
                        drawBorder: false
                    },

                    ticks: {
                        callback: function(value) {
                            return 'Rp' +
                                new Intl.NumberFormat('id-ID', {
                                    notation: 'compact'
                                }).format(value);
                        }
                    }
                },

                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

});
</script>

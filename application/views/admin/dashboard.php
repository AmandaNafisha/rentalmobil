<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Dashboard Rental Mobil
    </h1>

    <div class="row">

        <!-- Total Pendapatan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Total Pendapatan
                    </div>

                    <div class="h4 mb-0 font-weight-bold text-gray-800">
                        Rp<?= number_format($total_pendapatan ?? 0,0,',','.'); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pendapatan Bulan Ini -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        Pendapatan Bulan Ini
                    </div>

                    <div class="h4 mb-0 font-weight-bold text-gray-800">
                        Rp<?= number_format($pendapatan_bulan_ini ?? 0,0,',','.'); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Rental -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                        Total Rental
                    </div>

                    <div class="h4 mb-0 font-weight-bold text-gray-800">
                        <?= $total_rental ?? 0; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobil Tersedia -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                        Mobil Tersedia
                    </div>

                    <div class="h4 mb-0 font-weight-bold text-gray-800">
                        <?= $mobil_tersedia ?? 0; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row">

        <!-- Grafik Pendapatan -->
        <div class="col-lg-8">

            <div class="card shadow mb-4">

                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Pendapatan Bulanan
                    </h6>
                </div>

                <div class="card-body">
                    <canvas id="chartDashboard"></canvas>
                </div>

            </div>

        </div>

        <!-- Statistik -->
        <div class="col-lg-4">

            <div class="card shadow mb-4">

                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Statistik Mobil & Driver
                    </h6>
                </div>

                <div class="card-body">

                    <h5 class="font-weight-bold">
                        Statistik Mobil
                    </h5>

                    <p>Mobil Tersedia :
                        <strong><?= $mobil_tersedia ?? 0; ?></strong>
                    </p>

                    <p>Mobil Disewa :
                        <strong><?= $mobil_disewa ?? 0; ?></strong>
                    </p>

                    <p>Mobil Servis :
                        <strong><?= $mobil_servis ?? 0; ?></strong>
                    </p>

                    <hr>

                    <h5 class="font-weight-bold">
                        Driver
                    </h5>

                    <p>Aktif :
                        <strong><?= $driver_aktif ?? 0; ?></strong>
                    </p>

                    <p>Cuti :
                        <strong><?= $driver_cuti ?? 0; ?></strong>
                    </p>

                    <p>Bertugas :
                        <strong><?= $driver_bertugas ?? 0; ?></strong>
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('chartDashboard');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','Mei','Jun'],
        datasets: [{
            label: 'Pendapatan',
            data: [500000,700000,900000,1200000,1000000,1500000],
            borderColor: '#36b9cc',
            backgroundColor: 'rgba(54,185,204,0.1)',
            borderWidth: 3,
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion"
    id="accordionSidebar">

    <!-- Logo -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center"
       href="<?= site_url('admin'); ?>">

        <div class="sidebar-brand-icon">
            <i class="fas fa-car"></i>
        </div>

        <div class="sidebar-brand-text mx-3">
            rental mobil
        </div>

    </a>

    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item active">

        <a class="nav-link"
           href="<?= site_url('admin'); ?>">

            <i class="fas fa-fw fa-tachometer-alt"></i>

            <span>dashboard</span>

        </a>

    </li>

    <hr class="sidebar-divider">

    <!-- Data Mobil -->
    <li class="nav-item">

        <a class="nav-link"
           href="<?= site_url('mobil'); ?>">

            <i class="fas fa-car"></i>

            <span>data mobil</span>

        </a>

    </li>

    <!-- Data Supir -->
    <li class="nav-item">

        <a class="nav-link"
           href="<?= site_url('admin/supir'); ?>">

            <i class="fas fa-id-card"></i>

            <span>data supir</span>

        </a>

    </li>

    <!-- Data Customer -->
    <li class="nav-item">

        <a class="nav-link"
           href="<?= site_url('admin/customer'); ?>">

            <i class="fas fa-users"></i>

            <span>data customer</span>

        </a>

    </li>

    <!-- Pemesanan -->
    <li class="nav-item">

        <a class="nav-link"
           href="<?= site_url('pemesanan'); ?>">

            <i class="fas fa-calendar-check"></i>

            <span>pemesanan</span>

        </a>

    </li>

    <!-- Pembayaran -->
    <li class="nav-item">

        <a class="nav-link"
           href="<?= site_url('admin/pembayaran'); ?>">

            <i class="fas fa-money-bill-wave"></i>

            <span>pembayaran</span>

        </a>

    </li>

    <!-- Laporan -->
    <li class="nav-item">

        <a class="nav-link"
           href="<?= site_url('admin/laporan'); ?>">

            <i class="fas fa-file-alt"></i>

            <span>laporan</span>

        </a>

    </li>

    <hr class="sidebar-divider">

    <!-- Logout -->
    <li class="nav-item">

        <a class="nav-link"
           href="<?= site_url('auth/logout'); ?>">

            <i class="fas fa-sign-out-alt"></i>

            <span>logout</span>

        </a>

    </li>

</ul>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
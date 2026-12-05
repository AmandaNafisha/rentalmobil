
<style>
    
/* GRADASI SIDEBAR RENTAL MOBIL ARTA */
.bg-gradient-arta {
    background-color: #a30d25 !important;
    background-image: linear-gradient(
        180deg,
        #e3263a 0%,
        #d51b32 25%,
        #bd142b 60%,
        #a30d25 100%
    ) !important;
    background-size: cover;
}

/* Logo dan nama rental */
.bg-gradient-arta .sidebar-brand {
    background: rgba(255, 255, 255, 0.04);
    color: #ffffff !important;
}

/* Tulisan dan ikon */
.bg-gradient-arta .nav-link,
.bg-gradient-arta .nav-link i {
    color: rgba(255, 255, 255, 0.9) !important;
}

/* Hover menu */
.bg-gradient-arta .nav-item .nav-link:hover {
    background: rgba(255, 255, 255, 0.13);
    color: #ffffff !important;
}

/* Menu aktif */
.bg-gradient-arta .nav-item.active .nav-link {
    background: rgba(255, 255, 255, 0.15);
    color: #ffffff !important;
    font-weight: bold;
    border-left: 4px solid #ffffff;
}

/* Garis pembatas */
.bg-gradient-arta .sidebar-divider {
    border-top: 1px solid rgba(255, 255, 255, 0.2);
}
</style>

<ul class="navbar-nav bg-gradient-arta sidebar sidebar-dark accordion"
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
        <a class="nav-link" href="<?= site_url('admin'); ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Data Mobil -->
    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('mobil'); ?>">
            <i class="fas fa-car"></i>
            <span>data mobil</span>
        </a>
    </li>

    <!-- Data Supir -->
    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('supir/supir'); ?>">
            <i class="fas fa-id-card"></i>
            <span>data supir</span>
        </a>
    </li>

    <!-- Data Customer -->
    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin/customer'); ?>">
            <i class="fas fa-users"></i>
            <span>data customer</span>
        </a>
    </li>

    <!-- Pemesanan -->
    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin/pemesanan'); ?>">
            <i class="fas fa-calendar-check"></i>
            <span>pemesanan</span>
        </a>
    </li>

    <!-- Pembayaran -->
    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin/pembayaran'); ?>">
            <i class="fas fa-money-bill-wave"></i>
            <span>pembayaran</span>
        </a>
    </li>

    <!-- Laporan -->
    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin/laporan'); ?>">
            <i class="fas fa-file-alt"></i>
            <span>laporan</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Logout -->
    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('auth/logout'); ?>">
            <i class="fas fa-sign-out-alt"></i>
            <span>logout</span>
        </a>
    </li>

</ul>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">

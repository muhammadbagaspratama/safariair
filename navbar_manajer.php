<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

.navbar-manajer{
    position:fixed;
    bottom:0;
    left:0;
    width:100%;
    background:#ffffff;
    box-shadow:0 -3px 15px rgba(0,0,0,0.10);
    z-index:999;
}

.navbar-manajer .nav-link{
    color:#6c757d;
    text-align:center;
    padding:10px 0;
    font-size:12px;
    text-decoration:none;
}

.navbar-manajer .nav-link i{
    display:block;
    font-size:22px;
    margin-bottom:3px;
}

.navbar-manajer .active{
    color:#0d6efd !important;
    font-weight:bold;
}

</style>

<div class="navbar-manajer">

    <div class="container-fluid">

        <div class="row text-center">

            <!-- Home -->

            <div class="col">

                <a href="dashboard_manajer.php"
                   class="nav-link <?= ($current_page == 'dashboard_manajer.php') ? 'active' : '' ?>">

                    <i class="bi bi-house-fill"></i>

                    Home

                </a>

            </div>

            <!-- Laporan -->

            <div class="col">

                <a href="laporan_pendapatan.php"
                   class="nav-link <?= ($current_page == 'laporan_pendapatan.php') ? 'active' : '' ?>">

                    <i class="bi bi-bar-chart-fill"></i>

                    Laporan

                </a>

            </div>

            <!-- Akun -->

            <div class="col">

                <a href="profil_manajer.php"
                   class="nav-link <?= ($current_page == 'profil_manajer.php') ? 'active' : '' ?>">

                    <i class="bi bi-person-circle"></i>

                    Akun

                </a>

            </div>

        </div>

    </div>

</div>
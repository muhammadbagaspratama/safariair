<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

.navbar-admin{
    position:fixed;
    bottom:0;
    left:0;
    width:100%;
    background:#ffffff;
    box-shadow:0 -3px 15px rgba(0,0,0,0.10);
    z-index:999;
}

.navbar-admin .nav-link{
    color:#6c757d;
    text-align:center;
    padding:10px 0;
    font-size:12px;
    text-decoration:none;
}

.navbar-admin .nav-link i{
    display:block;
    font-size:22px;
    margin-bottom:3px;
}

.navbar-admin .active{
    color:#0d6efd !important;
    font-weight:bold;
}

</style>

<div class="navbar-admin">

    <div class="container-fluid">

        <div class="row text-center">

            <!-- Dashboard -->
            <div class="col">

                <a href="dashboard_admin.php"
                   class="nav-link <?= ($current_page == 'dashboard_admin.php') ? 'active' : '' ?>">

                    <i class="bi bi-house-fill"></i>

                    Dashboard

                </a>

            </div>


            <!-- Tagihan -->
            <div class="col">

                <a href="hitung_tagihan.php"
                   class="nav-link <?= ($current_page == 'hitung_tagihan.php') ? 'active' : '' ?>">

                    <i class="bi bi-calculator-fill"></i>

                    Tagihan

                </a>

            </div>

            <!-- Profil -->
            <div class="col">

                <a href="profil_admin.php"
                   class="nav-link <?= ($current_page == 'profil_admin.php') ? 'active' : '' ?>">

                    <i class="bi bi-person-circle"></i>

                    Profil

                </a>

            </div>

        </div>

    </div>

</div>
<!-- navbar_petugas.php -->

<style>

.bottom-nav{
    position:fixed;
    bottom:0;
    left:0;
    width:100%;
    background:#ffffff;
    border-top:1px solid #dee2e6;
    display:flex;
    justify-content:space-around;
    align-items:center;
    padding:10px 0;
    z-index:999;
    box-shadow:0 -2px 10px rgba(0,0,0,0.08);
}

.bottom-nav a{
    text-decoration:none;
    color:#6c757d;
    text-align:center;
    font-size:12px;
    transition:.3s;
}

.bottom-nav a.active{
    color:#0d6efd;
    font-weight:600;
}

.bottom-nav a i{
    display:block;
    font-size:22px;
}

</style>

<div class="bottom-nav">

    <a href="dashboard_petugas.php"
       class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard_petugas.php' ? 'active' : '' ?>">
        <i class="bi bi-house-fill"></i>
        Home
    </a>

    <a href="profil_petugas.php"
       class="<?= basename($_SERVER['PHP_SELF']) == 'profil_petugas.php' ? 'active' : '' ?>">
        <i class="bi bi-person-fill"></i>
        Akun
    </a>

</div>
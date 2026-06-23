<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$nama_pengguna = $_SESSION['nama_pengguna'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard Petugas Meter</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#f5f7fb;
    font-family:'Segoe UI',sans-serif;
    padding-bottom:30px;
}

.header{
    background:linear-gradient(135deg,#0d6efd,#0dcaf0);
    color:white;
    padding:30px 20px;
    border-radius:0 0 25px 25px;
}

.header h4{
    font-weight:700;
}

.card-menu{
    border:none;
    border-radius:20px;
    box-shadow:0 4px 15px rgba(0,0,0,.08);
    transition:.3s;
}

.card-menu:hover{
    transform:translateY(-5px);
}

.icon-box{
    width:70px;
    height:70px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
    color:white;
    font-size:30px;
}

.bg-blue{
    background:#0d6efd;
}

.bg-green{
    background:#198754;
}

.bg-orange{
    background:#fd7e14;
}

.bg-danger-custom{
    background:#dc3545;
}

.info-card{
    border:none;
    border-radius:20px;
    color:white;
    background:linear-gradient(135deg,#0d6efd,#0dcaf0);
}

.menu-title{
    font-weight:600;
}

</style>
</head>
<body>

<div class="header">

    <h4>
        <i class="bi bi-droplet-fill"></i>
        PDAM
    </h4>

    <p class="mb-0">
        Selamat datang,
        <?= htmlspecialchars($nama_pengguna) ?>
    </p>

</div>

<div class="container mt-4">

    <div class="card info-card mb-4">
        <div class="card-body">

            <h5>
                <i class="bi bi-person-badge-fill"></i>
                Petugas Meter Air
            </h5>

            <p class="mb-0">
                Silakan pilih menu yang tersedia untuk melakukan pekerjaan Anda.
            </p>

        </div>
    </div>

    <div class="row g-3">

        <!-- DATA PELANGGAN -->
        <div class="col-6">
            <a href="pelanggan.php" class="text-decoration-none">

                <div class="card card-menu">
                    <div class="card-body text-center">

                        <div class="icon-box bg-green mb-3">
                            <i class="bi bi-people-fill"></i>
                        </div>

                        <h6 class="text-dark menu-title">
                            Data Pelanggan
                        </h6>

                    </div>
                </div>

            </a>
        </div>

        <!-- RIWAYAT -->
        <div class="col-6">
            <a href="data_pencatatan.php" class="text-decoration-none">

                <div class="card card-menu">
                    <div class="card-body text-center">

                        <div class="icon-box bg-orange mb-3">
                            <i class="bi bi-clock-history"></i>
                        </div>

                        <h6 class="text-dark menu-title">
                            Riwayat
                        </h6>

                    </div>
                </div>

            </a>
        </div>

        <!-- AKUN -->
        <div class="col-6">
            <a href="profil_petugas.php" class="text-decoration-none">

                <div class="card card-menu">
                    <div class="card-body text-center">

                        <div class="icon-box bg-blue mb-3">
                            <i class="bi bi-person-circle"></i>
                        </div>

                        <h6 class="text-dark menu-title">
                            Akun
                        </h6>

                    </div>
                </div>

            </a>
        </div>

        <!-- KELUAR -->
        <div class="col-6">
            <a href="logout.php"
               class="text-decoration-none"
               onclick="return confirm('Yakin ingin keluar dari aplikasi?')">

                <div class="card card-menu">
                    <div class="card-body text-center">

                        <div class="icon-box bg-danger-custom mb-3">
                            <i class="bi bi-box-arrow-right"></i>
                        </div>

                        <h6 class="text-dark menu-title">
                            Keluar
                        </h6>

                    </div>
                </div>

            </a>
        </div>

    </div>

</div>

<?php include 'navbar_petugas.php'; ?>

</body>
</html>
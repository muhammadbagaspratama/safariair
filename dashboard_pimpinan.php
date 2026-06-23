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
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Manajer PDAM</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
    padding-bottom:90px;
}

.header{
    background:linear-gradient(135deg,#6f42c1,#0d6efd);
    color:white;
    padding:35px 25px;
    border-radius:0 0 30px 30px;
}

.header h3{
    font-weight:bold;
}

.info-card{
    border:none;
    border-radius:20px;
    color:white;
    background:linear-gradient(135deg,#0d6efd,#20c997);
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
    width:65px;
    height:65px;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
    margin:auto;
    font-size:28px;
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

.bg-purple{
    background:#6f42c1;
}

.bg-danger{
    background:#dc3545;
}

</style>

</head>
<body>

<div class="header">

    <h3>
        <i class="bi bi-person-workspace"></i>
        Dashboard Manajer PDAM
    </h3>

    <p class="mb-0">
        Selamat Datang,
        <b><?= htmlspecialchars($nama_pengguna); ?></b>
    </p>

</div>

<div class="container mt-4">

    <div class="card info-card mb-4">

        <div class="card-body">

            <h5>
                <i class="bi bi-clipboard-data-fill"></i>
                Manajer PDAM
            </h5>

            <p class="mb-0">
                Kelola data pengguna dan pantau laporan pendapatan perusahaan.
            </p>

        </div>

    </div>

    <div class="row g-3">

        <!-- Laporan Pendapatan -->

        <div class="col-md-4 col-6">

            <a href="laporan_pendapatan.php" class="text-decoration-none">

                <div class="card card-menu">

                    <div class="card-body text-center">

                        <div class="icon-box bg-green mb-3">

                            <i class="bi bi-bar-chart-fill"></i>

                        </div>

                        <h6 class="text-dark">
                            Laporan Pendapatan
                        </h6>

                        <small class="text-muted">
                            Lihat laporan
                        </small>

                    </div>

                </div>

            </a>

        </div>

        <!-- Cetak Laporan -->

<div class="col-md-4 col-6">

    <a href="laporan_pendapatan.php" class="text-decoration-none">

        <div class="card card-menu">

            <div class="card-body text-center">

                <div class="icon-box bg-danger mb-3">

                    <i class="bi bi-printer-fill"></i>

                </div>

                <h6 class="text-dark">
                    Cetak Laporan
                </h6>

                <small class="text-muted">
                    Buka halaman cetak
                </small>

            </div>

        </div>

    </a>

</div>

        <!-- Tambah Pengguna -->

        <div class="col-md-4 col-6">

            <a href="tambah_pengguna.php" class="text-decoration-none">

                <div class="card card-menu">

                    <div class="card-body text-center">

                        <div class="icon-box bg-orange mb-3">

                            <i class="bi bi-person-plus-fill"></i>

                        </div>

                        <h6 class="text-dark">
                            Tambah Pengguna
                        </h6>

                        <small class="text-muted">
                            Input pengguna baru
                        </small>

                    </div>

                </div>

            </a>

        </div>

        <!-- Data Pengguna -->

        <div class="col-md-4 col-6">

            <a href="data_pengguna.php" class="text-decoration-none">

                <div class="card card-menu">

                    <div class="card-body text-center">

                        <div class="icon-box bg-purple mb-3">

                            <i class="bi bi-people-fill"></i>

                        </div>

                        <h6 class="text-dark">
                            Data Pengguna
                        </h6>

                        <small class="text-muted">
                            Kelola pengguna
                        </small>

                    </div>

                </div>

            </a>

        </div>

        <!-- Profil -->

        <div class="col-md-4 col-6">

            <a href="profil_manajer.php" class="text-decoration-none">

                <div class="card card-menu">

                    <div class="card-body text-center">

                        <div class="icon-box bg-blue mb-3">

                            <i class="bi bi-person-circle"></i>

                        </div>

                        <h6 class="text-dark">
                            Profil
                        </h6>

                        <small class="text-muted">
                            Informasi akun
                        </small>

                    </div>

                </div>

            </a>

        </div>

        <!-- Logout -->

        <div class="col-md-4 col-6">

            <a href="logout.php" class="text-decoration-none">

                <div class="card card-menu">

                    <div class="card-body text-center">

                        <div class="icon-box bg-danger mb-3">

                            <i class="bi bi-box-arrow-right"></i>

                        </div>

                        <h6 class="text-dark">
                            Logout
                        </h6>

                        <small class="text-muted">
                            Keluar sistem
                        </small>

                    </div>

                </div>

            </a>

        </div>

    </div>

</div>

<?php include 'navbar_manajer.php'; ?>

</body>
</html>
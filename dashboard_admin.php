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

<title>Dashboard Admin PDAM</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
    padding-bottom:30px;
}

.header{
    background:linear-gradient(135deg,#0d6efd,#198754);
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
    background:linear-gradient(135deg,#198754,#20c997);
}

.card-menu{
    border:none;
    border-radius:20px;
    box-shadow:0 4px 15px rgba(0,0,0,.08);
    transition:0.3s;
}

.card-menu:hover{
    transform:translateY(-5px);
}

.icon-box{
    width:70px;
    height:70px;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
    margin:auto;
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

.menu-title{
    font-weight:600;
}

</style>

</head>
<body>

<div class="header">

    <h3>
        <i class="bi bi-droplet-fill"></i>
        Dashboard Admin PDAM
    </h3>

    <p class="mb-0">
        Selamat datang,
        <b><?= htmlspecialchars($nama_pengguna); ?></b>
    </p>

</div>

<div class="container mt-4">

    <div class="card info-card mb-4">

        <div class="card-body">

            <h5>
                <i class="bi bi-person-workspace"></i>
                Administrator Sistem
            </h5>

            <p class="mb-0">
                Kelola sistem PDAM dan lakukan pengolahan data pelanggan serta tagihan.
            </p>

        </div>

    </div>

    <div class="row g-3">

        <!-- HITUNG TAGIHAN -->
        <div class="col-md-6 col-6">

            <a href="hitung_tagihan.php" class="text-decoration-none">

                <div class="card card-menu">

                    <div class="card-body text-center">

                        <div class="icon-box bg-green mb-3">
                            <i class="bi bi-calculator-fill"></i>
                        </div>

                        <h6 class="text-dark menu-title">
                            Hitung Tagihan
                        </h6>

                        <small class="text-muted">
                            Proses tagihan air
                        </small>

                    </div>

                </div>

            </a>

        </div>

        <!-- TAMBAH PELANGGAN -->
        <div class="col-md-6 col-6">

            <a href="tambah_pelanggan.php" class="text-decoration-none">

                <div class="card card-menu">

                    <div class="card-body text-center">

                        <div class="icon-box bg-orange mb-3">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>

                        <h6 class="text-dark menu-title">
                            Tambah Pelanggan
                        </h6>

                        <small class="text-muted">
                            Input pelanggan baru
                        </small>

                    </div>

                </div>

            </a>

        </div>

        <!-- PROFIL ADMIN -->
        <div class="col-md-6 col-6">

            <a href="profil_admin.php" class="text-decoration-none">

                <div class="card card-menu">

                    <div class="card-body text-center">

                        <div class="icon-box bg-blue mb-3">
                            <i class="bi bi-person-circle"></i>
                        </div>

                        <h6 class="text-dark menu-title">
                            Profil Admin
                        </h6>

                        <small class="text-muted">
                            Informasi akun
                        </small>

                    </div>

                </div>

            </a>

        </div>

        <!-- KELUAR -->
        <div class="col-md-6 col-6">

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

                        <small class="text-muted">
                            Logout aplikasi
                        </small>

                    </div>

                </div>

            </a>

        </div>

    </div>

</div>

<?php include 'navbar_admin.php'; ?>

</body>
</html>
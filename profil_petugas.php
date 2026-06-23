<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn,"
    SELECT *
    FROM pengguna
    WHERE id = '$user_id'
");

$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Profil Pengguna</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    padding-bottom:100px;
}

.profile-header{
    background:linear-gradient(135deg,#0d6efd,#198754);
    color:white;
    text-align:center;
    padding:40px 20px;
    border-radius:0 0 30px 30px;
}

.profile-photo{
    width:120px;
    height:120px;
    border-radius:50%;
    background:white;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
    font-size:60px;
    color:#0d6efd;
    border:5px solid rgba(255,255,255,.4);
}

.card{
    border:none;
    border-radius:20px;
}

.info-label{
    color:#6c757d;
    font-size:13px;
}

.info-value{
    font-size:16px;
    font-weight:600;
}

</style>

</head>
<body>

<div class="profile-header">

    <div class="profile-photo">

        <i class="bi bi-person-fill"></i>

    </div>

    <h3 class="mt-3">
        <?= htmlspecialchars($user['nama_lengkap']); ?>
    </h3>

    <p class="mb-0">
        <?= ucfirst($user['role']); ?>
    </p>

</div>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-body p-4">

            <h5 class="mb-4">

                <i class="bi bi-person-vcard-fill"></i>
                Informasi Pengguna

            </h5>

            <div class="mb-3">

                <div class="info-label">
                    Nama Lengkap
                </div>

                <div class="info-value">
                    <?= htmlspecialchars($user['nama_lengkap']); ?>
                </div>

            </div>

            <hr>

            <div class="mb-3">

                <div class="info-label">
                    Username
                </div>

                <div class="info-value">
                    <?= htmlspecialchars($user['nama_pengguna']); ?>
                </div>

            </div>

            <hr>

            <div class="mb-3">

                <div class="info-label">
                    Role
                </div>

                <div class="info-value">
                    <?= ucfirst($user['role']); ?>
                </div>

            </div>

            <?php if(isset($user['status'])){ ?>

            <hr>

            <div class="mb-3">

                <div class="info-label">
                    Status Akun
                </div>

                <div class="info-value">

                    <?php if($user['status'] == 'aktif'){ ?>

                        <span class="badge bg-success">
                            Aktif
                        </span>

                    <?php }else{ ?>

                        <span class="badge bg-danger">
                            Nonaktif
                        </span>

                    <?php } ?>

                </div>

            </div>

            <?php } ?>

            <hr>

            <div class="d-grid">

                <a href="logout.php"
                   class="btn btn-danger">

                    <i class="bi bi-box-arrow-right"></i>

                    Logout

                </a>

            </div>

        </div>

    </div>

</div>

<?php include 'navbar_petugas.php'; ?>

</body>
</html>
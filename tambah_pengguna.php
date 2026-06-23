<?php
session_start();
include "koneksi.php";

$pesan = "";
$error = "";

if(isset($_POST['simpan'])){
    $nama_lengkap = isset($_POST['nama_lengkap'])
    ? trim($_POST['nama_lengkap'])
    : '';
    $nama_pengguna = trim($_POST['nama_pengguna']);
    $password      = $_POST['password'];
    $konfirmasi    = $_POST['konfirmasi'];
    $role          = $_POST['role'];

    if($password != $konfirmasi){

        $error = "Konfirmasi password tidak sesuai!";

    }else{

        $cek = mysqli_query($conn,"
            SELECT id
            FROM pengguna
            WHERE nama_pengguna='$nama_pengguna'
        ");

        if(mysqli_num_rows($cek) > 0){

            $error = "Nama Pengguna sudah digunakan!";

        }else{

            $password_simpan = $password;

            $simpan = mysqli_query($conn,"
                INSERT INTO pengguna(
                    nama_lengkap,
                    nama_pengguna,
                    password,
                    role
                )
                VALUES(
                    '$nama_lengkap',
                    '$nama_pengguna',
                    '$password_simpan',
                    '$role'
                )
            ");

            if($simpan){

                $pesan = "Pengguna berhasil ditambahkan.";

            }else{

                $error = mysqli_error($conn);

            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Pengguna</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.card-form{
    border:none;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.header{
    background:linear-gradient(135deg,#0d6efd,#20c997);
    color:white;
    padding:25px;
    border-radius:20px 20px 0 0;
}

</style>

</head>
<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card card-form">

                <div class="header">

                    <h3 class="mb-0">

                        <i class="bi bi-person-plus-fill"></i>

                        Tambah Pengguna

                    </h3>

                </div>

                <div class="card-body p-4">

                    <?php if($pesan != ""){ ?>

                    <div class="alert alert-success">

                        <?= $pesan ?>

                    </div>

                    <?php } ?>

                    <?php if($error != ""){ ?>

                    <div class="alert alert-danger">

                        <?= $error ?>

                    </div>

                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="nama_lengkap"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Nama Pengguna
                            </label>

                            <input
                                type="text"
                                name="nama_pengguna"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Konfirmasi Password
                            </label>

                            <input
                                type="password"
                                name="konfirmasi"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Role Pengguna
                            </label>

                            <select
                                name="role"
                                class="form-select"
                                required>

                                <option value="">
                                    -- Pilih Role --
                                </option>

                                <option value="Admin">
                                    Admin
                                </option>

                                <option value="petugas_meter">
                                    Petugas Meter
                                </option>

                                <option value="pimpinan">
                                    Manajer
                                </option>

                            </select>

                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="dashboard_manajer.php"
                               class="btn btn-secondary">

                                <i class="bi bi-arrow-left"></i>
                                Kembali

                            </a>

                            <button
                                type="submit"
                                name="simpan"
                                class="btn btn-success">

                                <i class="bi bi-save-fill"></i>
                                Simpan Pengguna

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
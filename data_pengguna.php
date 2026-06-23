<?php
session_start();
include "koneksi.php";

$cari = isset($_GET['cari']) ? $_GET['cari'] : '';

$query = mysqli_query($conn,"
    SELECT *
    FROM pengguna
    WHERE nama_pengguna LIKE '%$cari%'
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Data Pengguna</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.card-custom{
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

.table th{
    vertical-align:middle;
}

.table td{
    vertical-align:middle;
}

</style>

</head>
<body>

<div class="container mt-4">

    <div class="card card-custom">

        <div class="header">

            <h3 class="mb-0">

                <i class="bi bi-people-fill"></i>

                Data Pengguna

            </h3>

        </div>

        <div class="card-body">

            <div class="row mb-3">

                <div class="col-md-8">

                    <form method="GET">

                        <div class="input-group">

                            <input
                                type="text"
                                name="cari"
                                class="form-control"
                                placeholder="Cari nama pengguna..."
                                value="<?= htmlspecialchars($cari) ?>">

                            <button
                                type="submit"
                                class="btn btn-primary">

                                <i class="bi bi-search"></i>

                                Cari

                            </button>

                        </div>

                    </form>

                </div>

                <div class="col-md-4 text-end">

                    <a href="tambah_pengguna.php"
                       class="btn btn-success">

                        <i class="bi bi-person-plus-fill"></i>

                        Tambah Pengguna

                    </a>

                </div>

            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-primary">

                        <tr>

                            <th width="60">No</th>

                            <th>Nama Pengguna</th>

                            <th>Password</th>

                            <th width="150">Role</th>

                            <th width="180">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php

                    $no = 1;

                    while($row = mysqli_fetch_assoc($query)){

                        $badge = "secondary";

                        if($row['role'] == 'Admin'){
                            $badge = "danger";
                        }

                        if($row['role'] == 'petugas_meter'){
                            $badge = "primary";
                        }

                        if($row['role'] == 'pimpinan'){
                            $badge = "success";
                        }

                    ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td>

                                <?= htmlspecialchars($row['nama_pengguna']) ?>

                            </td>

                            <td>

                                <?= htmlspecialchars($row['password']) ?>

                            </td>

                            <td>

                                <span class="badge bg-<?= $badge ?>">

                                    <?= htmlspecialchars($row['role']) ?>

                                </span>

                            </td>

                            <td>

                                <a href="edit_pengguna.php?id=<?= $row['id'] ?>"
                                   class="btn btn-warning btn-sm">

                                    <i class="bi bi-pencil-square"></i>

                                    Edit

                                </a>

                                <a href="hapus_pengguna.php?id=<?= $row['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')">

                                    <i class="bi bi-trash-fill"></i>

                                    Hapus

                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                    <?php

                    if(mysqli_num_rows($query)==0){
                    ?>

                        <tr>

                            <td colspan="5" class="text-center">

                                Data pengguna tidak ditemukan

                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

            <div class="mt-3">

                <a href="dashboard_pimpinan.php"
                   class="btn btn-secondary">

                    <i class="bi bi-arrow-left"></i>

                    Kembali

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>
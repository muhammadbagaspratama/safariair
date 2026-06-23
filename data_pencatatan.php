<?php
include 'koneksi.php';

$limit = 10;

$halaman = isset($_GET['halaman'])
    ? (int)$_GET['halaman']
    : 1;

if($halaman < 1){
    $halaman = 1;
}

$offset = ($halaman - 1) * $limit;

/*
|--------------------------------------------------------------------------
| HITUNG TOTAL DATA
|--------------------------------------------------------------------------
*/

$q_total = mysqli_query($conn,"
    SELECT COUNT(*) as total
    FROM pencatatan_meter
");

$total_data = mysqli_fetch_assoc($q_total)['total'];

$total_halaman = ceil($total_data / $limit);

/*
|--------------------------------------------------------------------------
| DATA PENCATATAN
|--------------------------------------------------------------------------
*/

$query = mysqli_query($conn,"
    SELECT
        pm.id_pencatatan,
        p.no_pelanggan,
        p.nama,
        pm.meter_lama,
        pm.meter_baru,
        pm.pemakaian,
        pm.tanggal_catat
    FROM pencatatan_meter pm
    JOIN pelanggan p
    ON pm.id_pelanggan = p.id_pelanggan
    ORDER BY pm.id_pencatatan DESC
    LIMIT $offset, $limit
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pencatatan Meter</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        body{
            background:#f4f6f9;
        }

        .card{
            border:none;
            border-radius:15px;
        }

        .card-header{
            background:linear-gradient(135deg,#0d6efd,#198754);
            color:white;
        }

        .table th{
            vertical-align:middle;
        }

        .table td{
            vertical-align:middle;
        }

        .badge-meter{
            font-size:14px;
            padding:8px 12px;
        }

    </style>

</head>

<body>

<div class="container mt-5">

    <div class="card shadow-lg">

        <div class="card-header p-4">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h3 class="mb-1">
                        <i class="fas fa-droplet"></i>
                        Data Pencatatan Meter Air
                    </h3>

                    <small>
                        Riwayat pencatatan meter pelanggan PDAM
                    </small>

                </div>

                <a href="pelanggan.php"
                   class="btn btn-light">

                    <i class="fas fa-plus"></i>
                    Pencatatan Baru

                </a>

            </div>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">

                        <tr>

                            <th width="60">No</th>
                            <th>No Pelanggan</th>
                            <th>Nama Pelanggan</th>
                            <th>Meter Lama</th>
                            <th>Meter Baru</th>
                            <th>Pemakaian</th>
                            <th>Tanggal Catat</th>
                            <th width="150">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php

                    $no = 1;

                    while($row = mysqli_fetch_assoc($query)){

                    ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td>
                                <?= $row['no_pelanggan']; ?>
                            </td>

                            <td>
                                <?= $row['nama']; ?>
                            </td>

                            <td>

                                <span class="badge bg-secondary badge-meter">

                                    <?= $row['meter_lama']; ?>

                                </span>

                            </td>

                            <td>

                                <span class="badge bg-primary badge-meter">

                                    <?= $row['meter_baru']; ?>

                                </span>

                            </td>

                            <td>

                                <span class="badge bg-success badge-meter">

                                    <?= $row['pemakaian']; ?> m³

                                </span>

                            </td>

                            <td>
    <?php
    if(!empty($row['tanggal_catat']) && $row['tanggal_catat'] != '0000-00-00 00:00:00'){
        echo date('d-m-Y H:i:s', strtotime($row['tanggal_catat']));
    }else{
        echo '-';
    }
    ?>
</td>

                            <td>

                                <a href="detail_pencatatan.php?id=<?= $row['id_pencatatan']; ?>"
                                   class="btn btn-info btn-sm">

                                    <i class="fas fa-eye"></i>

                                </a>

                                <a href="hapus_pencatatan.php?id=<?= $row['id_pencatatan']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')">

                                    <i class="fas fa-trash"></i>

                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>
<nav class="mt-4">

    <ul class="pagination justify-content-center">

        <?php if($halaman > 1){ ?>

            <li class="page-item">

                <a class="page-link"
                   href="?halaman=<?= $halaman - 1 ?>">

                    Previous

                </a>

            </li>

        <?php } ?>

        <?php for($i = 1; $i <= $total_halaman; $i++){ ?>

            <li class="page-item <?= ($i == $halaman) ? 'active' : ''; ?>">

                <a class="page-link"
                   href="?halaman=<?= $i ?>">

                    <?= $i ?>

                </a>

            </li>

        <?php } ?>

        <?php if($halaman < $total_halaman){ ?>

            <li class="page-item">

                <a class="page-link"
                   href="?halaman=<?= $halaman + 1 ?>">

                    Next

                </a>

            </li>

        <?php } ?>

    </ul>

</nav>
            </div>

        </div>

    </div>

</div>

</body>
</html>
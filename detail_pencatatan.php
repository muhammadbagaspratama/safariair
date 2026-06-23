<?php
include 'koneksi.php';

if(!isset($_GET['id'])){
    die("ID pencatatan tidak ditemukan.");
}

$id = intval($_GET['id']);

$query = mysqli_query($conn,"
    SELECT
        pm.*,
        p.no_pelanggan,
        p.nama,
        p.alamat
    FROM pencatatan_meter pm
    JOIN pelanggan p
    ON pm.id_pelanggan = p.id_pelanggan
    WHERE pm.id_pencatatan = '$id'
");

$data = mysqli_fetch_assoc($query);

if(!$data){
    die("Data pencatatan tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pencatatan Meter</title>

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

        .header-card{
            background:linear-gradient(135deg,#0d6efd,#198754);
            color:white;
        }

        .info-box{
            background:#f8f9fa;
            border-left:5px solid #0d6efd;
            border-radius:10px;
            padding:15px;
            margin-bottom:15px;
        }

        .label{
            font-size:13px;
            color:#6c757d;
        }

        .value{
            font-size:16px;
            font-weight:bold;
        }

        .meter-card{
            border-radius:12px;
            text-align:center;
            padding:20px;
            color:white;
        }

    </style>

</head>
<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-lg-10">

            <div class="card shadow-lg">

                <div class="card-header header-card p-4">

                    <h3 class="mb-1">
                        <i class="fas fa-file-lines"></i>
                        Detail Pencatatan Meter Air
                    </h3>

                    <small>
                        Informasi lengkap hasil pencatatan meter pelanggan
                    </small>

                </div>

                <div class="card-body p-4">

                    <h5 class="text-primary mb-3">
                        <i class="fas fa-user"></i>
                        Data Pelanggan
                    </h5>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="info-box">

                                <div class="label">
                                    Nomor Pelanggan
                                </div>

                                <div class="value">
                                    <?= $data['no_pelanggan']; ?>
                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="info-box">

                                <div class="label">
                                    Nama Pelanggan
                                </div>

                                <div class="value">
                                    <?= $data['nama']; ?>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="info-box">

                        <div class="label">
                            Alamat
                        </div>

                        <div class="value">
                            <?= $data['alamat']; ?>
                        </div>

                    </div>

                    <hr>

                    <h5 class="text-success mb-3">
                        <i class="fas fa-droplet"></i>
                        Informasi Meter Air
                    </h5>

                    <div class="row">

                        <div class="col-md-4">

                            <div class="meter-card bg-secondary">

                                <h6>Meter Sebelumnya</h6>

                                <h2>
                                    <?= $data['meter_lama']; ?>
                                </h2>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="meter-card bg-primary">

                                <h6>Meter Saat Ini</h6>

                                <h2>
                                    <?= $data['meter_baru']; ?>
                                </h2>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="meter-card bg-success">

                                <h6>Pemakaian Air</h6>

                                <h2>
                                    <?= $data['pemakaian']; ?> m³
                                </h2>

                            </div>

                        </div>

                    </div>

                    <hr>

                    <div class="row mt-4">

                        <div class="col-md-6">

                            <div class="info-box">

                                <div class="label">
                                    Tanggal Pencatatan
                                </div>

                                <td>
    <?php
    if(!empty($row['tanggal_catat']) && $row['tanggal_catat'] != '0000-00-00 00:00:00'){
        echo date('d-m-Y H:i:s', strtotime($row['tanggal_catat']));
    }else{
        echo '-';
    }
    ?>
</td>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="info-box">

                                <div class="label">
                                    ID Pencatatan
                                </div>

                                <div class="value">

                                    #<?= $data['id_pencatatan']; ?>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="mt-4">

                        <a href="data_pencatatan.php"
                           class="btn btn-secondary">

                            <i class="fas fa-arrow-left"></i>
                            Kembali

                        </a>

                        <button
                            onclick="window.print()"
                            class="btn btn-success">

                            <i class="fas fa-print"></i>
                            Cetak

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
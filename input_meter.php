<?php
include 'koneksi.php';

if(!isset($_GET['id'])){
    die("Data pelanggan tidak ditemukan.");
}

$id = intval($_GET['id']);

$query = mysqli_query($conn,"
    SELECT *
    FROM pelanggan
    WHERE id_pelanggan = '$id'
");

$pelanggan = mysqli_fetch_assoc($query);

if(!$pelanggan){
    die("Pelanggan tidak ditemukan.");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencatatan Meter Air</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        body{
            background: #f4f6f9;
        }

        .header-card{
            background: linear-gradient(135deg,#0d6efd,#198754);
            color:white;
            border-radius:15px 15px 0 0;
        }

        .main-card{
            border:none;
            border-radius:15px;
            overflow:hidden;
        }

        .info-box{
            background:#f8f9fa;
            border-left:5px solid #0d6efd;
            border-radius:10px;
            padding:15px;
            margin-bottom:15px;
        }

        .info-label{
            font-size:13px;
            color:#6c757d;
            margin-bottom:3px;
        }

        .info-value{
            font-size:16px;
            font-weight:600;
        }

        .meter-lama{
            background:#e9f7ef;
            border:2px solid #198754;
            font-size:22px;
            font-weight:bold;
            text-align:center;
            color:#198754;
        }

        .meter-baru{
            font-size:22px;
            font-weight:bold;
            text-align:center;
        }

        .btn-simpan{
            min-width:180px;
        }

    </style>
</head>
<body>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-9">

            <div class="card shadow-lg main-card">

                <div class="card-header header-card py-4">

                    <h3 class="mb-1">
                        <i class="fas fa-gauge-high"></i>
                        Pencatatan Meter Air
                    </h3>

                    <small>
                        Input angka meter pelanggan bulan berjalan
                    </small>

                </div>

                <div class="card-body p-4">

                    <!-- Informasi Pelanggan -->

                    <h5 class="mb-3 text-primary">
                        <i class="fas fa-user"></i>
                        Informasi Pelanggan
                    </h5>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="info-box">

                                <div class="info-label">
                                    Nomor Pelanggan
                                </div>

                                <div class="info-value">
                                    <?= $pelanggan['no_pelanggan']; ?>
                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="info-box">

                                <div class="info-label">
                                    Nama Pelanggan
                                </div>

                                <div class="info-value">
                                    <?= $pelanggan['nama']; ?>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="info-box">

                        <div class="info-label">
                            Alamat Pelanggan
                        </div>

                        <div class="info-value">
                            <?= $pelanggan['alamat']; ?>
                        </div>

                    </div>

                    <hr class="my-4">

                    <!-- Form Meter -->

                    <form action="simpan_meter.php" method="POST">

                        <input
                            type="hidden"
                            name="id_pelanggan"
                            value="<?= $pelanggan['id_pelanggan']; ?>"
                        >

                        <h5 class="mb-3 text-success">
                            <i class="fas fa-droplet"></i>
                            Data Meter Air
                        </h5>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-bold">

                                    Meter Bulan Sebelumnya

                                </label>

                                <input
                                    type="number"
                                    class="form-control meter-lama"
                                    value="<?= $pelanggan['meter_bulan_lalu']; ?>"
                                    readonly
                                >

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-bold">

                                    Meter Bulan Saat Ini

                                </label>

                                <input
                                    type="number"
                                    name="meter_saat_ini"
                                    class="form-control meter-baru"
                                    placeholder="Masukkan angka meter"
                                    required
                                >

                            </div>

                        </div>

                        <div class="alert alert-info mt-3">

                            <i class="fas fa-circle-info"></i>

                            Pastikan angka meter saat ini lebih besar atau
                            sama dengan angka meter bulan sebelumnya.

                        </div>

                        <div class="d-flex gap-2 mt-4">

                            <button
                                type="submit"
                                class="btn btn-success btn-simpan">

                                <i class="fas fa-save"></i>
                                Simpan Pencatatan

                            </button>

                            <a href="pelanggan.php"
                               class="btn btn-secondary">

                                <i class="fas fa-arrow-left"></i>
                                Kembali

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
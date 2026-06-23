<?php
include 'koneksi.php';

$data_pelanggan = null;

if(isset($_POST['cari'])){

    $no_pelanggan = mysqli_real_escape_string(
        $conn,
        $_POST['no_pelanggan']
    );

    $query = mysqli_query($conn,"
        SELECT *
        FROM pelanggan
        WHERE no_pelanggan='$no_pelanggan'
    ");

    $data_pelanggan = mysqli_fetch_assoc($query);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Hitung Tagihan Air</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f4f6f9;
    padding-bottom:150px;
}

.card{
    border:none;
    border-radius:20px;
}

.header-card{
    background:linear-gradient(135deg,#0d6efd,#198754);
    color:white;
}

.info-box{
    background:#f8f9fa;
    border-left:5px solid #0d6efd;
    padding:15px;
    border-radius:10px;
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

</style>

</head>

<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow-lg">

                <div class="card-header header-card p-4">

                    <h3>
                        <i class="fas fa-calculator"></i>
                        Perhitungan Tagihan Air
                    </h3>

                    <small>
                        Cari pelanggan berdasarkan nomor pelanggan
                    </small>

                </div>

                <div class="card-body">

                    <form method="POST">

                        <div class="row">

                            <div class="col-md-9">

                                <input
                                    type="text"
                                    name="no_pelanggan"
                                    class="form-control"
                                    placeholder="Masukkan Nomor Pelanggan"
                                    required
                                >

                            </div>

                            <div class="col-md-3">

                                <button
                                    type="submit"
                                    name="cari"
                                    class="btn btn-primary w-100">

                                    <i class="fas fa-search"></i>
                                    Cari

                                </button>

                            </div>

                        </div>

                    </form>

                    <hr>

                    <?php if($data_pelanggan){ ?>

                        <h5 class="text-success mb-3">

                            <i class="fas fa-user"></i>
                            Data Pelanggan

                        </h5>

                        <div class="info-box">

                            <div class="label">
                                Nomor Pelanggan
                            </div>

                            <div class="value">
                                <?= $data_pelanggan['no_pelanggan']; ?>
                            </div>

                        </div>

                        <div class="info-box">

                            <div class="label">
                                Nama Pelanggan
                            </div>

                            <div class="value">
                                <?= $data_pelanggan['nama']; ?>
                            </div>

                        </div>

                        <div class="info-box">

                            <div class="label">
                                Alamat
                            </div>

                            <div class="value">
                                <?= $data_pelanggan['alamat']; ?>
                            </div>

                        </div>

                        <?php

                        $id_pelanggan =
                        $data_pelanggan['id_pelanggan'];

                        $meter = mysqli_query($conn,"
                            SELECT *
                            FROM pencatatan_meter
                            WHERE id_pelanggan='$id_pelanggan'
                            ORDER BY id_pencatatan DESC
                            LIMIT 1
                        ");

                        $data_meter =
                        mysqli_fetch_assoc($meter);

                        if($data_meter){

                        ?>

                        <div class="row mt-4">

                            <div class="col-md-4">

                                <div class="card bg-secondary text-white">

                                    <div class="card-body text-center">

                                        <h6>
                                            Meter Lama
                                        </h6>

                                        <h2>
                                            <?= $data_meter['meter_lama']; ?>
                                        </h2>

                                    </div>

                                </div>

                            </div>

                            <div class="col-md-4">

                                <div class="card bg-primary text-white">

                                    <div class="card-body text-center">

                                        <h6>
                                            Meter Baru
                                        </h6>

                                        <h2>
                                            <?= $data_meter['meter_baru']; ?>
                                        </h2>

                                    </div>

                                </div>

                            </div>

                            <div class="col-md-4">

                                <div class="card bg-success text-white">

                                    <div class="card-body text-center">

                                        <h6>
                                            Pemakaian
                                        </h6>

                                        <h2>
                                            <?= $data_meter['pemakaian']; ?>
                                            m³
                                        </h2>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- FORM HITUNG TAGIHAN -->

                        <div class="card mt-4 shadow">

                            <div class="card-header bg-primary text-white">

                                <h5 class="mb-0">

                                    <i class="fas fa-file-invoice-dollar"></i>

                                    Perhitungan Tagihan Air

                                </h5>

                            </div>

                            <div class="card-body">

                                <form action="proses_tagihan.php" method="POST">

                                    <input
                                        type="hidden"
                                        name="id_pelanggan"
                                        value="<?= $id_pelanggan; ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="pemakaian"
                                        value="<?= $data_meter['pemakaian']; ?>"
                                    >

                                    <div class="row">

                                        <div class="col-md-6 mb-3">

                                            <label class="form-label fw-bold">

                                                Tarif Air per m³

                                            </label>

                                            <div class="input-group">

                                                <span class="input-group-text">

                                                    Rp

                                                </span>

                                                <input
                                                    type="number"
                                                    name="tarif"
                                                    class="form-control"
                                                    value="5000"
                                                    required
                                                >

                                            </div>

                                        </div>

                                        <div class="col-md-6 mb-3">

                                            <label class="form-label fw-bold">

                                                Biaya Administrasi

                                            </label>

                                            <div class="input-group">

                                                <span class="input-group-text">

                                                    Rp

                                                </span>

                                                <input
                                                    type="number"
                                                    name="biaya_admin"
                                                    class="form-control"
                                                    value="5000"
                                                    required
                                                >

                                            </div>

                                        </div>

                                    </div>

                                    <div class="alert alert-info">

                                        <i class="fas fa-circle-info"></i>

                                        Pemakaian air pelanggan:

                                        <strong>

                                            <?= $data_meter['pemakaian']; ?> m³

                                        </strong>

                                    </div>

                                    <button
                                        type="submit"
                                        class="btn btn-success">

                                        <i class="fas fa-calculator"></i>

                                        Hitung Tagihan

                                    </button>

                                </form>

                            </div>

                        </div>

                        <?php } else { ?>

                            <div class="alert alert-warning mt-3">

                                Belum ada data pencatatan meter untuk pelanggan ini.

                            </div>

                        <?php } ?>

                    <?php } ?>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include 'navbar_admin.php'; ?>

</body>
</html>
<?php
include "koneksi.php";

/*
|--------------------------------------------------------------------------
| TOTAL PENDAPATAN
|--------------------------------------------------------------------------
*/

$q_total = mysqli_query($conn,"
    SELECT COALESCE(SUM(total_tagihan),0) as total
    FROM tagihan
    WHERE status='sudah dibayar'
");

$total = mysqli_fetch_assoc($q_total);


/*
|--------------------------------------------------------------------------
| PENDAPATAN BULAN INI
|--------------------------------------------------------------------------
*/

$q_bulan = mysqli_query($conn,"
    SELECT SUM(total_tagihan) as total
    FROM tagihan
    WHERE MONTH(tanggal_tagihan)=MONTH(CURDATE())
    AND YEAR(tanggal_tagihan)=YEAR(CURDATE())
    AND status='sudah dibayar'
");

$bulan = mysqli_fetch_assoc($q_bulan);

/*
|--------------------------------------------------------------------------
| TOTAL TRANSAKSI
|--------------------------------------------------------------------------
*/

$q_transaksi = mysqli_query($conn,"
    SELECT COUNT(*) as total
    FROM tagihan
    WHERE status='sudah dibayar'
");

$trx = mysqli_fetch_assoc($q_transaksi);

/*
|--------------------------------------------------------------------------
| TOTAL PELANGGAN MEMBAYAR
|--------------------------------------------------------------------------
*/

$q_pelanggan = mysqli_query($conn,"
    SELECT COUNT(DISTINCT id_pelanggan) as total
    FROM tagihan
    WHERE status='sudah dibayar'
");

$pelanggan = mysqli_fetch_assoc($q_pelanggan);

/*
|--------------------------------------------------------------------------
| DATA GRAFIK
|--------------------------------------------------------------------------
*/

$grafik = mysqli_query($conn,"
SELECT
MONTH(tanggal_tagihan) as bulan,
SUM(total_tagihan) as total
FROM tagihan
WHERE status='sudah dibayar'
AND YEAR(tanggal_tagihan)=YEAR(CURDATE())
GROUP BY MONTH(tanggal_tagihan)
");

$label = [];
$data = [];


$nama_bulan = [
    1=>'Januari',
    2=>'Februari',
    3=>'Maret',
    4=>'April',
    5=>'Mei',
    6=>'Juni',
    7=>'Juli',
    8=>'Agustus',
    9=>'September',
    10=>'Oktober',
    11=>'November',
    12=>'Desember'
];
while($g = mysqli_fetch_assoc($grafik)){

    $label[] = $nama_bulan[$g['bulan']];
    $data[] = $g['total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Laporan Pendapatan PDAM</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    background:#f5f7fb;
    padding-bottom:90px;
}

.card-dashboard{
    border:none;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.icon-box{
    width:60px;
    height:60px;
    border-radius:15px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:24px;
    color:white;
}

.header-print{
    display:none;
}

@media print{

    body{
        background:#fff !important;
        font-size:12px;
    }

    .btn-print{
        display:none !important;
    }

    .card-dashboard{
        border:1px solid #000;
        box-shadow:none !important;
        margin-bottom:15px;
    }

    .header-print{
        display:block;
        text-align:center;
        margin-bottom:15px;
    }

    .table{
        font-size:11px;
    }

    .table th,
    .table td{
        border:1px solid #000 !important;
        padding:6px !important;
    }

    canvas{
        max-height:250px !important;
    }

    .ttd{
        display:block !important;
    }

    @page{
        size:A4 landscape;
        margin:10mm;
    }

}

</style>

</head>
<body>

<div class="container mt-4">

    <!-- HEADER CETAK -->

    <div class="header-print">

    <h2 style="margin:0;">
        PERUMDA AIR MINUM
    </h2>

    <h4 style="margin:5px 0;">
        LAPORAN PENDAPATAN PDAM
    </h4>

    <p style="margin:0;">
        Periode Tahun <?= date('Y') ?>
    </p>

    <p style="margin:5px 0;">
        Dicetak Pada :
        <?= date('d-m-Y H:i') ?>
    </p>

    <hr style="border:2px solid #000;">

</div>

    <!-- JUDUL -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3>
            Laporan Pendapatan PDAM
        </h3>

        <button
            onclick="window.print()"
            class="btn btn-success btn-print">
            🖨 Cetak Laporan
        </button>

    </div>

    <!-- CARD -->

    <div class="row">

        <div class="col-md-3 mb-3">

            <div class="card card-dashboard">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small>Total Pendapatan</small>

                            <h4 class="fw-bold mt-2">
                                Rp <?= number_format($total['total'] ?? 0,0,',','.') ?>
                            </h4>

                        </div>

                        <div class="icon-box bg-success">
                            💰
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card card-dashboard">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small>Pendapatan Bulan Ini</small>

                            <h4 class="fw-bold mt-2">
                                Rp <?= number_format($bulan['total'] ?? 0,0,',','.') ?>
                            </h4>

                        </div>

                        <div class="icon-box bg-primary">
                            📈
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card card-dashboard">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small>Total Transaksi</small>

                            <h4 class="fw-bold mt-2">
                                <?= $trx['total'] ?>
                            </h4>

                        </div>

                        <div class="icon-box bg-warning">
                            📄
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card card-dashboard">

                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small>Pelanggan Membayar</small>

                            <h4 class="fw-bold mt-2">
                                <?= $pelanggan['total'] ?>
                            </h4>

                        </div>

                        <div class="icon-box bg-danger">
                            👤
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
<div class="card card-dashboard mt-3">

    <div class="card-body text-center">

        <h5>Total Pendapatan Keseluruhan</h5>

        <h2 class="fw-bold text-success">

            Rp <?= number_format($total['total'],0,',','.') ?>

        </h2>

    </div>

</div>
    <!-- GRAFIK -->

    <div class="card card-dashboard mt-3">

        <div class="card-header bg-white">

            <strong>Grafik Pendapatan Tahunan</strong>

        </div>

        <div class="card-body">

            <canvas id="grafikPendapatan"></canvas>

        </div>

    </div>

    <!-- TABEL -->

    <div class="card card-dashboard mt-4">

        <div class="card-header bg-white">

            <strong>Detail Pendapatan</strong>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-primary">

                        <tr>
                            <th>No</th>
                            <th>Bulan</th>
                            <th>Tahun</th>
                            <th>Tanggal Bayar</th>
                            <th>Total Bayar</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php

                    $no = 1;

                    $detail = mysqli_query($conn,"
    SELECT *
    FROM tagihan
    WHERE status='sudah dibayar'
    ORDER BY tanggal_tagihan DESC
");

                    while($d = mysqli_fetch_assoc($detail)){
                    ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td><?= date('F', strtotime($d['tanggal_tagihan'])) ?></td>

                            <td><?= date('Y', strtotime($d['tanggal_tagihan'])) ?></td>

                            <td><?= date('d-m-Y', strtotime($d['tanggal_tagihan'])) ?></td>

                            <td>
                                Rp <?= number_format($d['total_tagihan'],0,',','.') ?>
                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                    <tfoot>

                        <tr>

                            <th colspan="4" class="text-end">
                                Total Pendapatan
                            </th>

                            <th>
                                Rp <?= number_format($total['total'] ?? 0,0,',','.') ?>
                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>

    </div>

</div>

<script>

new Chart(
    document.getElementById('grafikPendapatan'),
    {
        type:'line',

        data:{
            labels:<?= json_encode($label) ?>,

            datasets:[{
                label:'Pendapatan',

                data:<?= json_encode($data) ?>,

                fill:true,

                tension:0.4,

                borderWidth:3
            }]
        },

        options:{
            responsive:true,

            plugins:{
                legend:{
                    display:true
                }
            }
        }
    }
);

</script>
<div class="ttd mt-5" style="display:none;">

    <div style="width:300px; float:right; text-align:center;">

        <p>
            <?= date('d F Y') ?>
        </p>

        <p>
            Mengetahui,
        </p>

        <p>
            Manajer PDAM
        </p>

        <br><br><br>

        <p>
            <b>
                ______________________
            </b>
        </p>

    </div>

    <div style="clear:both;"></div>

</div>
<?php include 'navbar_manajer.php'; ?>

</body>
</html>
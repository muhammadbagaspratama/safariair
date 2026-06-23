<?php
include 'koneksi.php';

$id_pelanggan  = $_POST['id_pelanggan'];
$pemakaian     = $_POST['pemakaian'];
$tarif         = $_POST['tarif'];
$biaya_admin   = $_POST['biaya_admin'];
$total_tagihan = $_POST['total_tagihan'];

mysqli_query($conn,"
INSERT INTO tagihan
(
    id_pelanggan,
    pemakaian,
    tarif_per_m3,
    biaya_administrasi,
    total_tagihan,
    status
)
VALUES
(
    '$id_pelanggan',
    '$pemakaian',
    '$tarif',
    '$biaya_admin',
    '$total_tagihan',
    'Sudah Dibayar'
)
");

$id_tagihan = mysqli_insert_id($conn);

$data = mysqli_query($conn,"
SELECT *
FROM pelanggan
WHERE id_pelanggan='$id_pelanggan'
");

$pelanggan = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>

<title>Struk Pembayaran</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white">

            <h4>Struk Pembayaran PDAM</h4>

        </div>

        <div class="card-body">

            <h5 class="text-success">
                ✓ Tagihan Sudah Dibayar
            </h5>

            <hr>

            <table class="table">

                <tr>
                    <th>No Struk</th>
                    <td><?= $id_tagihan; ?></td>
                </tr>

                <tr>
                    <th>No Pelanggan</th>
                    <td><?= $pelanggan['no_pelanggan']; ?></td>
                </tr>

                <tr>
                    <th>Nama Pelanggan</th>
                    <td><?= $pelanggan['nama']; ?></td>
                </tr>

                <tr>
                    <th>Pemakaian</th>
                    <td><?= $pemakaian; ?> m³</td>
                </tr>

                <tr>
                    <th>Total Dibayar</th>
                    <td>

                        <strong>

                        Rp <?= number_format($total_tagihan,0,',','.'); ?>

                        </strong>

                    </td>
                </tr>

                <tr>
                    <th>Tanggal</th>
                    <td><?= date('d-m-Y H:i:s'); ?></td>
                </tr>

            </table>

            <button
                onclick="window.print()"
                class="btn btn-success">

                Cetak Struk

            </button>

            <a href="dashboard_admin.php"
               class="btn btn-secondary">

               Kembali

            </a>

        </div>

    </div>

</div>

</body>
</html>
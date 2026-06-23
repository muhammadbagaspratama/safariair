<?php
include 'koneksi.php';

$id_pelanggan = $_POST['id_pelanggan'];
$pemakaian    = $_POST['pemakaian'];
$tarif        = $_POST['tarif'];
$biaya_admin  = $_POST['biaya_admin'];

$total_air = $pemakaian * $tarif;
$total_tagihan = $total_air + $biaya_admin;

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

<title>Rincian Tagihan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white">

            <h4>Rincian Tagihan Air</h4>

        </div>

        <div class="card-body">

            <table class="table">

                <tr>
                    <th>No Pelanggan</th>
                    <td><?= $pelanggan['no_pelanggan']; ?></td>
                </tr>

                <tr>
                    <th>Nama Pelanggan</th>
                    <td><?= $pelanggan['nama']; ?></td>
                </tr>

                <tr>
                    <th>Pemakaian Air</th>
                    <td><?= $pemakaian; ?> m³</td>
                </tr>

                <tr>
                    <th>Tarif per m³</th>
                    <td>Rp <?= number_format($tarif,0,',','.'); ?></td>
                </tr>

                <tr>
                    <th>Biaya Administrasi</th>
                    <td>Rp <?= number_format($biaya_admin,0,',','.'); ?></td>
                </tr>

                <tr class="table-success">

                    <th>Total Tagihan</th>

                    <td>

                        <strong>

                        Rp <?= number_format($total_tagihan,0,',','.'); ?>

                        </strong>

                    </td>

                </tr>

            </table>

            <form action="bayar_tagihan.php" method="POST">

                <input type="hidden" name="id_pelanggan" value="<?= $id_pelanggan; ?>">
                <input type="hidden" name="pemakaian" value="<?= $pemakaian; ?>">
                <input type="hidden" name="tarif" value="<?= $tarif; ?>">
                <input type="hidden" name="biaya_admin" value="<?= $biaya_admin; ?>">
                <input type="hidden" name="total_tagihan" value="<?= $total_tagihan; ?>">

                <button class="btn btn-primary">

                    Bayar Tagihan

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>
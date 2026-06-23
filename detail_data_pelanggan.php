<?php
include "koneksi.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = mysqli_query($conn,"
SELECT
    id_pelanggan,
    no_pelanggan,
    nama,
    alamat,
    telepon,
    meter_bulan_lalu
FROM pelanggan
WHERE id_pelanggan = '$id'
");

$data = mysqli_fetch_assoc($query);

if(!$data){
    die("Data pelanggan tidak ditemukan");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Detail Data Pelanggan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
    background:#f4f6f9;
}

.card{
    border:none;
    border-radius:15px;
}

.card-header{
    border-radius:15px 15px 0 0 !important;
}

.form-control{
    background:#f8f9fa;
}

.label-icon{
    width:30px;
    text-align:center;
}

</style>

</head>

<body>

<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">
<i class="fas fa-user"></i>
Detail Data Pelanggan
</h4>

</div>

<div class="card-body">

<div class="mb-3">

<label class="form-label fw-bold">
<i class="fas fa-id-card label-icon"></i>
Nomor Pelanggan
</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($data['no_pelanggan']); ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label fw-bold">
<i class="fas fa-user label-icon"></i>
Nama Pelanggan
</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($data['nama']); ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label fw-bold">
<i class="fas fa-map-marker-alt label-icon"></i>
Alamat
</label>

<textarea
class="form-control"
rows="3"
readonly><?= htmlspecialchars($data['alamat']); ?></textarea>

</div>

<div class="mb-3">

<label class="form-label fw-bold">
<i class="fas fa-phone label-icon"></i>
Nomor HP
</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($data['telepon']); ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label fw-bold">
<i class="fas fa-gauge-high label-icon"></i>
Meter Sebelumnya
</label>

<input
type="text"
class="form-control"
value="<?= number_format($data['meter_bulan_lalu']); ?>"
readonly>

</div>

<hr>

<div class="d-flex gap-2">

<a href="pelanggan_admin.php"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>
Kembali

</a>

</div>

</div>

</div>

</div>

</div>

</div>

</body>
</html>
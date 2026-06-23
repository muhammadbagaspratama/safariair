<?php
include "koneksi.php";

$cari = isset($_GET['cari']) ? mysqli_real_escape_string($conn,$_GET['cari']) : "";

$limit = 10;

$halaman = isset($_GET['halaman'])
    ? (int)$_GET['halaman']
    : 1;

if($halaman < 1){
    $halaman = 1;
}

$offset = ($halaman - 1) * $limit;

$sql_count = "
SELECT COUNT(*) as total
FROM pelanggan
";

if($cari != ""){

    $sql_count .= "
    WHERE no_pelanggan LIKE '%$cari%'
    OR nama LIKE '%$cari%'
    OR alamat LIKE '%$cari%'
    ";
}

$q_count = mysqli_query($conn,$sql_count);
$total_data = mysqli_fetch_assoc($q_count)['total'];
$total_halaman = ceil($total_data / $limit);

$sql = "
SELECT
    pelanggan.*,

    COALESCE(
        (
            SELECT pm.meter_baru
            FROM pencatatan_meter pm
            WHERE pm.id_pelanggan = pelanggan.id_pelanggan
            ORDER BY pm.id_pencatatan DESC
            LIMIT 1
        ),
        0
    ) AS meter_sebelumnya,

    COALESCE(tagihan.status,'Belum Lunas') AS status_bayar

FROM pelanggan

LEFT JOIN tagihan
ON pelanggan.id_pelanggan = tagihan.id_pelanggan
";

if($cari != ""){

    $sql .= "
    WHERE pelanggan.no_pelanggan LIKE '%$cari%'
    OR pelanggan.nama LIKE '%$cari%'
    OR pelanggan.alamat LIKE '%$cari%'
    ";
}

$sql .= "
ORDER BY pelanggan.nama ASC
LIMIT $offset,$limit
";

$query = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Data Pelanggan</title>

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

.table th{
    vertical-align:middle;
    text-align:center;
}

.table td{
    vertical-align:middle;
}

.table-hover tbody tr:hover{
    background:#f8f9fa;
}

.btn{
    border-radius:8px;
}

.badge{
    font-size:13px;
    padding:8px 12px;
}

.search-box{
    position:relative;
}

.search-box i{
    position:absolute;
    top:12px;
    left:15px;
    color:#6c757d;
}

.search-box input{
    padding-left:40px;
}

</style>

</head>

<body>

<div class="container py-4">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<div class="d-flex justify-content-between align-items-center">

<h4 class="mb-0">
<i class="fas fa-users"></i>
Data Pelanggan
</h4>

<span class="badge bg-light text-dark">
Total Data : <?= $total_data ?>
</span>

</div>

</div>

<div class="card-body">

<form method="GET">

<div class="row mb-3">

<div class="col-md-6">

<div class="search-box">

<i class="fas fa-search"></i>

<input
type="text"
name="cari"
class="form-control"
placeholder="Cari No Pelanggan, Nama, atau Alamat..."
value="<?= $cari ?>">

</div>

</div>

<div class="col-md-2">

<button class="btn btn-primary w-100">
<i class="fas fa-search"></i> Cari
</button>

</div>

<div class="col-md-2">

<a href="?" class="btn btn-secondary w-100">
<i class="fas fa-sync"></i> Refresh
</a>

</div>

</div>

</form>

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>
<th width="60">No</th>
<th>No Pelanggan</th>
<th>Nama</th>
<th>Alamat</th>
<th>Meter Sebelumnya</th>
<th>Status</th>
<th width="180">Aksi</th>
</tr>

</thead>

<tbody>

<?php
$no = $offset + 1;

if(mysqli_num_rows($query) > 0){

while($row = mysqli_fetch_assoc($query)){
?>

<tr>

<td class="text-center">
<?= $no++; ?>
</td>

<td>
<?= $row['no_pelanggan']; ?>
</td>

<td>
<?= $row['nama']; ?>
</td>

<td>
<?= $row['alamat']; ?>
</td>

<td class="text-center">
<?= number_format($row['meter_sebelumnya']); ?>
</td>

<td class="text-center">

<?php
if(
$row['status_bayar'] == 'Sudah Dibayar'
||
$row['status_bayar'] == 'Lunas'
){
?>

<span class="badge bg-success">
<i class="fas fa-check-circle"></i>
Lunas
</span>

<?php } else { ?>

<span class="badge bg-danger">
<i class="fas fa-times-circle"></i>
Belum Lunas
</span>

<?php } ?>

</td>

<td>

<div class="d-flex gap-2 justify-content-center">

<a href="detail_data_pelanggan.php?id=<?= $row['id_pelanggan']; ?>"
class="btn btn-success btn-sm">

<i class="fas fa-edit"></i>
Lihat

</a>

<a href="hapus_pelanggan.php?id=<?= $row['id_pelanggan']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus pelanggan ini?')">

<i class="fas fa-trash"></i>
Hapus

</a>

</div>

</td>

</tr>

<?php
}
}else{
?>

<tr>

<td colspan="7" class="text-center text-muted py-4">

<i class="fas fa-folder-open fa-2x mb-2"></i>
<br>
Data tidak ditemukan

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<nav>

<ul class="pagination justify-content-center">

<?php if($halaman > 1){ ?>

<li class="page-item">

<a class="page-link"
href="?halaman=<?= $halaman-1 ?>&cari=<?= $cari ?>">

<i class="fas fa-angle-left"></i>

</a>

</li>

<?php } ?>

<?php for($i=1; $i<=$total_halaman; $i++){ ?>

<li class="page-item <?= ($i==$halaman)?'active':''; ?>">

<a class="page-link"
href="?halaman=<?= $i ?>&cari=<?= $cari ?>">

<?= $i ?>

</a>

</li>

<?php } ?>

<?php if($halaman < $total_halaman){ ?>

<li class="page-item">

<a class="page-link"
href="?halaman=<?= $halaman+1 ?>&cari=<?= $cari ?>">

<i class="fas fa-angle-right"></i>

</a>

</li>

<?php } ?>

</ul>

</nav>

</div>

</div>

</div>

</body>
</html>
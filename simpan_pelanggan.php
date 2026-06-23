<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header("Location: tambah_pelanggan.php");
    exit();
}

/* ==========================
   AMBIL DATA FORM
========================== */

$no_pelanggan     = trim($_POST['no_pelanggan'] ?? '');
$nama             = trim($_POST['nama_pelanggan'] ?? '');
$alamat           = trim($_POST['alamat'] ?? '');
$telepon          = trim($_POST['telepon'] ?? '');
$meter_bulan_lalu = intval($_POST['meter_bulan_lalu'] ?? 0);

/* ==========================
   VALIDASI
========================== */

if(
    empty($no_pelanggan) ||
    empty($nama) ||
    empty($alamat) ||
    empty($telepon)
){
?>
<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>

Swal.fire({
    icon:'warning',
    title:'Data Belum Lengkap',
    text:'Nomor pelanggan, nama pelanggan, alamat dan nomor HP wajib diisi'
}).then(() => {
    history.back();
});

</script>

</body>
</html>
<?php
exit();
}

/* ==========================
   CEK NOMOR PELANGGAN
========================== */

$cek = mysqli_query($conn,"
    SELECT id_pelanggan
    FROM pelanggan
    WHERE no_pelanggan='$no_pelanggan'
");

if(mysqli_num_rows($cek) > 0){
?>
<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>

Swal.fire({
    icon:'warning',
    title:'Nomor Sudah Ada',
    text:'Nomor pelanggan sudah digunakan'
}).then(() => {
    history.back();
});

</script>

</body>
</html>
<?php
exit();
}

/* ==========================
   SIMPAN DATA
========================== */

$simpan = mysqli_query($conn,"
    INSERT INTO pelanggan
    (
        no_pelanggan,
        nama,
        alamat,
        telepon,
        meter_bulan_lalu
    )
    VALUES
    (
        '$no_pelanggan',
        '$nama',
        '$alamat',
        '$telepon',
        '$meter_bulan_lalu'
    )
");

if(!$simpan){

    die("
    <h3>Terjadi Error Saat Menyimpan Data</h3>
    <hr>
    Error MySQL :
    <br><br>
    ".mysqli_error($conn)."
    ");
}

/* ==========================
   DATA BERHASIL DISIMPAN
========================== */

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Data Pelanggan Berhasil Disimpan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

body{
    background:#f4f6f9;
}

.card{
    border:none;
    border-radius:20px;
}

</style>

</head>
<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow">

                <div class="card-header bg-success text-white">

                    <h4>
                        Data Pelanggan Berhasil Disimpan
                    </h4>

                </div>

                <div class="card-body">

                    <table class="table table-bordered">

                        <tr>
                            <th width="250">
                                Nomor Pelanggan
                            </th>
                            <td>
                                <?= htmlspecialchars($no_pelanggan); ?>
                            </td>
                        </tr>

                        <tr>
                            <th>
                                Nama Pelanggan
                            </th>
                            <td>
                                <?= htmlspecialchars($nama); ?>
                            </td>
                        </tr>

                        <tr>
                            <th>
                                Alamat
                            </th>
                            <td>
                                <?= htmlspecialchars($alamat); ?>
                            </td>
                        </tr>

                        <tr>
                            <th>
                                Nomor HP
                            </th>
                            <td>
                                <?= htmlspecialchars($telepon); ?>
                            </td>
                        </tr>

                        <tr>
                            <th>
                                Meter Awal
                            </th>
                            <td>
                                <?= $meter_bulan_lalu; ?>
                            </td>
                        </tr>

                    </table>

                    <div class="d-flex gap-2">

                        <a href="pelanggan_admin.php"
                           class="btn btn-primary">

                            Lihat Data Pelanggan

                        </a>

                        <a href="tambah_pelanggan.php"
                           class="btn btn-success">

                            Tambah Pelanggan Lagi

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

Swal.fire({
    icon:'success',
    title:'Berhasil',
    text:'Data pelanggan berhasil disimpan',
    confirmButtonColor:'#198754'
});

</script>

</body>
</html>
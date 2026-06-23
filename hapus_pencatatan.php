<?php
include 'koneksi.php';

// Cek apakah ID dikirim
if (!isset($_GET['id'])) {
    echo "
    <script>
        alert('ID pencatatan tidak ditemukan!');
        window.location='data_pencatatan.php';
    </script>
    ";
    exit;
}

$id_pencatatan = (int) $_GET['id'];

// Cek apakah data ada
$cek = mysqli_query($conn, "
    SELECT id_pencatatan
    FROM pencatatan_meter
    WHERE id_pencatatan = '$id_pencatatan'
");

if (mysqli_num_rows($cek) == 0) {

    echo "
    <script>
        alert('Data pencatatan tidak ditemukan!');
        window.location='data_pencatatan.php';
    </script>
    ";
    exit;
}

// Hapus data
$hapus = mysqli_query($conn, "
    DELETE FROM pencatatan_meter
    WHERE id_pencatatan = '$id_pencatatan'
");

if ($hapus) {

    echo "
    <script>
        alert('Data pencatatan berhasil dihapus.');
        window.location='data_pencatatan.php';
    </script>
    ";

} else {

    echo "
    <script>
        alert('Data gagal dihapus.');
        window.location='data_pencatatan.php';
    </script>
    ";

}
?>
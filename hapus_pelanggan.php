<?php
include "koneksi.php";

if(!isset($_GET['id'])){
    header("Location: pelanggan.php");
    exit;
}

$id_pelanggan = (int)$_GET['id'];

$cek_pencatatan = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM pencatatan_meter
     WHERE id_pelanggan='$id_pelanggan'"
);

$data = mysqli_fetch_assoc($cek_pencatatan);

if($data['total'] > 0){

    echo "
    <script>
        alert('Pelanggan tidak dapat dihapus karena sudah memiliki data pencatatan meter.');
        window.location='pelanggan.php';
    </script>
    ";

    exit;
}

$hapus = mysqli_query(
    $conn,
    "DELETE FROM pelanggan
     WHERE id_pelanggan='$id_pelanggan'"
);

if($hapus){

    echo "
    <script>
        alert('Data pelanggan berhasil dihapus.');
        window.location='pelanggan.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Data pelanggan gagal dihapus.');
        window.location='pelanggan.php';
    </script>
    ";
}
?>
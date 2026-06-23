<?php
include 'koneksi.php';

date_default_timezone_set('Asia/Jakarta');

$id_pelanggan = $_POST['id_pelanggan'];
$meter_baru   = $_POST['meter_saat_ini'];

// Ambil data pelanggan
$q = mysqli_query($conn,"
    SELECT *
    FROM pelanggan
    WHERE id_pelanggan='$id_pelanggan'
");

$pelanggan = mysqli_fetch_assoc($q);

$meter_lama = $pelanggan['meter_bulan_lalu'];

if($meter_baru < $meter_lama){

    echo "
    <script>
        alert('Meter saat ini tidak boleh lebih kecil dari meter sebelumnya!');
        history.back();
    </script>
    ";

    exit;
}

$pemakaian = $meter_baru - $meter_lama;

// Tanggal realtime
$tanggal_catat = date('Y-m-d H:i:s');

// Simpan pencatatan
$simpan = mysqli_query($conn,"
    INSERT INTO pencatatan_meter(
        id_pelanggan,
        meter_lama,
        meter_baru,
        pemakaian,
        tanggal_catat
    )
    VALUES(
        '$id_pelanggan',
        '$meter_lama',
        '$meter_baru',
        '$pemakaian',
        '$tanggal_catat'
    )
");

if($simpan){

    // Update meter terakhir pelanggan
    mysqli_query($conn,"
        UPDATE pelanggan
        SET meter_bulan_lalu='$meter_baru'
        WHERE id_pelanggan='$id_pelanggan'
    ");

    echo "
    <script>
        alert('Pencatatan meter berhasil disimpan');
        window.location='data_pencatatan.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Gagal menyimpan data');
        history.back();
    </script>
    ";
}
?>
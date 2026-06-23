<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

    $nama_pengguna = trim($_POST['nama_pengguna']);
    $password      = trim($_POST['password']);

    /* ==============================
       VALIDASI INPUT KOSONG
    ============================== */

    if(empty($nama_pengguna) || empty($password)){

        tampilPesan(
            'warning',
            'Data Belum Lengkap',
            'Nama pengguna dan password wajib diisi.'
        );

        exit();
    }

    /* ==============================
       CEK PENGGUNA
    ============================== */

    $stmt = $conn->prepare("
        SELECT
            id,
            nama_pengguna,
            nama_lengkap,
            password,
            role,
            status
        FROM pengguna
        WHERE nama_pengguna = ?
        LIMIT 1
    ");

    if(!$stmt){

        tampilPesan(
            'error',
            'Kesalahan Sistem',
            'Terjadi kesalahan pada database.'
        );

        exit();
    }

    $stmt->bind_param("s", $nama_pengguna);
    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        /* ==============================
           CEK STATUS AKUN
        ============================== */

        if($user['status'] == 'nonaktif'){

            tampilPesan(
                'warning',
                'Akun Dinonaktifkan',
                'Silakan hubungi Administrator PDAM.'
            );

            exit();
        }

        /* ==============================
           CEK PASSWORD
        ============================== */

        if($password === $user['password']){

            $_SESSION['user_id']       = $user['id'];
            $_SESSION['nama_pengguna'] = $user['nama_pengguna'];
            $_SESSION['nama_lengkap']  = $user['nama_lengkap'];
            $_SESSION['role']          = $user['role'];

            switch($user['role']){

                case 'admin':
                    header("Location: dashboard_admin.php");
                    exit();

                case 'petugas_meter':
                    header("Location: dashboard_petugas.php");
                    exit();

                case 'pimpinan':
                    header("Location: dashboard_pimpinan.php");
                    exit();

                default:

                    session_destroy();

                    tampilPesan(
                        'error',
                        'Role Tidak Dikenali',
                        'Silakan hubungi Administrator.'
                    );

                    exit();
            }

        }else{

            tampilPesan(
                'error',
                'Login Gagal',
                'Password yang Anda masukkan salah.'
            );

            exit();
        }

    }else{

        tampilPesan(
            'error',
            'Login Gagal',
            'Nama pengguna tidak ditemukan.'
        );

        exit();
    }

}else{

    header("Location: login.php");
    exit();
}


/* ===================================
   FUNGSI SWEET ALERT
=================================== */

function tampilPesan($icon,$title,$text){
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<title><?= $title; ?></title>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>

<script>

Swal.fire({
    icon: '<?= $icon; ?>',
    title: '<?= $title; ?>',
    text: '<?= $text; ?>',
    confirmButtonColor: '#0d6efd',
    confirmButtonText: 'OK'
}).then(() => {

    window.location = 'index.php';

});

</script>

</body>
</html>

<?php
}
?>
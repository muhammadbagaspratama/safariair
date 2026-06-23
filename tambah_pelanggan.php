<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Pelanggan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    padding-bottom:100px;
}

.card{
    border:none;
    border-radius:20px;
}

.header-card{
    background:linear-gradient(135deg,#0d6efd,#198754);
    color:white;
}

.form-control,
.form-select{
    border-radius:12px;
}

.btn{
    border-radius:12px;
}

</style>

</head>
<body>

<div class="container mt-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow">

                <div class="card-header header-card p-4">

                    <h3 class="mb-1">

                        <i class="bi bi-person-plus-fill"></i>

                        Tambah Pelanggan Baru

                    </h3>

                    <small>
                        Input data pelanggan PDAM
                    </small>

                </div>

                <div class="card-body p-4">

                    <form action="simpan_pelanggan.php" method="POST">

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-bold">

                                    Nomor Pelanggan

                                </label>

                                <input
                                    type="text"
                                    name="no_pelanggan"
                                    class="form-control"
                                    placeholder="Contoh : PLN001"
                                    required
                                >

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-bold">

                                    Nama Pelanggan

                                </label>

                                <input
                                    type="text"
                                    name="nama_pelanggan"
                                    class="form-control"
                                    placeholder="Masukkan nama pelanggan"
                                    required
                                >

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-bold">

                                Alamat

                            </label>

                            <textarea
                                name="alamat"
                                class="form-control"
                                rows="3"
                                placeholder="Masukkan alamat pelanggan"
                                required></textarea>

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-bold">

                                    Nomor Telepon

                                </label>

                                <input
                                    type="text"
                                    name="telepon"
                                    class="form-control"
                                    placeholder="08xxxxxxxxxx"
                                >

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-bold">

                                    Meter Awal

                                </label>

                                <input
                                    type="number"
                                    name="meter_bulan_lalu"
                                    class="form-control"
                                    value="0"
                                    required
                                >

                            </div>

                        </div>

                        <div class="alert alert-info">

                            <i class="bi bi-info-circle-fill"></i>

                            Meter awal biasanya diisi 0 untuk pelanggan baru.

                        </div>

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="btn btn-success">

                                <i class="bi bi-save-fill"></i>

                                Simpan Pelanggan

                            </button>

                            <a
                                href="dashboard_admin.php"
                                class="btn btn-secondary">

                                <i class="bi bi-arrow-left"></i>

                                Kembali

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include 'navbar_admin.php'; ?>

</body>
</html>
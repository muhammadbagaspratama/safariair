<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login - Sistem PDAM</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Segoe UI',sans-serif;

    background:linear-gradient(
        -45deg,
        #0d6efd,
        #0b3d91,
        #198754,
        #0d6efd
    );

    background-size:400% 400%;
    animation:bgAnimation 12s ease infinite;
}

@keyframes bgAnimation{
    0%{
        background-position:0% 50%;
    }
    50%{
        background-position:100% 50%;
    }
    100%{
        background-position:0% 50%;
    }
}

/* CARD LOGIN */
.login-card{
    width:100%;
    max-width:420px;

    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(15px);

    border-radius:25px;
    padding:40px;

    color:white;

    box-shadow:
    0 8px 32px rgba(0,0,0,0.35);

    border:1px solid rgba(255,255,255,0.15);
}

/* LOGO */
.logo{
    width:90px;
    height:90px;
    margin:auto;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:50%;
    background:rgba(255,255,255,0.15);

    font-size:45px;
    color:#ffffff;
}

.system-title{
    font-weight:700;
    font-size:28px;
    margin-top:15px;
}

.system-subtitle{
    color:#dbeafe;
    font-size:14px;
}

/* LABEL */
.form-label{
    font-weight:500;
    color:#ffffff;
}

/* INPUT */
.form-control{
    border:none;
    border-radius:12px;
    padding:12px;
}

.form-control:focus{
    box-shadow:0 0 10px rgba(255,255,255,.4);
    border:none;
}

/* PASSWORD ICON */
.password-wrapper{
    position:relative;
}

.toggle-password{
    position:absolute;
    top:50%;
    right:15px;
    transform:translateY(-50%);
    cursor:pointer;
    color:#0d6efd;
    font-size:18px;
}

/* BUTTON */
.btn-login{
    background:#0d6efd;
    border:none;
    border-radius:12px;
    padding:12px;
    font-weight:600;
    transition:.3s;
}

.btn-login:hover{
    background:#0b5ed7;
    transform:translateY(-2px);
}

/* ALERT */
.alert{
    border-radius:12px;
}

/* FOOTER */
.footer-text{
    font-size:12px;
    color:#dbeafe;
}

</style>
</head>
<body>

<div class="login-card">

    <div class="text-center mb-4">

        <div class="logo">
            <i class="bi bi-droplet-fill"></i>
        </div>

        <div class="system-title">
            PDAM
        </div>

        <div class="system-subtitle">
            Sistem Informasi Pengelolaan Air Minum
        </div>

    </div>

    <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-danger text-center">
            <i class="bi bi-exclamation-triangle-fill"></i>
            Nama Pengguna atau Password Salah
        </div>
    <?php endif; ?>

    <form method="POST" action="proses_login.php">

        <div class="mb-3">
            <label class="form-label">
                <i class="bi bi-person-fill"></i>
                Nama Pengguna
            </label>

            <input
                type="text"
                name="nama_pengguna"
                class="form-control"
                placeholder="Masukkan nama pengguna"
                required
            >
        </div>

        <div class="mb-4">
            <label class="form-label">
                <i class="bi bi-lock-fill"></i>
                Password
            </label>

            <div class="password-wrapper">

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                >

                <i
                    class="bi bi-eye-fill toggle-password"
                    id="togglePassword">
                </i>

            </div>
        </div>

        <button
            type="submit"
            name="login"
            class="btn btn-login text-white w-100">

            <i class="bi bi-box-arrow-in-right"></i>
            Login

        </button>

    </form>

    <div class="text-center mt-4 footer-text">
        © <?php echo date('Y'); ?> Sistem Informasi PDAM
    </div>

</div>

<script>

const togglePassword =
document.getElementById('togglePassword');

const password =
document.getElementById('password');

togglePassword.addEventListener('click', function(){

    const type =
    password.getAttribute('type') === 'password'
    ? 'text'
    : 'password';

    password.setAttribute('type', type);

    this.classList.toggle('bi-eye-fill');
    this.classList.toggle('bi-eye-slash-fill');

});

</script>

</body>
</html>
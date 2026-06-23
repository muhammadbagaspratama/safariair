<?php
session_start();

/* Hapus semua data session */
$_SESSION = [];

/* Hancurkan session */
session_destroy();

/* Hapus cache browser */
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

/* Kembali ke halaman login */
header("Location: index.php");
exit();
?>
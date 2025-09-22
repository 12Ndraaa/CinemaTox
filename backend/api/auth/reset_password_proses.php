<?php
require_once(__DIR__ . "/../../db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = mysqli_real_escape_string($conn, $_POST['token']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        die("Password konfirmasi tidak cocok.");
    }

    // Hash password baru
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Cek token
    $query = "SELECT * FROM users WHERE reset_token='$token' AND reset_expire > NOW() LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 0) {
        die("Token tidak valid atau sudah kadaluarsa.");
    }

    // Update password dan hapus token
    $update = "UPDATE users 
               SET password='$hashedPassword', reset_token=NULL, reset_expire=NULL 
               WHERE reset_token='$token'";
    
    if (mysqli_query($conn, $update)) {
        echo "Password berhasil direset. <a href='login.php'>Login sekarang</a>";
    } else {
        echo "Gagal mereset password. Silakan coba lagi.";
    }
} else {
    die("Akses tidak valid.");
}
?>

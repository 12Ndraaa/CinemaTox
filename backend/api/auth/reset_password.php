<?php
require_once(__DIR__ . "/../../db.php");

// Cek token
$token = isset($_GET['token']) ? mysqli_real_escape_string($conn, $_GET['token']) : '';

if (!$token) {
    die("Token tidak valid");
}

// Cek apakah token valid dan belum expired
$query = "SELECT * FROM users WHERE reset_token='$token' AND reset_expire > NOW() LIMIT 1";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    die("Token tidak valid atau sudah kadaluarsa.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - CinemaTox</title>
    <link rel="stylesheet" href="./assets/src/style/reset_password.css">
</head>
<body>
    <div class="reset-card">
        <h2>Reset Password</h2>
        <p>Please enter your new password below</p>
        
        <form action="reset_password_proses.php" method="POST">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
            
            <div class="mb-3">
                <label for="password">New Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn-gold">Reset Password</button>
        </form>
    </div>
</body>
</html>

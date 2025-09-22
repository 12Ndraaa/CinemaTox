<?php
// Cek kalau ada error dari backend
$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CinemaTox</title>
    <!-- Bootstrap 5.3.0 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/src/style/login.css">
</head>
<body>
    <div class="login-card mx-auto">
        <h2>Login to CinemaTox</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger text-center py-2"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="/CinemaTox/backend/api/auth/login.php">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required autocomplete="username">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-login w-100 mt-2">Login</button>
        </form>
        <div class="form-text mt-4">
            <a href="./forgot.php" class="register-link">Lupa Password?</a>
        </div>
        <div class="form-text mt-4">
            Gapunya akun? <a href="./register.php" class="register-link">Daftar sekarang</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password - CinemaTox</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

  <div class="login-card">
    <h2>Reset Password</h2>
   <form method="POST" action="/CinemaTox/backend/api/auth/reset_proses.php" autocomplete="on">
      <!-- biasanya token dikirim lewat URL, kita simpan hidden -->
      <input type="hidden" name="token" value="<?php echo $_GET['token'] ?? ''; ?>">

      <div class="mb-3">
        <label for="password" class="form-label">New Password</label>
        <input type="password" class="form-control" id="password" name="password" placeholder="Enter new password" required>
      </div>

      <div class="mb-3">
        <label for="confirm_password" class="form-label">Confirm Password</label>
        <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm new password" required>
      </div>

      <button type="submit" class="btn-login">Update Password</button>
    </form>

    <p class="form-text">
      Back to <a href="login.php" class="register-link">Login</a>
    </p>
  </div>

</body>
</html>

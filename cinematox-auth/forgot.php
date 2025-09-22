<?php
// nanti disini bisa tambahin logika kirim email reset password
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password - CinemaTox</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="./assets/src/style/forgot.css">
</head>
<body>

  <div class="forgot-card">
    <h2>Forgot Password</h2>
    <p class="mb-3">Enter your email to reset your password</p>
    
    <!-- Area untuk menampilkan pesan -->
    <div id="message-area"></div>
    
    <form id="forgotForm" autocomplete="on">
      <div class="mb-3">
        <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email" required>
      </div>
      <button type="submit" class="btn-gold" id="submitBtn">Send Reset Link</button>
    </form>
    <a href="login.php" class="link">Back to Login</a>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
  document.getElementById('forgotForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const email = document.getElementById('email').value;
    const submitBtn = document.getElementById('submitBtn');
    const messageArea = document.getElementById('message-area');
    
    // Tampilkan loading
    submitBtn.innerHTML = 'Sending...';
    submitBtn.disabled = true;
    messageArea.innerHTML = '';
    
    // Kirim request AJAX
    fetch('/CinemaTox/backend/api/auth/forgot_proses.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: 'email=' + encodeURIComponent(email)
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        messageArea.innerHTML = `
          <div class="alert alert-success" role="alert">
            <strong>Success!</strong> Reset link has been generated:<br>
            <a href="${data.resetLink}" class="alert-link" target="_blank">${data.resetLink}</a>
          </div>
        `;
      } else {
        messageArea.innerHTML = `
          <div class="alert alert-danger" role="alert">
            <strong>Error!</strong> ${data.message}
          </div>
        `;
      }
    })
    .catch(error => {
      messageArea.innerHTML = `
        <div class="alert alert-danger">
          <strong>Error!</strong> Something went wrong. Please try again.
        </div>
      `;
    })
    .finally(() => {
      // Kembalikan tombol ke kondisi semula
      submitBtn.innerHTML = 'Send Reset Link';
      submitBtn.disabled = false;
    });
  });
  </script>
</body>
</html>
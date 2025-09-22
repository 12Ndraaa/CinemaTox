<?php
require_once(__DIR__ . "/../../db.php");

// Set header untuk JSON response
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $token = bin2hex(random_bytes(16)); // buat token unik
        $expires = date("Y-m-d H:i:s", strtotime("+1 hour")); // expired 1 jam

        // simpan token ke DB
        $update = "UPDATE users SET reset_token='$token', reset_expire='$expires' WHERE email='$email'";
        
        if (mysqli_query($conn, $update)) {
            // buat link reset
            $resetLink = "http://localhost/CinemaTox/backend/api/auth/reset_password.php?token=$token";

            // Return JSON response
            echo json_encode([
                'success' => true,
                'message' => 'Reset link generated successfully',
                'resetLink' => $resetLink
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to generate reset token'
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Email tidak ditemukan'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Akses tidak valid'
    ]);
}
?>
<?php
session_start();
require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'] ?? 0; // Jika user login, gunakan session. Jika tidak, bisa 0.
    $movie_id = $_POST['movie_id'] ?? '';
    $seat = $_POST['seat'] ?? '';
    $booking_time = date('Y-m-d H:i:s');
    $payment_method = $_POST['payment_method'] ?? '';
    // Optional: nama, email, show_date, show_time, tickets (bisa disimpan di tabel lain jika perlu)

    // Validasi sederhana
    if ($movie_id && $seat && $payment_method) {
        $sql = "INSERT INTO bookings (user_id, movie_id, seat, booking_time, payment_method) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisss", $user_id, $movie_id, $seat, $booking_time, $payment_method);
        $stmt->execute();
        header("Location: /CinemaTox/booking.php?success=1");
        exit;
    } else {
        header("Location: /CinemaTox/booking.php?error=1");
        exit;
    }
}
header("Location: /CinemaTox/booking.php");
exit;
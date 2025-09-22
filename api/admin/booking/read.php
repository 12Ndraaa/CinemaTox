<?php
// Izinkan akses dari origin mana pun (CORS)
header("Access-Control-Allow-Origin: *");
// Set format respons ke JSON
header("Content-Type: application/json; charset=UTF-8");

// Mulai sesi PHP dan cek otentikasi admin
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    http_response_code(403);
    echo json_encode(array("message" => "Access Denied."));
    exit();
}

// Sertakan file koneksi database dan kelas booking
include_once '../../config/database.php';
include_once '../../classes/Booking.php';

// Mendapatkan koneksi database
$database = new Database();
$db = $database->getConnection();

// Inisialisasi objek Booking
$booking = new Booking($db);

// Memanggil metode read() untuk mengambil semua pemesanan
$stmt = $booking->read();
$num = $stmt->rowCount();

if ($num > 0) {
    $bookings_arr = array();
    $bookings_arr["records"] = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);

        $booking_item = array(
            "id" => $id,
            "movie_title" => $movie_title,
            "show_date" => $show_date,
            "show_time" => $show_time,
            "seats_selected" => $seats_selected,
            "customer_name" => $customer_name,
            "payment_method" => $payment_method,
            "created_at" => $created_at
        );
        array_push($bookings_arr["records"], $booking_item);
    }
    http_response_code(200);
    echo json_encode($bookings_arr);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No bookings found."));
}
?>
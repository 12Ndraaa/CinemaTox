<?php
// Izinkan akses dari origin mana pun (CORS)
header("Access-Control-Allow-Origin: *");
// Izinkan metode HTTP POST
header("Access-Control-Allow-Methods: POST");
// Izinkan header tertentu
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
// Set format respons ke JSON
header("Content-Type: application/json; charset=UTF-8");

// Sertakan file koneksi database dan kelas booking
include_once '../../config/database.php';
include_once '../../classes/Booking.php';

// Mendapatkan koneksi database
$database = new Database();
$db = $database->getConnection();

// Inisialisasi objek Booking
$booking = new Booking($db);

// Mendapatkan data POST
$data = json_decode(file_get_contents("php://input"));

// Pastikan data yang dibutuhkan tidak kosong
if (
    !empty($data->movie_id) &&
    !empty($data->show_date) &&
    !empty($data->show_time) &&
    !empty($data->seats_selected) &&
    !empty($data->customer_name) &&
    !empty($data->payment_method)
) {
    // Menetapkan nilai properti booking
    $booking->movie_id = $data->movie_id;
    $booking->show_date = $data->show_date;
    $booking->show_time = $data->show_time;
    $booking->seats_selected = $data->seats_selected;
    $booking->customer_name = $data->customer_name;
    $booking->payment_method = $data->payment_method;

    // Panggil metode create()
    if ($booking->create()) {
        http_response_code(201); // Created
        echo json_encode(array("message" => "Booking was created."));
    } else {
        http_response_code(503); // Service Unavailable
        echo json_encode(array("message" => "Unable to create booking."));
    }
} else {
    http_response_code(400); // Bad Request
    echo json_encode(array("message" => "Unable to create booking. Incomplete data."));
}
?>
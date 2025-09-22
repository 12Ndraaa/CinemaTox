<?php
// Izinkan akses dari origin mana pun (CORS)
header("Access-Control-Allow-Origin: *");
// Izinkan metode HTTP POST atau DELETE
header("Access-Control-Allow-Methods: POST, DELETE");
// Izinkan header tertentu
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
// Set format respons ke JSON
header("Content-Type: application/json; charset=UTF-8");

// Mulai sesi PHP dan cek otentikasi admin
session_start();
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    http_response_code(403);
    echo json_encode(array("message" => "Access Denied."));
    exit();
}

// Sertakan file koneksi database dan kelas movie
include_once '../../config/database.php';
include_once '../../classes/Movie.php';

$database = new Database();
$db = $database->getConnection();
$movie = new Movie($db);

// Mendapatkan data POST/DELETE
$data = json_decode(file_get_contents("php://input"));

// Pastikan ID film tidak kosong
if (!empty($data->id)) {
    // Menetapkan ID film
    $movie->id = $data->id;

    // Panggil metode delete()
    if ($movie->delete()) {
        http_response_code(200);
        echo json_encode(array("message" => "Movie was deleted."));
    } else {
        http_response_code(503); // Service Unavailable
        echo json_encode(array("message" => "Unable to delete movie."));
    }
} else {
    http_response_code(400); // Bad Request
    echo json_encode(array("message" => "Unable to delete movie. Missing ID."));
}
?>
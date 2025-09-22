<?php
// Izinkan akses dari origin mana pun (CORS)
header("Access-Control-Allow-Origin: *");
// Izinkan metode HTTP POST
header("Access-Control-Allow-Methods: POST");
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

// Mendapatkan data POST
$data = json_decode(file_get_contents("php://input"));

// Pastikan data tidak kosong
if (!empty($data->title) && !empty($data->poster_url) && !empty($data->description) && !empty($data->duration) && !empty($data->rating) && !empty($data->price)) {
    // Menetapkan nilai properti movie
    $movie->title = $data->title;
    $movie->poster_url = $data->poster_url;
    $movie->description = $data->description;
    $movie->duration = $data->duration;
    $movie->rating = $data->rating;
    $movie->price = $data->price;

    // Panggil metode create()
    if ($movie->create()) {
        http_response_code(201); // Created
        echo json_encode(array("message" => "Movie was created."));
    } else {
        http_response_code(503); // Service Unavailable
        echo json_encode(array("message" => "Unable to create movie."));
    }
} else {
    http_response_code(400); // Bad Request
    echo json_encode(array("message" => "Unable to create movie. Incomplete data."));
}
?>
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

// Sertakan file koneksi database dan kelas movie
include_once '../../config/database.php';
include_once '../../classes/Movie.php';

$database = new Database();
$db = $database->getConnection();
$movie = new Movie($db);

// Memanggil metode read() untuk mengambil semua film
$stmt = $movie->read();
$num = $stmt->rowCount();

if ($num > 0) {
    $movies_arr = array();
    $movies_arr["records"] = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);

        $movie_item = array(
            "id" => $id,
            "title" => $title,
            "poster_url" => $poster_url,
            "description" => $description,
            "duration" => $duration,
            "rating" => $rating,
            "price" => $price
        );
        array_push($movies_arr["records"], $movie_item);
    }
    http_response_code(200);
    echo json_encode($movies_arr);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No movies found."));
}
?>
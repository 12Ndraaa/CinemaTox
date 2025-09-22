<?php
// Izinkan akses dari origin mana pun (CORS)
header("Access-Control-Allow-Origin: *");
// Izinkan metode HTTP POST
header("Access-Control-Allow-Methods: POST");
// Izinkan header tertentu
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
// Set format respons ke JSON
header("Content-Type: application/json; charset=UTF-8");

// Mulai sesi PHP
session_start();

// Periksa apakah permintaan menggunakan metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(array("message" => "Method Not Allowed."));
    exit();
}

// Sertakan file koneksi database dan kelas user
include_once '../config/database.php';
include_once '../classes/User.php';

// Mendapatkan koneksi database
$database = new Database();
$db = $database->getConnection();

// Inisialisasi objek User
$user = new User($db);

// Mendapatkan data POST
$data = json_decode(file_get_contents("php://input"));

// Pastikan data tidak kosong
if (!empty($data->username) && !empty($data->password)) {
    // Menetapkan nilai properti user
    $user->username = $data->username;
    $user->password = $data->password;

    // Panggil metode login()
    if ($user->login()) {
        // Jika login berhasil
        
        // Atur variabel sesi
        $_SESSION['user_id'] = $user->id;
        $_SESSION['is_admin'] = $user->is_admin;
        
        http_response_code(200);
        echo json_encode(array(
            "message" => "Login successful.",
            "is_admin" => $user->is_admin
        ));
    } else {
        // Jika login gagal
        http_response_code(401);
        echo json_encode(array("message" => "Login failed. Invalid username or password."));
    }
} else {
    // Jika data tidak lengkap
    http_response_code(400);
    echo json_encode(array("message" => "Incomplete data."));
}
?>
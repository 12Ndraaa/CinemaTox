<?php
header('Content-Type: application/json');
require_once '../db.php';

$result = $conn->query("SELECT id, title, genre, duration, poster, description FROM movies");
$movies = [];
while ($row = $result->fetch_assoc()) {
    $movies[] = $row;
}
echo json_encode($movies);
?>
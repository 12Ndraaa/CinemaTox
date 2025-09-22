<?php
session_start();
require_once '../../db.php';

function loginUser($username, $password, $conn) {
    $sql = "SELECT id, username, password, is_admin FROM users WHERE username = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows === 1) {
        $row = $res->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['is_admin'] = $row['is_admin'];

            return [
                'success' => true,
                'user' => [
                    'id' => $row['id'],
                    'username' => $row['username'],
                    'is_admin' => $row['is_admin'],
                    'redirect' => $row['is_admin'] ? '/CinemaTox/admin.php' : '/CinemaTox/index.php'
                ]
            ];
        }
    }
    return ['success' => false, 'message' => 'Data tidak ditemukan atau password salah'];
}

// ==== FORM LOGIN (HTML) ====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $result = loginUser($username, $password, $conn);

    if ($result['success']) {
        header("Location: " . $result['user']['redirect']);
    } else {
        header("Location: /CinemaTox/cinematox-auth/login.php?error=" . urlencode($result['message']));
    }
    exit;
}

// ==== LOGIN AJAX (JSON) ====
if (strpos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false) {
    header('Content-Type: application/json');
    $data = json_decode(file_get_contents("php://input"), true);
    $username = trim($data['username'] ?? '');
    $password = $data['password'] ?? '';

    echo json_encode(loginUser($username, $password, $conn));
    exit;
}

// Kalau bukan POST atau JSON
http_response_code(400);
echo json_encode(['success' => false, 'message' => 'Invalid request']);

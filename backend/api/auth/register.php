<?php
require_once '../../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    if (!$name || !$email || !$username || !$password || !$confirmPassword) {
        header("Location: /CinemaTox/cinematox-auth/register.php?error=All fields are required");
        exit;
    }
    if ($password !== $confirmPassword) {
        header("Location: /CinemaTox/cinematox-auth/register.php?error=Passwords do not match");
        exit;
    }
    if (strlen($password) < 6) {
        header("Location: /CinemaTox/cinematox-auth/register.php?error=Password must be at least 6 characters");
        exit;
    }

    $check = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        header("Location: /CinemaTox/cinematox-auth/register.php?error=Username or email already exists");
        exit;
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name, username, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $username, $email, $hashed);

    if ($stmt->execute()) {
        header("Location: /CinemaTox/cinematox-auth/login.php?success=Registration successful, please login");
        exit;
    } else {
        header("Location: /CinemaTox/cinematox-auth/register.php?error=Registration failed");
        exit;
    }
}
header("Location: /CinemaTox/cinematox-auth/register.php");
exit;

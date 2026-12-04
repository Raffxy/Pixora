<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        header("Location: ../../login.php?error=empty_fields");
        exit;
    }

    try {
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Password is correct, set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $email;
            $_SESSION['role'] = $user['role'];

            header("Location: ../../index.php");
            exit;
        } else {
            // Invalid credentials
            header("Location: ../../login.php?error=invalid_credentials");
            exit;
        }
    } catch(PDOException $e) {
        header("Location: ../../login.php?error=db_error");
        exit;
    }
} else {
    header("Location: ../../login.php");
    exit;
}

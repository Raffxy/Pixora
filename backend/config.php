<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = ''; // Sesuaikan dengan password database Anda jika ada
$dbname = 'pixora';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // Abaikan error jika database belum dibuat saat pertama kali setup
    // Untuk production, error ini harus ditangani lebih baik
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserRole() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';
}

function isAdmin() {
    return getUserRole() === 'admin';
}
?>

<?php

$host = 'localhost';
$dbname = 'compualfa_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

session_start();

define('SITE_NAME', 'COMPUALFA');
define('SITE_URL', 'http://localhost/compualfa');
define('ADMIN_EMAIL', 'admin@compualfa.com');

function isLoggedIn() {
    return isset($_SESSION['usuario_id']);
}

function getUserName() {
    return $_SESSION['usuario_nombre'] ?? '';
}

function redirect($url) {
    header("Location: $url");
    exit;
}
?>
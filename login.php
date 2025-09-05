<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        if (password_verify($password, $usuario['password'])) {
            $_SESSION['usuario'] = $usuario['email'];

            $_SESSION['bienvenida'] = true;

            header("Location: inicio.php");
            exit();
        } else {
            die("<script>alert('Contraseña incorrecta'); window.location.href='iniciosesion.php';</script>");
        }
    } else {
        die("<script>alert('Usuario no encontrado'); window.location.href='iniciosesion.php';</script>");
    }
}

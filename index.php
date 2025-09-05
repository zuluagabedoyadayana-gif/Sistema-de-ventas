<?php

include 'config/config.php';

try {
    $stmt = $pdo->query("SELECT 1 FROM usuarios LIMIT 1");
} catch(PDOException $e) {
    header('Location: install.php');
    exit;
}

header('Location: pages/inicio.php');
exit;
?>
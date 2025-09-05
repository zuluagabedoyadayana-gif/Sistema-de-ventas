<?php
include '../config/config.php';

session_unset();

session_destroy();

header('Location: ../pages/inicio.php?logout=1');
exit;
?>
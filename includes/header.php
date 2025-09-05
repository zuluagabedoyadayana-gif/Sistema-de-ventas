<?php 
if (!isset($titulo)) $titulo = 'COMPUALFA';
if (!isset($descripcion)) $descripcion = 'Tu destino para la mejor tecnología';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $titulo; ?></title>
  <meta name="description" content="<?php echo $descripcion; ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/custom.css" rel="stylesheet">
</head>
<body <?php echo isset($body_class) ? 'class="'.$body_class.'"' : ''; ?>>

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
    <a class="navbar-brand text-primary fw-bold" href="../pages/inicio.php">COMPUALFA</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarMenu">
      <ul class="navbar-nav ms-auto d-flex flex-row gap-3">
        <li class="nav-item"><a class="nav-link text-light" href="../pages/inicio.php">Inicio</a></li>
        <li class="nav-item"><a class="nav-link text-light" href="../pages/producto.php">Productos</a></li>
        <li class="nav-item"><a class="nav-link text-light" href="../pages/contacto.php">Contacto</a></li>
        <?php if(isLoggedIn()): ?>
          <li class="nav-item">
            <span class="nav-link text-warning">¡Hola, <?php echo getUserName(); ?>!</span>
          </li>
          <li class="nav-item">
            <a class="nav-link text-light" href="../auth/logout.php">CERRAR SESION</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link text-light" href="../auth/registrarse.php">Registrarse</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-light" href="../auth/iniciosesion.php">Iniciar Sesión</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </nav>
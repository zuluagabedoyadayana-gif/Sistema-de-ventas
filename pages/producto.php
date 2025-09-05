<?php 
include '../config/config.php';

$titulo = 'COMPUALFA - Productos';
$descripcion = 'Explora nuestra amplia gama de productos tecnológicos de las mejores marcas';

include '../includes/header.php';
?>

  <!-- CONTENIDO -->
  <main class="container my-5 text-center">
    <h1 class="fw-bold display-5 mb-4">Nuestros Productos</h1>

    <?php if(isLoggedIn()): ?>
      <div class="alert alert-info mb-4">
        <strong>¡Descuento especial!</strong> Como usuario registrado, tienes 5% de descuento adicional en todos nuestros productos.
      </div>
    <?php endif; ?>

    <div class="row row-cols-1 row-cols-md-3 g-4">

    <!-- Aqui van los productos -->

  </main>

  <!-- Aqui debe ir el script de las reseñas -->

<?php include '../includes/footer.php'; ?>
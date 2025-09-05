<?php  
include '../config/config.php';

$titulo = 'COMPUALFA - Inicio';
$descripcion = 'Tu destino número uno para la mejor tecnología y dispositivos electrónicos';
$body_class = '';

include '../includes/header.php';
?>

<div class="sidebar d-none d-lg-block" 
   style="height: 100vh; position: fixed; top: 0; left: 0; width: 230px; background-color: #212529; color: white; z-index: 1000;">

  <div class="p-3">
    <a class="text-primary fw-bold fs-4 text-decoration-none" 
       href="inicio.php" 
       style="display:inline-block; margin:0; padding:0;">
       COMPUALFA
    </a>
  </div>

  <div class="px-3 small mt-3">
    <p><strong>WhatsApp:</strong><br>+57 313 693 9661</p>
    <p><strong>Email:</strong><br>info@compualfa.com</p>
    <p><strong>Horario:</strong><br>Lun a Sab<br>8:00 a.m - 6:00 p.m</p>
    <p><strong>Promo:</strong><br><span class="text-warning">10% dcto en laptops</span> hasta el viernes.</p>
    <a href="contacto.php" class="btn btn-sm btn-warning mt-2 w-100">Solicitar Soporte</a>
  </div>
</div>

<div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="offcanvasSidebar">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title text-primary">COMPUALFA</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body small">
    <p><strong>WhatsApp:</strong><br>+57 313 693 9661</p>
    <p><strong>Email:</strong><br>info@compualfa.com</p>
    <p><strong>Horario:</strong><br>Lun a Sab<br>8:00 a.m - 6:00 p.m</p>
    <p><strong>Promo:</strong><br><span class="text-warning">10% dcto en laptops</span> hasta el viernes.</p>
    <a href="contacto.php" class="btn btn-sm btn-warning mt-2 w-100">Solicitar Soporte</a>
  </div>
</div>

<div class="d-flex">
  <main class="my-5 text-center text-end" style="margin-left: 16%; width: 81%; padding: 10px;">
    <div id="carouselInicio" class="carousel slide mb-5 mx-auto" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="https://www.shutterstock.com/image-photo/set-modern-devices-on-dark-600nw-2562035367.jpg" class="d-block w-100 img-fluid" alt="Banner 1">
        </div>
        <div class="carousel-item">
          <img src="https://img.freepik.com/foto-gratis/arreglo-coleccion-estacionaria-moderna_23-2149309643.jpg?semt=ais_hybrid&w=740" class="d-block w-100 img-fluid" alt="Banner 2">
        </div>
        <div class="carousel-item">
          <img src="https://png.pngtree.com/thumb_back/fh260/background/20230704/pngtree-office-essentials-technology-and-gadgets-illustration-featuring-laptop-printer-camera-tablet-image_3748458.jpg" class="d-block w-100 img-fluid" alt="Banner 3">
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselInicio" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselInicio" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
      </button>
    </div>

    <h1 class="fw-bold display-5">Bienvenido a <span class="text-primary">COMPUALFA</span></h1>
    <?php if(isLoggedIn()): ?>
      <p class="lead text-success">¡Hola <?php echo getUserName(); ?>! Gracias por ser parte de nuestra comunidad.</p>
    <?php endif; ?>
    <p class="lead">Tu destino número uno para la mejor tecnología y dispositivos electrónicos.<br>
      Explora nuestra amplia selección y encuentra lo que necesitas.
    </p>
    <a href="producto.php">
      <button type="button" class="btn btn-primary mb-5">Explorar Productos</button>
    </a>

    <div class="row text-start">
      <div class="col-md-4 mb-4">
        <div class="card p-3 shadow-sm">
          <h3 class="text-center">Calidad Garantizada</h3>
          <p class="text-center">Solo ofrecemos productos de las marcas más confiables y con la mejor calidad del mercado.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card p-3 shadow-sm">
          <h3 class="text-center">Precios Competitivos</h3>
          <p class="text-center">Encuentra las mejores ofertas y precios que se ajustan a tu presupuesto.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card p-3 shadow-sm">
          <h3 class="text-center">Soporte Excepcional</h3>
          <p class="text-center">Nuestro equipo está listo para ayudarte con cualquier duda o problema que tengas.</p>
        </div>
      </div>
    </div>

    <div class="accordion my-5" id="accordionInfo">
      <div class="accordion-item">
        <h2 class="accordion-header" id="headingOne">
          <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
            ¿Por qué elegir COMPUALFA?
          </button>
        </h2>
        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionInfo">
          <div class="accordion-body">
            Somos líderes en calidad, precios y soporte. ¡Tu satisfacción es nuestra prioridad!
          </div>
        </div>
      </div>
      <div class="accordion-item">
        <h2 class="accordion-header" id="headingTwo">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
            ¿Realizan envíos a todo el país?
          </button>
        </h2>
        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionInfo">
          <div class="accordion-body">
            Sí, hacemos envíos rápidos y seguros a cualquier ciudad de Colombia.
          </div>
        </div>
      </div>
    </div>

  </main>
</div>

<?php
$scripts = '
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const navbar = document.querySelector(".navbar-toggler");
if (navbar) {
    navbar.setAttribute("data-bs-toggle", "offcanvas");
    navbar.setAttribute("data-bs-target", "#offcanvasSidebar");
}

'.(isLoggedIn() ? 'Swal.fire({
  position: "top-end",
  icon: "success",
  title: "Bienvenido al sistema, '.getUserName().'",
  showConfirmButton: false,
  timer: 1900
});' : '').'
</script>
';

include '../includes/footer.php';
?>

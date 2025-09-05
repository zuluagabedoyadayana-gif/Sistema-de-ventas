<?php 
include '../config/config.php';

$titulo = 'COMPUALFA - Contacto';
$descripcion = 'Contáctanos para cualquier consulta sobre nuestros productos y servicios';

$mensaje_contacto = '';
$tipo_mensaje_contacto = '';

if($_POST) {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $mensaje = trim($_POST['mensaje']);
    
    if($nombre && $email && $mensaje) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contactos (nombre, email, mensaje) VALUES (?, ?, ?)");
            $stmt->execute([$nombre, $email, $mensaje]);
            
            $mensaje_contacto = '¡Tu mensaje ha sido enviado correctamente! Te responderemos pronto.';
            $tipo_mensaje_contacto = 'success';
        } catch(PDOException $e) {
            $mensaje_contacto = 'Error al enviar el mensaje. Por favor intenta de nuevo.';
            $tipo_mensaje_contacto = 'danger';
        }
    } else {
        $mensaje_contacto = 'Por favor completa todos los campos.';
        $tipo_mensaje_contacto = 'warning';
    }
}

include '../includes/header.php';
?>

  <main class="container my-5">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="card p-4 shadow-sm">
          <h2 class="text-center mb-3">Contáctanos</h2>
          <p class="text-center text-muted mb-4">
            ¿Tienes alguna pregunta, comentario o necesitas ayuda?<br>
            Estamos aquí para asistirte.
          </p>

          <?php if($mensaje_contacto): ?>
            <div class="alert alert-<?php echo $tipo_mensaje_contacto; ?> alert-dismissible fade show" role="alert">
              <?php echo $mensaje_contacto; ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          <?php endif; ?>

          <form method="POST">
            <div class="mb-3">
              <label for="nombre" class="form-label">Nombre Completo</label>
              <input type="text" name="nombre" class="form-control" id="nombre" placeholder="Tu nombre" required 
                     value="<?php echo isLoggedIn() ? getUserName() : ''; ?>">
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Correo Electrónico</label>
              <input type="email" name="email" class="form-control" id="email" placeholder="tu.correo@ejemplo.com" required>
            </div>
            <div class="mb-3">
              <label for="mensaje" class="form-label">Mensaje</label>
              <textarea name="mensaje" class="form-control" id="mensaje" rows="4" placeholder="Escribe tu mensaje aquí..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Enviar Mensaje</button>
          </form>

          <div class="mt-4 text-center small text-secondary">
            <div class="row">
              <div class="col-md-4 mb-3">
                <h6 class="fw-bold">📞 Teléfono</h6>
                <p><a href="tel:+573136939661" class="text-decoration-none">+57 313 693 9661</a></p>
              </div>
              <div class="col-md-4 mb-3">
                <h6 class="fw-bold">✉️ Email</h6>
                <p><a href="mailto:info@compualfa.com" class="text-decoration-none">info@compualfa.com</a></p>
              </div>
              <div class="col-md-4 mb-3">
                <h6 class="fw-bold">📍 Ubicación</h6>
                <p>Carmen de Viboral<br>Antioquia, Colombia</p>
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-md-6">
                <h6 class="fw-bold">🕒 Horario de Atención</h6>
                <p>Lunes a Sábado<br>8:00 AM - 6:00 PM</p>
              </div>
              <div class="col-md-6">
                <h6 class="fw-bold">💬 WhatsApp</h6>
                <p><a href="https://wa.me/573136939661" target="_blank" class="btn btn-success btn-sm">Chatear ahora</a></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row mt-5">
      <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
          <div class="card-body">
            <h5 class="card-title text-primary">🚚 Envíos</h5>
            <p class="card-text">Realizamos envíos a toda Colombia con tiempos de entrega de 1-3 días hábiles.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
          <div class="card-body">
            <h5 class="card-title text-primary">🔧 Soporte Técnico</h5>
            <p class="card-text">Ofrecemos soporte técnico especializado para todos nuestros productos.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
          <div class="card-body">
            <h5 class="card-title text-primary">🛡️ Garantía</h5>
            <p class="card-text">Todos nuestros productos cuentan con garantía oficial del fabricante.</p>
          </div>
        </div>
      </div>
    </div>
  </main>

<?php include '../includes/footer.php'; ?>
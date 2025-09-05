<?php 
include '../config/config.php';

if(isLoggedIn()) {
    redirect('../pages/inicio.php');
}

$titulo = 'COMPUALFA - Iniciar Sesión';
$descripcion = 'Inicia sesión en tu cuenta de COMPUALFA';
$body_class = 'bg-light';

$mensaje = '';
$tipo_mensaje = '';

if($_POST) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if(empty($email) || empty($password)) {
        $mensaje = 'Por favor ingresa tu email y contraseña';
        $tipo_mensaje = 'warning';
    } else {

        $stmt = $pdo->prepare("SELECT id, nombre, password FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();
        
        if($usuario && password_verify($password, $usuario['password'])) {

            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];

            $redirect = $_GET['redirect'] ?? '../pages/inicio.php';
            redirect($redirect);
        } else {
            $mensaje = 'Correo o contraseña incorrectos. <a href="registrarse.php">¿No tienes cuenta?</a>';
            $tipo_mensaje = 'danger';
        }
    }
}

include '../includes/header.php';
?>

  <main class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card p-4 shadow-lg" style="max-width: 450px; width: 100%;">
      <div class="text-center mb-4">
        <h2>Iniciar Sesión</h2>
        <p class="text-muted">Accede a tu cuenta de COMPUALFA</p>
      </div>

      <?php if($mensaje): ?>
        <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show" role="alert">
          <?php echo $mensaje; ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>
      
      <form method="POST" id="loginForm">
        <div class="mb-3">
          <label for="email" class="form-label">Correo Electrónico</label>
          <div class="input-group">
            <span class="input-group-text">📧</span>
            <input type="email" name="email" id="email" class="form-control" 
                   placeholder="tu.correo@ejemplo.com" required
                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
          </div>
        </div>
        
        <div class="mb-3">
          <label for="password" class="form-label">Contraseña</label>
          <div class="input-group">
            <span class="input-group-text">🔒</span>
            <input type="password" name="password" id="password" class="form-control" 
                   placeholder="Tu contraseña" required>
            <button type="button" class="btn btn-outline-secondary" id="togglePassword">
              👁️
            </button>
          </div>
        </div>
        
        <div class="mb-3 form-check">
          <input type="checkbox" class="form-check-input" id="recordar">
          <label class="form-check-label small" for="recordar">
            Recordar mi sesión
          </label>
        </div>
        
        <button type="submit" class="btn btn-primary w-100 mb-3" id="btnLogin">
          <span id="spinner" class="spinner-border spinner-border-sm d-none me-2"></span>
          Iniciar Sesión
        </button>
      </form>

      <div class="text-center mb-3">
        <a href="#" class="text-muted small text-decoration-none" data-bs-toggle="modal" data-bs-target="#modalRecuperar">
          ¿Olvidaste tu contraseña?
        </a>
      </div>

      <hr>
      <div class="text-center small">
        ¿No tienes cuenta? 
        <a href="registrarse.php" class="text-decoration-none fw-bold">Regístrate gratis</a>
      </div>
      
      <div class="mt-4 text-center">
        <p class="small text-muted mb-2">🎉 <strong>Beneficios de tener cuenta:</strong></p>
        <div class="row text-center small">
          <div class="col-4">
            <span class="text-success">💰</span><br>
            <small>Descuentos exclusivos</small>
          </div>
          <div class="col-4">
            <span class="text-primary">📦</span><br>
            <small>Historial de compras</small>
          </div>
          <div class="col-4">
            <span class="text-warning">⚡</span><br>
            <small>Soporte prioritario</small>
          </div>
        </div>
      </div>
    </div>
  </main>

  <div class="modal fade" id="modalRecuperar" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Recuperar Contraseña</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p>Para recuperar tu contraseña, contáctanos:</p>
          <ul class="list-unstyled">
            <li><strong>WhatsApp:</strong> <a href="https://wa.me/573136939661" target="_blank">+57 313 693 9661</a></li>
            <li><strong>Email:</strong> <a href="mailto:info@compualfa.com">info@compualfa.com</a></li>
          </ul>
          <p class="small text-muted">Te ayudaremos a recuperar el acceso a tu cuenta de forma segura.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          <a href="https://wa.me/573136939661" target="_blank" class="btn btn-success">
            Contactar por WhatsApp
          </a>
        </div>
      </div>
    </div>
  </div>

<?php 
$scripts = '
<script>
// Toggle password visibility
document.getElementById("togglePassword").addEventListener("click", function() {
    const password = document.getElementById("password");
    const type = password.getAttribute("type") === "password" ? "text" : "password";
    password.setAttribute("type", type);
    this.textContent = type === "password" ? "👁️" : "🙈";
});

// Form submission with loading
document.getElementById("loginForm").addEventListener("submit", function() {
    const spinner = document.getElementById("spinner");
    const btn = document.getElementById("btnLogin");
    
    spinner.classList.remove("d-none");
    btn.disabled = true;
    btn.innerHTML = "<span class=\"spinner-border spinner-border-sm me-2\"></span>Iniciando sesión...";
});

// Auto-focus en email al cargar
document.getElementById("email").focus();
</script>
';

include '../includes/footer.php';
?>
<?php 
include '../config/config.php';

if(isLoggedIn()) {
    redirect('../pages/inicio.php');
}

$titulo = 'COMPUALFA - Registrarse';
$descripcion = 'Crea tu cuenta en COMPUALFA y accede a ofertas exclusivas';
$body_class = 'bg-light';

$mensaje = '';
$tipo_mensaje = '';

if($_POST) {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if(empty($nombre) || empty($email) || empty($password)) {
        $mensaje = 'Todos los campos son obligatorios';
        $tipo_mensaje = 'warning';
    } elseif(strlen($password) < 6) {
        $mensaje = 'La contraseña debe tener al menos 6 caracteres';
        $tipo_mensaje = 'warning';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = 'Por favor ingresa un email válido';
        $tipo_mensaje = 'warning';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        
        if($stmt->rowCount() > 0) {
            $mensaje = 'Este correo ya está registrado. <a href="iniciosesion.php">¿Quieres iniciar sesión?</a>';
            $tipo_mensaje = 'warning';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
            try {
                $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
                if($stmt->execute([$nombre, $email, $password_hash])) {
                    $mensaje = '¡Cuenta creada exitosamente! <a href="iniciosesion.php">Iniciar sesión</a>';
                    $tipo_mensaje = 'success';
                } else {
                    $mensaje = 'Error al crear la cuenta. Intenta de nuevo.';
                    $tipo_mensaje = 'danger';
                }
            } catch(PDOException $e) {
                $mensaje = 'Error en el servidor. Intenta más tarde.';
                $tipo_mensaje = 'danger';
            }
        }
    }
}

include '../includes/header.php';
?>

  <main class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card p-4 shadow-lg" style="max-width: 450px; width: 100%;">
      <div class="text-center mb-4">
        <h2>Crear Cuenta</h2>
        <p class="text-muted">Únete a COMPUALFA y descubre ofertas exclusivas</p>
      </div>

      <?php if($mensaje): ?>
        <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show" role="alert">
          <?php echo $mensaje; ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <form method="POST" id="registroForm">
        <div class="mb-3">
          <label for="nombre" class="form-label">Nombre completo *</label>
          <div class="input-group">
            <span class="input-group-text">👤</span>
            <input type="text" name="nombre" id="nombre" class="form-control" 
                   placeholder="Tu nombre completo" required 
                   value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>">
          </div>
        </div>
        
        <div class="mb-3">
          <label for="email" class="form-label">Correo Electrónico *</label>
          <div class="input-group">
            <span class="input-group-text">📧</span>
            <input type="email" name="email" id="email" class="form-control" 
                   placeholder="tu.correo@ejemplo.com" required
                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
          </div>
        </div>
        
        <div class="mb-3">
          <label for="password" class="form-label">Contraseña *</label>
          <div class="input-group">
            <span class="input-group-text">🔒</span>
            <input type="password" name="password" id="password" class="form-control" 
                   placeholder="Mínimo 6 caracteres" minlength="6" required>
            <button type="button" class="btn btn-outline-secondary" id="togglePassword">
              👁️
            </button>
          </div>
          <div class="form-text">La contraseña debe tener al menos 6 caracteres</div>
        </div>
        
        <div class="mb-3 form-check">
          <input type="checkbox" class="form-check-input" id="terminos" required>
          <label class="form-check-label small" for="terminos">
            Acepto los <a href="#" data-bs-toggle="modal" data-bs-target="#modalTerminos">términos y condiciones</a>
          </label>
        </div>
        
        <button type="submit" class="btn btn-success w-100 mb-3" id="btnRegistro">
          <span id="spinner" class="spinner-border spinner-border-sm d-none me-2"></span>
          Crear mi cuenta
        </button>
      </form>

      <hr>
      <div class="text-center small">
        ¿Ya tienes cuenta? 
        <a href="iniciosesion.php" class="text-decoration-none fw-bold">Inicia sesión aquí</a>
      </div>
      
      <div class="text-center mt-3">
        <small class="text-muted">
          Al registrarte, podrás acceder a ofertas exclusivas y un mejor servicio personalizado.
        </small>
      </div>
    </div>
  </main>

  <div class="modal fade" id="modalTerminos" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Términos y Condiciones</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>1. Uso de la Plataforma</h6>
          <p>Al usar COMPUALFA, aceptas utilizar nuestros servicios de manera responsable.</p>
          
          <h6>2. Privacidad de Datos</h6>
          <p>Protegemos tu información personal conforme a nuestra política de privacidad.</p>
          
          <h6>3. Compras y Pagos</h6>
          <p>Todos los precios están sujetos a disponibilidad y pueden cambiar sin previo aviso.</p>
          
          <h6>4. Garantías</h6>
          <p>Ofrecemos garantía en todos nuestros productos según los términos del fabricante.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Entendido</button>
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
document.getElementById("registroForm").addEventListener("submit", function() {
    const spinner = document.getElementById("spinner");
    const btn = document.getElementById("btnRegistro");
    
    spinner.classList.remove("d-none");
    btn.disabled = true;
    btn.innerHTML = "<span class=\"spinner-border spinner-border-sm me-2\"></span>Creando cuenta...";
});

// Email validation feedback
document.getElementById("email").addEventListener("blur", function() {
    const email = this.value;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    if (email && !emailRegex.test(email)) {
        this.classList.add("is-invalid");
    } else {
        this.classList.remove("is-invalid");
    }
});
</script>
';

include '../includes/footer.php';
?>
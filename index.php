<?php
/**
 * Página principal de login del sistema
 */
include_once 'includes/sesiones.php';

// Si ya está logueado, redirigir al dashboard correspondiente
if (estaLogueado()) {
    if (esAprendiz()) {
        header('Location: dashboard_aprendiz.php');
    } else if (esInstructor()) {
        header('Location: dashboard_instructor.php');
    }
    exit();
}

$error = '';
$mensaje = '';

// Procesar formulario de login
if ($_POST) {
    $documento = trim($_POST['documento'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $tipoUsuario = $_POST['tipo_usuario'] ?? '';
    
    if (empty($documento) || empty($password) || empty($tipoUsuario)) {
        $error = 'Por favor complete todos los campos';
    } else {
        // Debug: mostrar datos recibidos
        error_log("Intentando login: documento=$documento, tipo=$tipoUsuario");
        
        if (iniciarSesion($documento, $password, $tipoUsuario)) {
            // Login exitoso, redirigir
            if ($tipoUsuario === 'aprendiz') {
                header('Location: dashboard_aprendiz.php');
            } else {
                header('Location: dashboard_instructor.php');
            }
            exit();
        } else {
            $error = 'Documento, contraseña o tipo de usuario incorrectos';
            error_log("Login fallido para: documento=$documento, tipo=$tipoUsuario");
        }
    }
}

$titulo = 'Iniciar Sesión';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?> - Sistema de Asistencia SENA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo-container">
                    <div class="logo-placeholder">
                        <span class="logo-text">SENA</span>
                    </div>
                </div>
                <h1 class="login-title">Sistema de Asistencia</h1>
                <p class="login-subtitle">Servicio Nacional de Aprendizaje</p>
            </div>
            
            <form class="login-form" method="POST" action="">
                <?php if ($error): ?>
                <div class="alert alert-error">
                    <span class="alert-icon">⚠️</span>
                    <?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>
                
                <?php if ($mensaje): ?>
                <div class="alert alert-success">
                    <span class="alert-icon">✅</span>
                    <?php echo htmlspecialchars($mensaje); ?>
                </div>
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="tipo_usuario" class="form-label">Tipo de Usuario</label>
                    <select id="tipo_usuario" name="tipo_usuario" class="form-select" required>
                        <option value="">Seleccione su tipo de usuario</option>
                        <option value="aprendiz" <?php echo (isset($_POST['tipo_usuario']) && $_POST['tipo_usuario'] === 'aprendiz') ? 'selected' : ''; ?>>
                            🎓 Aprendiz
                        </option>
                        <option value="instructor" <?php echo (isset($_POST['tipo_usuario']) && $_POST['tipo_usuario'] === 'instructor') ? 'selected' : ''; ?>>
                            👨‍🏫 Instructor
                        </option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="documento" class="form-label">Número de Documento</label>
                    <input 
                        type="text" 
                        id="documento" 
                        name="documento" 
                        class="form-input" 
                        placeholder="Ingrese su número de documento"
                        value="<?php echo htmlspecialchars($_POST['documento'] ?? ''); ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Contraseña</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-input" 
                        placeholder="Ingrese su contraseña"
                        required
                    >
                </div>
                
                <button type="submit" class="btn btn-primary btn-login">
                    <span class="btn-icon">🔐</span>
                    Iniciar Sesión
                </button>
            </form>
            
            <div class="login-footer">
                <div class="demo-credentials">
                    <h4>Credenciales de Prueba:</h4>
                    <div class="credentials-grid">
                        <div class="credential-item">
                            <strong>Aprendiz:</strong><br>
                            Doc: 1001234567<br>
                            Pass: aprendiz123
                        </div>
                        <div class="credential-item">
                            <strong>Instructor:</strong><br>
                            Doc: 12345678<br>
                            Pass: instructor123
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/script.js"></script>
</body>
</html>
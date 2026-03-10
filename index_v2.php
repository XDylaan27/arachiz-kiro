<?php
/**
 * Página principal de login/registro del sistema V2
 */
include_once 'includes/sesiones_v2.php';

// Si ya está logueado, redirigir al dashboard correspondiente
if (estaLogueado()) {
    if (esAprendiz()) {
        header('Location: dashboard_aprendiz_v2.php');
    } else if (esInstructor()) {
        header('Location: dashboard_instructor_v2.php');
    }
    exit();
}

$error = '';
$mensaje = '';
$modo = $_GET['modo'] ?? 'login'; // login o registro

// Procesar formulario de login
if ($_POST && isset($_POST['accion']) && $_POST['accion'] === 'login') {
    $documento = trim($_POST['documento'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if (empty($documento) || empty($password)) {
        $error = 'Por favor complete todos los campos';
    } else {
        if (iniciarSesionV2($documento, $password)) {
            // Login exitoso, redirigir
            if (esAprendiz()) {
                header('Location: dashboard_aprendiz_v2.php');
            } else {
                header('Location: dashboard_instructor_v2.php');
            }
            exit();
        } else {
            $error = 'Documento o contraseña incorrectos';
        }
    }
}

// Procesar formulario de registro
if ($_POST && isset($_POST['accion']) && $_POST['accion'] === 'registro') {
    $nombre = trim($_POST['nombre'] ?? '');
    $documento = trim($_POST['documento'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $password2 = trim($_POST['password2'] ?? '');
    $tipo = $_POST['tipo'] ?? '';
    
    if (empty($nombre) || empty($documento) || empty($password) || empty($tipo)) {
        $error = 'Por favor complete todos los campos obligatorios';
    } else if ($password !== $password2) {
        $error = 'Las contraseñas no coinciden';
    } else if (strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres';
    } else {
        $resultado = registrarUsuario([
            'nombre' => $nombre,
            'documento' => $documento,
            'email' => $email,
            'password' => $password,
            'tipo' => $tipo
        ]);
        
        if ($resultado['exito']) {
            $mensaje = 'Registro exitoso. Ahora puedes iniciar sesión';
            $modo = 'login';
        } else {
            $error = $resultado['mensaje'];
        }
    }
}

$titulo = $modo === 'login' ? 'Iniciar Sesión' : 'Registrarse';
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
            
            <!-- Tabs para cambiar entre login y registro -->
            <div class="login-tabs">
                <button class="tab-btn <?php echo $modo === 'login' ? 'active' : ''; ?>" 
                        onclick="window.location.href='index_v2.php?modo=login'">
                    Iniciar Sesión
                </button>
                <button class="tab-btn <?php echo $modo === 'registro' ? 'active' : ''; ?>" 
                        onclick="window.location.href='index_v2.php?modo=registro'">
                    Registrarse
                </button>
            </div>
            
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
            
            <?php if ($modo === 'login'): ?>
            <!-- Formulario de Login -->
            <form class="login-form" method="POST" action="">
                <input type="hidden" name="accion" value="login">
                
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
            
            <?php else: ?>
            <!-- Formulario de Registro -->
            <form class="login-form" method="POST" action="">
                <input type="hidden" name="accion" value="registro">
                
                <div class="form-group">
                    <label for="tipo" class="form-label">Tipo de Usuario *</label>
                    <select id="tipo" name="tipo" class="form-select" required>
                        <option value="">Seleccione su tipo de usuario</option>
                        <option value="aprendiz" <?php echo (isset($_POST['tipo']) && $_POST['tipo'] === 'aprendiz') ? 'selected' : ''; ?>>
                            🎓 Aprendiz
                        </option>
                        <option value="instructor" <?php echo (isset($_POST['tipo']) && $_POST['tipo'] === 'instructor') ? 'selected' : ''; ?>>
                            👨‍🏫 Instructor
                        </option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="nombre" class="form-label">Nombre Completo *</label>
                    <input 
                        type="text" 
                        id="nombre" 
                        name="nombre" 
                        class="form-input" 
                        placeholder="Ingrese su nombre completo"
                        value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="documento_reg" class="form-label">Número de Documento *</label>
                    <input 
                        type="text" 
                        id="documento_reg" 
                        name="documento" 
                        class="form-input" 
                        placeholder="Ingrese su número de documento"
                        value="<?php echo htmlspecialchars($_POST['documento'] ?? ''); ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label">Correo Electrónico</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-input" 
                        placeholder="correo@ejemplo.com"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="password_reg" class="form-label">Contraseña *</label>
                    <input 
                        type="password" 
                        id="password_reg" 
                        name="password" 
                        class="form-input" 
                        placeholder="Mínimo 6 caracteres"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="password2" class="form-label">Confirmar Contraseña *</label>
                    <input 
                        type="password" 
                        id="password2" 
                        name="password2" 
                        class="form-input" 
                        placeholder="Repita su contraseña"
                        required
                    >
                </div>
                
                <button type="submit" class="btn btn-primary btn-login">
                    <span class="btn-icon">✨</span>
                    Registrarse
                </button>
            </form>
            <?php endif; ?>
            
            <div class="login-footer">
                <div class="demo-credentials">
                    <h4>🔐 Usuarios de Prueba:</h4>
                    <div class="credentials-grid">
                        <div class="credential-item">
                            <strong>Instructor:</strong><br>
                            Doc: 12345678<br>
                            Pass: instructor123
                        </div>
                        <div class="credential-item">
                            <strong>Aprendiz:</strong><br>
                            Doc: 1001234567<br>
                            Pass: aprendiz123
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <style>
    .login-tabs {
        display: flex;
        border-bottom: 2px solid #e9ecef;
        margin-bottom: 20px;
    }
    
    .tab-btn {
        flex: 1;
        padding: 15px;
        border: none;
        background: transparent;
        color: var(--color-gris-medio);
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        border-bottom: 3px solid transparent;
        transition: var(--transicion);
    }
    
    .tab-btn:hover {
        color: var(--color-sena-verde);
    }
    
    .tab-btn.active {
        color: var(--color-sena-verde);
        border-bottom-color: var(--color-sena-verde);
    }
    </style>
    
    <script src="assets/js/script.js"></script>
</body>
</html>
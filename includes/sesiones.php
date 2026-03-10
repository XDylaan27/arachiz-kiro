<?php
/**
 * Manejo de sesiones del sistema
 * Funciones para login, logout y verificación de sesiones
 */

// Iniciar sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Verificar si el usuario está logueado
 */
function estaLogueado() {
    return isset($_SESSION['usuario_id']) && isset($_SESSION['tipo_usuario']);
}

/**
 * Verificar si el usuario es aprendiz
 */
function esAprendiz() {
    return estaLogueado() && $_SESSION['tipo_usuario'] === 'aprendiz';
}

/**
 * Verificar si el usuario es instructor
 */
function esInstructor() {
    return estaLogueado() && $_SESSION['tipo_usuario'] === 'instructor';
}

/**
 * Obtener datos del usuario actual
 */
function obtenerUsuarioActual() {
    if (!estaLogueado()) {
        return null;
    }
    
    // Incluir datos
    include_once __DIR__ . '/datos.php';
    
    if (esAprendiz()) {
        return isset($aprendices[$_SESSION['usuario_id']]) ? $aprendices[$_SESSION['usuario_id']] : null;
    } else if (esInstructor()) {
        return isset($instructores[$_SESSION['usuario_id']]) ? $instructores[$_SESSION['usuario_id']] : null;
    }
    
    return null;
}

/**
 * Iniciar sesión de usuario
 */
function iniciarSesion($documento, $password, $tipoUsuario) {
    // Incluir datos y hacer las variables globales disponibles
    include_once __DIR__ . '/datos.php';
    
    if ($tipoUsuario === 'aprendiz') {
        foreach ($aprendices as $id => $aprendiz) {
            if ($aprendiz['documento'] === $documento && $aprendiz['password'] === $password) {
                $_SESSION['usuario_id'] = $id;
                $_SESSION['tipo_usuario'] = 'aprendiz';
                $_SESSION['nombre'] = $aprendiz['nombre'];
                $_SESSION['ficha'] = $aprendiz['ficha'];
                return true;
            }
        }
    } else if ($tipoUsuario === 'instructor') {
        foreach ($instructores as $id => $instructor) {
            if ($instructor['documento'] === $documento && $instructor['password'] === $password) {
                $_SESSION['usuario_id'] = $id;
                $_SESSION['tipo_usuario'] = 'instructor';
                $_SESSION['nombre'] = $instructor['nombre'];
                $_SESSION['fichas'] = $instructor['fichas'];
                return true;
            }
        }
    }
    
    return false;
}

/**
 * Cerrar sesión
 */
function cerrarSesion() {
    session_destroy();
    header('Location: index.php');
    exit();
}

/**
 * Redirigir si no está logueado
 */
function requiereLogin() {
    if (!estaLogueado()) {
        header('Location: index.php');
        exit();
    }
}

/**
 * Redirigir si no es aprendiz
 */
function requiereAprendiz() {
    requiereLogin();
    if (!esAprendiz()) {
        header('Location: index.php');
        exit();
    }
}

/**
 * Redirigir si no es instructor
 */
function requiereInstructor() {
    requiereLogin();
    if (!esInstructor()) {
        header('Location: index.php');
        exit();
    }
}

/**
 * Generar código único para registro de asistencia
 */
function generarCodigoAsistencia() {
    return strtoupper(substr(md5(date('Y-m-d H:i') . rand()), 0, 8));
}

/**
 * Verificar código de asistencia
 */
function verificarCodigoAsistencia($codigo) {
    // El código es válido por 5 minutos
    $codigoValido = strtoupper(substr(md5(date('Y-m-d H:i') . rand()), 0, 8));
    return $codigo === $codigoValido;
}
?>
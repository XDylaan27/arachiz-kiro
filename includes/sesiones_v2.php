<?php
/**
 * Sistema de sesiones versión 2
 * Compatible con la nueva estructura de datos
 */

// Incluir configuración
if (file_exists(__DIR__ . '/../config.php')) {
    include_once __DIR__ . '/../config.php';
}

// Iniciar sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Incluir datos una sola vez
if (!defined('DATOS_CARGADOS')) {
    include_once __DIR__ . '/datos_nuevo.php';
}

// Incluir funciones de fichas para obtenerFichaPorCodigo
if (!function_exists('obtenerFichaPorCodigo')) {
    include_once __DIR__ . '/funciones_fichas.php';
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
    
    return obtenerUsuarioPorDocumento($_SESSION['documento']);
}

/**
 * Iniciar sesión de usuario
 */
function iniciarSesionV2($documento, $password) {
    $usuarios = obtenerDatos(__DIR__ . '/../data/usuarios.json');
    
    foreach ($usuarios as $usuario) {
        if ($usuario['documento'] === $documento && $usuario['password'] === $password) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['documento'] = $usuario['documento'];
            $_SESSION['tipo_usuario'] = $usuario['tipo'];
            $_SESSION['nombre'] = $usuario['nombre'];
            
            if ($usuario['tipo'] === 'aprendiz' && isset($usuario['ficha'])) {
                $_SESSION['ficha'] = $usuario['ficha'];
            }
            
            return true;
        }
    }
    
    return false;
}

/**
 * Registrar nuevo usuario
 */
function registrarUsuario($datos) {
    $usuarios = obtenerDatos(__DIR__ . '/../data/usuarios.json');
    
    // Verificar si el documento ya existe
    foreach ($usuarios as $usuario) {
        if ($usuario['documento'] === $datos['documento']) {
            return ['exito' => false, 'mensaje' => 'El documento ya está registrado'];
        }
    }
    
    $nuevoUsuario = [
        'id' => 'user_' . uniqid(),
        'documento' => $datos['documento'],
        'password' => $datos['password'],
        'nombre' => $datos['nombre'],
        'tipo' => $datos['tipo'],
        'email' => $datos['email'] ?? '',
        'ficha' => null,
        'fecha_registro' => date('Y-m-d H:i:s')
    ];
    
    $usuarios[] = $nuevoUsuario;
    guardarDatos(__DIR__ . '/../data/usuarios.json', $usuarios);
    
    return ['exito' => true, 'mensaje' => 'Usuario registrado exitosamente', 'usuario' => $nuevoUsuario];
}

/**
 * Cerrar sesión
 */
function cerrarSesion() {
    session_destroy();
    header('Location: index_v2.php');
    exit();
}

/**
 * Redirigir si no está logueado
 */
function requiereLogin() {
    if (!estaLogueado()) {
        header('Location: index_v2.php');
        exit();
    }
}

/**
 * Redirigir si no es aprendiz
 */
function requiereAprendiz() {
    requiereLogin();
    if (!esAprendiz()) {
        header('Location: index_v2.php');
        exit();
    }
}

/**
 * Redirigir si no es instructor
 */
function requiereInstructor() {
    requiereLogin();
    if (!esInstructor()) {
        header('Location: index_v2.php');
        exit();
    }
}

/**
 * Verificar si el usuario actual es administrador de una ficha
 */
function esAdministradorActual($codigoFicha) {
    if (!estaLogueado()) {
        return false;
    }
    return esAdministradorDeFicha($_SESSION['documento'], $codigoFicha);
}

/**
 * Obtener ficha del usuario actual (si es aprendiz)
 */
function obtenerFichaActual() {
    if (!esAprendiz()) {
        return null;
    }
    
    $usuario = obtenerUsuarioActual();
    if ($usuario && isset($usuario['ficha']) && $usuario['ficha']) {
        return obtenerFichaPorCodigo($usuario['ficha']);
    }
    
    return null;
}

/**
 * Obtener fichas donde el instructor actual dicta
 */
function obtenerFichasActuales() {
    if (!esInstructor()) {
        return [];
    }
    
    $documentoInstructor = $_SESSION['documento'];
    $codigosFichas = obtenerFichasDeInstructor($documentoInstructor);
    
    $fichas = [];
    foreach ($codigosFichas as $codigo) {
        $ficha = obtenerFichaPorCodigo($codigo);
        if ($ficha) {
            $fichas[] = $ficha;
        }
    }
    
    return $fichas;
}
?>
<?php
/**
 * Configuración del sistema
 */

// Configuración de errores para desarrollo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Configuración de zona horaria
date_default_timezone_set('America/Bogota');

// Configuración de sesiones
ini_set('session.cookie_lifetime', 3600); // 1 hora
ini_set('session.gc_maxlifetime', 3600);

// Configuración de archivos
ini_set('upload_max_filesize', '5M');
ini_set('post_max_size', '5M');

// Constantes del sistema
define('SISTEMA_NOMBRE', 'Sistema de Asistencia SENA');
define('SISTEMA_VERSION', '1.0');
define('SISTEMA_AUTOR', 'SENA');

// Rutas del sistema
define('RUTA_BASE', __DIR__);
define('RUTA_DATA', RUTA_BASE . '/data/');
define('RUTA_UPLOADS', RUTA_BASE . '/uploads/');
define('RUTA_INCLUDES', RUTA_BASE . '/includes/');

// Crear directorios si no existen
if (!is_dir(RUTA_DATA)) {
    mkdir(RUTA_DATA, 0777, true);
}

if (!is_dir(RUTA_UPLOADS)) {
    mkdir(RUTA_UPLOADS, 0777, true);
}

if (!is_dir(RUTA_UPLOADS . 'excusas/')) {
    mkdir(RUTA_UPLOADS . 'excusas/', 0777, true);
}

// Función para debug
function debug($data, $die = false) {
    echo '<pre>';
    print_r($data);
    echo '</pre>';
    if ($die) die();
}

// Función para log de errores
function logError($mensaje) {
    $fecha = date('Y-m-d H:i:s');
    $log = "[$fecha] $mensaje" . PHP_EOL;
    file_put_contents(RUTA_BASE . '/error.log', $log, FILE_APPEND);
}
?>
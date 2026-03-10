<?php
/**
 * Cerrar sesión del usuario
 */
include_once 'includes/sesiones_v2.php';

// Verificar que el usuario esté logueado
if (!estaLogueado()) {
    header('Location: index_v2.php');
    exit();
}

// Cerrar sesión
cerrarSesion();
?>
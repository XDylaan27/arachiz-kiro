<?php
/**
 * Cerrar sesión del usuario
 */
include_once 'includes/sesiones.php';

// Verificar que el usuario esté logueado
if (!estaLogueado()) {
    header('Location: index.php');
    exit();
}

// Cerrar sesión
cerrarSesion();
?>
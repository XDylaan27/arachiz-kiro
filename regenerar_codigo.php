<?php
/**
 * Regenerar Código de Invitación
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_fichas.php';

requiereInstructor();

$usuario = obtenerUsuarioActual();
$codigoFicha = $_GET['ficha'] ?? '';
$tipo = $_GET['tipo'] ?? '';

if (empty($codigoFicha) || empty($tipo)) {
    die('Parámetros inválidos');
}

$resultado = regenerarCodigoInvitacion($codigoFicha, $tipo, $usuario['documento']);

if ($resultado['exito']) {
    header('Location: ver_ficha.php?codigo=' . $codigoFicha . '&mensaje=' . urlencode($resultado['mensaje']));
} else {
    header('Location: ver_ficha.php?codigo=' . $codigoFicha . '&error=' . urlencode($resultado['mensaje']));
}
exit();
?>
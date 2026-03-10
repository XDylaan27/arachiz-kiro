<?php
/**
 * Eliminar Aprendiz de Ficha
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_fichas.php';

requiereInstructor();

$usuario = obtenerUsuarioActual();
$documentoAprendiz = $_GET['documento'] ?? '';
$codigoFicha = $_GET['ficha'] ?? '';

if (empty($documentoAprendiz) || empty($codigoFicha)) {
    die('Parámetros inválidos');
}

$resultado = eliminarAprendizDeFicha($documentoAprendiz, $codigoFicha, $usuario['documento']);

if ($resultado['exito']) {
    header('Location: ver_ficha.php?codigo=' . $codigoFicha . '&mensaje=' . urlencode($resultado['mensaje']));
} else {
    header('Location: ver_ficha.php?codigo=' . $codigoFicha . '&error=' . urlencode($resultado['mensaje']));
}
exit();
?>
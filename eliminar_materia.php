<?php
/**
 * Eliminar Materia de Ficha
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_fichas.php';

requiereInstructor();

$usuario = obtenerUsuarioActual();
$idMateria = $_GET['id'] ?? '';
$codigoFicha = $_GET['ficha'] ?? '';

if (empty($idMateria) || empty($codigoFicha)) {
    die('Parámetros inválidos');
}

$resultado = eliminarMateria($idMateria, $codigoFicha, $usuario['documento']);

if ($resultado['exito']) {
    header('Location: agregar_materia.php?ficha=' . $codigoFicha . '&mensaje=' . urlencode($resultado['mensaje']));
} else {
    header('Location: agregar_materia.php?ficha=' . $codigoFicha . '&error=' . urlencode($resultado['mensaje']));
}
exit();
?>
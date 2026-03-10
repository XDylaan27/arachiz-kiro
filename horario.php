<?php
/**
 * Redirección a horario V2
 */
session_start();
if (isset($_SESSION['tipo_usuario'])) {
    if ($_SESSION['tipo_usuario'] === 'aprendiz') {
        header('Location: horario_aprendiz.php');
    } else {
        header('Location: horario_instructor.php');
    }
} else {
    header('Location: index_v2.php');
}
exit();
?>

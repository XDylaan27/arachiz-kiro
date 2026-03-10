<?php
/**
 * Redirección a excusas V2
 */
session_start();
if (isset($_SESSION['tipo_usuario'])) {
    if ($_SESSION['tipo_usuario'] === 'aprendiz') {
        header('Location: mis_excusas.php');
    } else {
        header('Location: mis_materias_instructor.php');
    }
} else {
    header('Location: index_v2.php');
}
exit();
?>

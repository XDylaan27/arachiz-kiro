<?php
/**
 * Redirección a materias V2
 */
session_start();
if (isset($_SESSION['tipo_usuario'])) {
    if ($_SESSION['tipo_usuario'] === 'aprendiz') {
        header('Location: mis_materias.php');
    } else {
        header('Location: mis_materias_instructor.php');
    }
} else {
    header('Location: index_v2.php');
}
exit();
?>

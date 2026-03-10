<?php
/**
 * Redirección al dashboard V2
 */
session_start();
if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'instructor') {
    header('Location: dashboard_instructor_v2.php');
} else {
    header('Location: index_v2.php');
}
exit();
?>

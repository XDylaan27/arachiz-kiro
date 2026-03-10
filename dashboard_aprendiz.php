<?php
/**
 * Redirección al dashboard V2
 */
session_start();
if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'aprendiz') {
    header('Location: dashboard_aprendiz_v2.php');
} else {
    header('Location: index_v2.php');
}
exit();
?>

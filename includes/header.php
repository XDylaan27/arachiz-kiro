<?php
/**
 * Header común para todas las páginas
 */
// No incluir sesiones aquí, ya se incluyen en cada página
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titulo) ? $titulo . ' - ' : ''; ?>Sistema de Asistencia SENA</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/x-icon" href="assets/media/favicon.ico">
</head>
<body>
    <?php if (estaLogueado()): ?>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <div class="logo-placeholder">
                    <span class="logo-text">SENA</span>
                </div>
                <span class="nav-title">Sistema de Asistencia</span>
            </div>
            
            <div class="nav-menu">
                <?php if (esAprendiz()): ?>
                    <a href="dashboard_aprendiz_v2.php" class="nav-link">
                        <span class="nav-icon">🏠</span>
                        Dashboard
                    </a>
                    <a href="horario_aprendiz.php" class="nav-link">
                        <span class="nav-icon">📅</span>
                        Mi Horario
                    </a>
                    <a href="mis_materias.php" class="nav-link">
                        <span class="nav-icon">📚</span>
                        Mis Materias
                    </a>
                    <a href="mis_excusas.php" class="nav-link">
                        <span class="nav-icon">📝</span>
                        Mis Excusas
                    </a>
                <?php elseif (esInstructor()): ?>
                    <a href="dashboard_instructor_v2.php" class="nav-link">
                        <span class="nav-icon">🏠</span>
                        Dashboard
                    </a>
                    <a href="mis_fichas.php" class="nav-link">
                        <span class="nav-icon">👥</span>
                        Mis Fichas
                    </a>
                    <a href="mis_materias_instructor.php" class="nav-link">
                        <span class="nav-icon">📚</span>
                        Mis Materias
                    </a>
                    <a href="horario_instructor.php" class="nav-link">
                        <span class="nav-icon">📅</span>
                        Horario
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="nav-user">
                <div class="user-info">
                    <span class="user-name"><?php echo $_SESSION['nombre']; ?></span>
                    <span class="user-type"><?php echo ucfirst($_SESSION['tipo_usuario']); ?></span>
                </div>
                <a href="logout.php" class="btn-logout">
                    <span class="nav-icon">🚪</span>
                    Salir
                </a>
            </div>
        </div>
    </nav>
    <?php endif; ?>
    
    <main class="main-content">
        <?php if (isset($mostrarTitulo) && $mostrarTitulo && isset($titulo)): ?>
        <div class="page-header">
            <h1 class="page-title"><?php echo $titulo; ?></h1>
            <?php if (isset($subtitulo)): ?>
            <p class="page-subtitle"><?php echo $subtitulo; ?></p>
            <?php endif; ?>
        </div>
        <?php endif; ?>
<?php
/**
 * Header común para todas las páginas
 */
include_once 'sesiones.php';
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
                <img src="assets/media/logo-sena.png" alt="SENA" class="logo">
                <span class="nav-title">Sistema de Asistencia</span>
            </div>
            
            <div class="nav-menu">
                <?php if (esAprendiz()): ?>
                    <a href="dashboard_aprendiz.php" class="nav-link">
                        <span class="nav-icon">🏠</span>
                        Dashboard
                    </a>
                    <a href="horario.php" class="nav-link">
                        <span class="nav-icon">📅</span>
                        Mi Horario
                    </a>
                    <a href="asistencia.php" class="nav-link">
                        <span class="nav-icon">✅</span>
                        Registrar Asistencia
                    </a>
                    <a href="excusas.php" class="nav-link">
                        <span class="nav-icon">📝</span>
                        Mis Excusas
                    </a>
                <?php elseif (esInstructor()): ?>
                    <a href="dashboard_instructor.php" class="nav-link">
                        <span class="nav-icon">🏠</span>
                        Dashboard
                    </a>
                    <a href="fichas.php" class="nav-link">
                        <span class="nav-icon">👥</span>
                        Mis Fichas
                    </a>
                    <a href="aprendices.php" class="nav-link">
                        <span class="nav-icon">🎓</span>
                        Aprendices
                    </a>
                    <a href="asistencia.php" class="nav-link">
                        <span class="nav-icon">📊</span>
                        Asistencias
                    </a>
                    <a href="excusas.php" class="nav-link">
                        <span class="nav-icon">📋</span>
                        Excusas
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
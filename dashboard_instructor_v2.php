<?php
/**
 * Dashboard del Instructor V2
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_fichas.php';

requiereInstructor();

$usuario = obtenerUsuarioActual();
$fichas = obtenerFichasActuales();

// Si no tiene fichas, mostrar mensaje
if (empty($fichas)) {
    $titulo = 'Bienvenido';
    $mostrarTitulo = true;
    include_once 'includes/header.php';
    ?>
    
    <div class="welcome-container">
        <div class="welcome-card">
            <div class="welcome-icon">👨‍🏫</div>
            <h2>¡Bienvenido, <?php echo $usuario['nombre']; ?>!</h2>
            <p>Para comenzar, puedes crear una nueva ficha o unirte a una existente.</p>
            
            <div class="welcome-actions">
                <a href="gestionar_ficha.php?accion=crear" class="btn btn-primary btn-large">
                    <span class="btn-icon">➕</span>
                    Crear Nueva Ficha
                </a>
                <a href="gestionar_ficha.php?accion=unirse" class="btn btn-secondary btn-large">
                    <span class="btn-icon">🔗</span>
                    Unirse a una Ficha
                </a>
            </div>
        </div>
    </div>
    
    <style>
    .welcome-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 60vh;
    }
    
    .welcome-card {
        background: var(--color-blanco);
        padding: 50px;
        border-radius: var(--radio-borde);
        box-shadow: var(--sombra-media);
        text-align: center;
        max-width: 600px;
    }
    
    .welcome-icon {
        font-size: 80px;
        margin-bottom: 20px;
    }
    
    .welcome-card h2 {
        color: var(--color-sena-verde);
        margin-bottom: 15px;
    }
    
    .welcome-card p {
        color: var(--color-gris-medio);
        margin-bottom: 25px;
    }
    
    .welcome-actions {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .btn-large {
        padding: 15px 30px;
        font-size: 18px;
    }
    </style>
    
    <?php
    include_once 'includes/footer.php';
    exit();
}

// Calcular estadísticas
$totalFichas = count($fichas);
$totalAprendices = 0;
$totalMaterias = 0;
$fichasAdministradas = 0;

foreach ($fichas as $ficha) {
    $aprendices = obtenerAprendicesDeFicha($ficha['codigo']);
    $totalAprendices += count($aprendices);
    
    $materias = obtenerMateriasDeFicha($ficha['codigo']);
    foreach ($materias as $materia) {
        $docInstructor = $materia['documento_instructor'] ?? $materia['instructor'] ?? '';
        if ($docInstructor === $usuario['documento']) {
            $totalMaterias++;
        }
    }
    
    if (esAdministradorActual($ficha['codigo'])) {
        $fichasAdministradas++;
    }
}

// Obtener asistencias de hoy
$asistenciasData = obtenerDatos(__DIR__ . '/data/asistencias.json');
$asistenciasHoy = array_filter($asistenciasData, function($asistencia) {
    return $asistencia['fecha'] === date('Y-m-d');
});

$titulo = 'Dashboard del Instructor';
$mostrarTitulo = true;
$subtitulo = 'Bienvenido, ' . $usuario['nombre'];
include_once 'includes/header.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-icon">👥</span>
        <div class="stat-number"><?php echo $totalFichas; ?></div>
        <div class="stat-label">Fichas</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">👑</span>
        <div class="stat-number"><?php echo $fichasAdministradas; ?></div>
        <div class="stat-label">Administradas</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">📖</span>
        <div class="stat-number"><?php echo $totalMaterias; ?></div>
        <div class="stat-label">Mis Materias</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">✅</span>
        <div class="stat-number"><?php echo count($asistenciasHoy); ?></div>
        <div class="stat-label">Asistencias Hoy</div>
    </div>
</div>

<div class="cards-grid">
    <!-- Mis Fichas -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">📚 Mis Fichas</h3>
        </div>
        <div class="card-body">
            <div class="fichas-lista">
                <?php foreach ($fichas as $ficha): ?>
                <div class="ficha-item-dash">
                    <div class="ficha-info-dash">
                        <h4><?php echo $ficha['numero_ficha']; ?></h4>
                        <p><?php echo $ficha['regional']; ?></p>
                        <small><?php echo ucfirst($ficha['nivel']); ?> - <?php echo ucfirst($ficha['jornada']); ?></small>
                        <?php if (esAdministradorActual($ficha['codigo'])): ?>
                        <span class="badge badge-admin">👑 Administrador</span>
                        <?php endif; ?>
                    </div>
                    <a href="ver_ficha.php?codigo=<?php echo $ficha['codigo']; ?>" class="btn-ver-ficha">
                        Ver →
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <!-- Acciones Rápidas -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">⚡ Acciones Rápidas</h3>
        </div>
        <div class="card-body">
            <a href="gestionar_ficha.php?accion=crear" class="btn btn-primary" style="width: 100%; margin-bottom: 10px;">
                <span class="btn-icon">➕</span>
                Crear Nueva Ficha
            </a>
            <a href="gestionar_ficha.php?accion=unirse" class="btn btn-secondary" style="width: 100%; margin-bottom: 10px;">
                <span class="btn-icon">🔗</span>
                Unirse a Ficha
            </a>
            <a href="mis_materias_instructor.php" class="btn btn-secondary" style="width: 100%; margin-bottom: 10px;">
                <span class="btn-icon">📖</span>
                Ver Mis Materias
            </a>
            <a href="horario_instructor.php" class="btn btn-secondary" style="width: 100%;">
                <span class="btn-icon">📅</span>
                Mi Horario
            </a>
        </div>
    </div>
</div>

<!-- Mis Materias Resumen -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">📖 Resumen de Mis Materias</h3>
    </div>
    <div class="card-body">
        <?php if ($totalMaterias === 0): ?>
        <p class="text-center">No tienes materias asignadas aún</p>
        <?php else: ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Materia</th>
                        <th>Ficha</th>
                        <th>Tipo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($fichas as $ficha): ?>
                        <?php 
                        $materias = obtenerMateriasDeFicha($ficha['codigo']);
                        foreach ($materias as $materia): 
                            $docInstructor = $materia['documento_instructor'] ?? $materia['instructor'] ?? '';
                            if ($docInstructor === $usuario['documento']):
                        ?>
                        <tr>
                            <td><strong><?php echo $materia['nombre']; ?></strong></td>
                            <td><?php echo $ficha['numero_ficha']; ?></td>
                            <td>
                                <span class="badge badge-<?php echo $materia['tipo']; ?>">
                                    <?php echo $materia['tipo'] === 'tecnica' ? '📘 Técnica' : '📗 Transversal'; ?>
                                </span>
                            </td>
                            <td>
                                <a href="materia_detalle.php?id=<?php echo $materia['id']; ?>" class="btn btn-sm">
                                    Ver Detalles
                                </a>
                            </td>
                        </tr>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.fichas-lista {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.ficha-item-dash {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px;
    background: var(--color-gris-claro);
    border-radius: var(--radio-borde);
    transition: var(--transicion);
}

.ficha-item-dash:hover {
    background: #e9ecef;
}

.ficha-info-dash h4 {
    margin: 0 0 5px 0;
    color: var(--color-sena-verde);
}

.ficha-info-dash p {
    margin: 0 0 3px 0;
    color: var(--color-gris-oscuro);
}

.ficha-info-dash small {
    color: var(--color-gris-medio);
    font-size: 12px;
}

.badge-admin {
    display: inline-block;
    margin-top: 5px;
    padding: 3px 8px;
    background: #ffc107;
    color: #856404;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
}

.btn-ver-ficha {
    padding: 8px 16px;
    background: var(--color-sena-verde);
    color: white;
    text-decoration: none;
    border-radius: 5px;
    transition: var(--transicion);
}

.btn-ver-ficha:hover {
    background: var(--color-sena-verde-oscuro);
}

.btn-sm {
    padding: 6px 12px;
    font-size: 14px;
}
</style>

<?php include_once 'includes/footer.php'; ?>
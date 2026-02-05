<?php
/**
 * Dashboard del Aprendiz
 */
include_once 'includes/sesiones.php';
include_once 'includes/datos.php';

// Verificar que sea aprendiz
requiereAprendiz();

$usuario = obtenerUsuarioActual();
$ficha = $fichas[$usuario['ficha']];
$programa = $programas[$ficha['programa']];

// Obtener datos de asistencia
$asistenciasData = obtenerDatos(__DIR__ . '/data/asistencias.json');
$misAsistencias = array_filter($asistenciasData, function($asistencia) use ($usuario) {
    return $asistencia['documento'] === $usuario['documento'];
});

// Calcular estadísticas
$totalClases = 20; // Simulado
$clasesAsistidas = count($misAsistencias);
$porcentajeAsistencia = $totalClases > 0 ? round(($clasesAsistidas / $totalClases) * 100, 1) : 0;

$titulo = 'Dashboard del Aprendiz';
$mostrarTitulo = true;
$subtitulo = 'Bienvenido, ' . $usuario['nombre'];

include_once 'includes/header.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-icon">📚</span>
        <div class="stat-number"><?php echo $ficha['codigo']; ?></div>
        <div class="stat-label">Mi Ficha</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">✅</span>
        <div class="stat-number"><?php echo $clasesAsistidas; ?></div>
        <div class="stat-label">Clases Asistidas</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">📊</span>
        <div class="stat-number"><?php echo $porcentajeAsistencia; ?>%</div>
        <div class="stat-label">Asistencia</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">🕐</span>
        <div class="stat-number" id="reloj-tiempo">--:--:--</div>
        <div class="stat-label">Hora Actual</div>
    </div>
</div>

<div class="cards-grid">
    <!-- Información del Programa -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Mi Programa</h3>
        </div>
        <div class="card-body">
            <h4><?php echo $programa['nombre']; ?></h4>
            <p><strong>Duración:</strong> <?php echo $programa['duracion']; ?></p>
            <p><strong>Jornada:</strong> <?php echo $ficha['jornada']; ?></p>
            <p><strong>Instructor:</strong> <?php echo $instructores[$ficha['instructor']]['nombre']; ?></p>
        </div>
    </div>
    
    <!-- Materias -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Mis Materias</h3>
        </div>
        <div class="card-body">
            <?php foreach ($programa['materias'] as $materia): ?>
            <div class="materia-item">
                <span class="materia-icon">📖</span>
                <?php echo $materia; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Acciones Rápidas -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Acciones Rápidas</h3>
        </div>
        <div class="card-body">
            <a href="asistencia.php" class="btn btn-primary" style="width: 100%; margin-bottom: 10px;">
                <span class="btn-icon">✅</span>
                Registrar Asistencia
            </a>
            <a href="horario.php" class="btn btn-secondary" style="width: 100%; margin-bottom: 10px;">
                <span class="btn-icon">📅</span>
                Ver Mi Horario
            </a>
            <a href="excusas.php" class="btn btn-secondary" style="width: 100%;">
                <span class="btn-icon">📝</span>
                Enviar Excusa
            </a>
        </div>
    </div>
</div>

<!-- Historial de Asistencia Reciente -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Historial de Asistencia Reciente</h3>
    </div>
    <div class="card-body">
        <?php if (empty($misAsistencias)): ?>
        <p class="text-center">No hay registros de asistencia aún.</p>
        <?php else: ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Materia</th>
                        <th>Método</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $asistenciasRecientes = array_slice(array_reverse($misAsistencias), 0, 5);
                    foreach ($asistenciasRecientes as $asistencia): 
                    ?>
                    <tr>
                        <td><?php echo date('d/m/Y', strtotime($asistencia['fecha'])); ?></td>
                        <td><?php echo $asistencia['hora']; ?></td>
                        <td><?php echo $asistencia['materia'] ?? 'General'; ?></td>
                        <td>
                            <span class="badge badge-<?php echo $asistencia['metodo']; ?>">
                                <?php echo ucfirst($asistencia['metodo']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-success">Presente</span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.materia-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 0;
    border-bottom: 1px solid #e9ecef;
}

.materia-item:last-child {
    border-bottom: none;
}

.materia-icon {
    font-size: 18px;
}

.btn-secondary {
    background-color: var(--color-gris-medio);
    color: var(--color-blanco);
}

.btn-secondary:hover {
    background-color: var(--color-gris-oscuro);
}

.badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
}

.badge-success {
    background-color: var(--color-exito);
    color: white;
}

.badge-facial {
    background-color: #17a2b8;
    color: white;
}

.badge-qr {
    background-color: #6f42c1;
    color: white;
}

.badge-huella {
    background-color: #fd7e14;
    color: white;
}

.badge-codigo {
    background-color: #20c997;
    color: white;
}

.text-center {
    text-align: center;
    color: var(--color-gris-medio);
    padding: 20px;
}
</style>

<?php include_once 'includes/footer.php'; ?>
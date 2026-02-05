<?php
/**
 * Dashboard del Instructor
 */
include_once 'includes/sesiones.php';
include_once 'includes/datos.php';

// Verificar que sea instructor
requiereInstructor();

$usuario = obtenerUsuarioActual();

// Obtener datos de asistencia y excusas
$asistenciasData = obtenerDatos(__DIR__ . '/data/asistencias.json');
$excusasData = obtenerDatos(__DIR__ . '/data/excusas.json');

// Calcular estadísticas
$totalAprendices = 0;
$fichasInstructor = [];
foreach ($usuario['fichas'] as $codigoFicha) {
    $fichasInstructor[] = $fichas[$codigoFicha];
    // Contar aprendices en esta ficha
    foreach ($aprendices as $aprendiz) {
        if ($aprendiz['ficha'] === $codigoFicha) {
            $totalAprendices++;
        }
    }
}

$asistenciasHoy = array_filter($asistenciasData, function($asistencia) {
    return $asistencia['fecha'] === date('Y-m-d');
});

$excusasPendientes = array_filter($excusasData, function($excusa) {
    return $excusa['estado'] === 'pendiente';
});

$titulo = 'Dashboard del Instructor';
$mostrarTitulo = true;
$subtitulo = 'Bienvenido, ' . $usuario['nombre'];

include_once 'includes/header.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-icon">👥</span>
        <div class="stat-number"><?php echo count($usuario['fichas']); ?></div>
        <div class="stat-label">Fichas Asignadas</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">🎓</span>
        <div class="stat-number"><?php echo $totalAprendices; ?></div>
        <div class="stat-label">Total Aprendices</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">✅</span>
        <div class="stat-number"><?php echo count($asistenciasHoy); ?></div>
        <div class="stat-label">Asistencias Hoy</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">📝</span>
        <div class="stat-number"><?php echo count($excusasPendientes); ?></div>
        <div class="stat-label">Excusas Pendientes</div>
    </div>
</div>

<div class="cards-grid">
    <!-- Mis Fichas -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Mis Fichas</h3>
        </div>
        <div class="card-body">
            <?php foreach ($fichasInstructor as $ficha): ?>
            <div class="ficha-item">
                <div class="ficha-info">
                    <h4><?php echo $ficha['codigo']; ?></h4>
                    <p><?php echo $programas[$ficha['programa']]['nombre']; ?></p>
                    <small>Jornada: <?php echo $ficha['jornada']; ?></small>
                </div>
                <div class="ficha-acciones">
                    <a href="aprendices.php?ficha=<?php echo $ficha['codigo']; ?>" class="btn btn-sm">
                        Ver Aprendices
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Materias que Dicto -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Mis Materias</h3>
        </div>
        <div class="card-body">
            <?php foreach ($usuario['materias'] as $materia): ?>
            <div class="materia-item">
                <span class="materia-icon">📚</span>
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
                <span class="btn-icon">📊</span>
                Ver Asistencias
            </a>
            <a href="excusas.php" class="btn btn-secondary" style="width: 100%; margin-bottom: 10px;">
                <span class="btn-icon">📋</span>
                Revisar Excusas
            </a>
            <a href="fichas.php" class="btn btn-secondary" style="width: 100%;">
                <span class="btn-icon">👥</span>
                Gestionar Fichas
            </a>
        </div>
    </div>
</div>

<!-- Código de Asistencia del Día -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Código de Asistencia del Día</h3>
    </div>
    <div class="card-body text-center">
        <div class="codigo-asistencia">
            <div class="codigo-display" id="codigo-actual">
                <?php echo strtoupper(substr(md5(date('Y-m-d')), 0, 8)); ?>
            </div>
            <p>Comparta este código con sus aprendices para que registren su asistencia</p>
            <button onclick="generarNuevoCodigo()" class="btn btn-secondary">
                <span class="btn-icon">🔄</span>
                Generar Nuevo Código
            </button>
        </div>
    </div>
</div>

<!-- Asistencias Recientes -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Asistencias de Hoy</h3>
    </div>
    <div class="card-body">
        <?php if (empty($asistenciasHoy)): ?>
        <p class="text-center">No hay registros de asistencia para hoy.</p>
        <?php else: ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Aprendiz</th>
                        <th>Documento</th>
                        <th>Ficha</th>
                        <th>Hora</th>
                        <th>Método</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($asistenciasHoy, 0, 10) as $asistencia): ?>
                    <tr>
                        <td><?php echo $asistencia['nombre']; ?></td>
                        <td><?php echo $asistencia['documento']; ?></td>
                        <td><?php echo $asistencia['ficha']; ?></td>
                        <td><?php echo $asistencia['hora']; ?></td>
                        <td>
                            <span class="badge badge-<?php echo $asistencia['metodo']; ?>">
                                <?php echo ucfirst($asistencia['metodo']); ?>
                            </span>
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
.ficha-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #e9ecef;
}

.ficha-item:last-child {
    border-bottom: none;
}

.ficha-info h4 {
    margin: 0 0 5px 0;
    color: var(--color-sena-verde);
}

.ficha-info p {
    margin: 0 0 3px 0;
    font-weight: 500;
}

.ficha-info small {
    color: var(--color-gris-medio);
}

.btn-sm {
    padding: 6px 12px;
    font-size: 14px;
}

.codigo-asistencia {
    padding: 20px;
}

.codigo-display {
    font-size: 48px;
    font-weight: bold;
    color: var(--color-sena-verde);
    background: var(--color-gris-claro);
    padding: 20px;
    border-radius: var(--radio-borde);
    margin-bottom: 15px;
    letter-spacing: 4px;
    font-family: 'Courier New', monospace;
}
</style>

<script>
function generarNuevoCodigo() {
    const codigo = Math.random().toString(36).substr(2, 8).toUpperCase();
    document.getElementById('codigo-actual').textContent = codigo;
    mostrarNotificacion('Nuevo código generado: ' + codigo, 'success');
}
</script>

<?php include_once 'includes/footer.php'; ?>
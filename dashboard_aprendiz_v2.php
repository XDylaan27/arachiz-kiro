<?php
/**
 * Dashboard del Aprendiz V2
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_fichas.php';

requiereAprendiz();

$usuario = obtenerUsuarioActual();
$ficha = obtenerFichaActual();

// Si no tiene ficha, mostrar mensaje para unirse
if (!$ficha) {
    $titulo = 'Bienvenido';
    $mostrarTitulo = true;
    include_once 'includes/header.php';
    ?>
    
    <div class="welcome-container">
        <div class="welcome-card">
            <div class="welcome-icon">🎓</div>
            <h2>¡Bienvenido, <?php echo $usuario['nombre']; ?>!</h2>
            <p>Para comenzar, necesitas unirte a una ficha.</p>
            <p>Solicita el código de invitación al instructor administrador de tu ficha.</p>
            
            <a href="gestionar_ficha.php?accion=unirse" class="btn btn-primary btn-large">
                <span class="btn-icon">🔗</span>
                Unirse a una Ficha
            </a>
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
        max-width: 500px;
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
        margin-bottom: 15px;
    }
    
    .btn-large {
        padding: 15px 30px;
        font-size: 18px;
        margin-top: 20px;
    }
    </style>
    
    <?php
    include_once 'includes/footer.php';
    exit();
}

// Obtener datos de la ficha
$materias = obtenerMateriasDeFicha($ficha['codigo']);
$aprendices = obtenerAprendicesDeFicha($ficha['codigo']);

// Obtener asistencias del aprendiz
$asistenciasData = obtenerDatos(__DIR__ . '/data/asistencias.json');
$misAsistencias = array_filter($asistenciasData, function($asistencia) use ($usuario) {
    return $asistencia['documento'] === $usuario['documento'];
});

// Calcular estadísticas
$totalMaterias = count($materias);
$totalAsistencias = count($misAsistencias);
$asistenciasHoy = array_filter($misAsistencias, function($a) {
    return $a['fecha'] === date('Y-m-d');
});

$titulo = 'Dashboard del Aprendiz';
$mostrarTitulo = true;
$subtitulo = 'Bienvenido, ' . $usuario['nombre'];

include_once 'includes/header.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-icon">📚</span>
        <div class="stat-number"><?php echo $ficha['numero_ficha']; ?></div>
        <div class="stat-label">Mi Ficha</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">📖</span>
        <div class="stat-number"><?php echo $totalMaterias; ?></div>
        <div class="stat-label">Materias</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">✅</span>
        <div class="stat-number"><?php echo $totalAsistencias; ?></div>
        <div class="stat-label">Asistencias Totales</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">📅</span>
        <div class="stat-number"><?php echo count($asistenciasHoy); ?></div>
        <div class="stat-label">Asistencias Hoy</div>
    </div>
</div>

<div class="cards-grid">
    <!-- Información de la Ficha -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">📋 Mi Ficha</h3>
        </div>
        <div class="card-body">
            <h4><?php echo $ficha['numero_ficha']; ?></h4>
            <p><strong>Regional:</strong> <?php echo $ficha['regional']; ?></p>
            <p><strong>Centro:</strong> <?php echo $ficha['centro']; ?></p>
            <p><strong>Nivel:</strong> <?php echo ucfirst($ficha['nivel']); ?></p>
            <p><strong>Jornada:</strong> <?php echo ucfirst($ficha['jornada']); ?></p>
            <?php if (!empty($ficha['duracion'])): ?>
            <p><strong>Duración:</strong> <?php echo $ficha['duracion']; ?></p>
            <?php endif; ?>
            
            <a href="ver_ficha.php?codigo=<?php echo $ficha['codigo']; ?>" class="btn btn-secondary" style="width: 100%; margin-top: 10px;">
                <span class="btn-icon">👁️</span>
                Ver Detalles Completos
            </a>
        </div>
    </div>
    
    <!-- Mis Materias -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">📖 Mis Materias</h3>
        </div>
        <div class="card-body">
            <?php if (empty($materias)): ?>
            <p class="text-center">No hay materias agregadas aún</p>
            <?php else: ?>
            <div class="materias-lista">
                <?php foreach ($materias as $materia): ?>
                <div class="materia-item-dash">
                    <div class="materia-icon-tipo">
                        <?php echo $materia['tipo'] === 'tecnica' ? '📘' : '📗'; ?>
                    </div>
                    <div class="materia-info-dash">
                        <strong><?php echo $materia['nombre']; ?></strong>
                        <small><?php echo $materia['nombre_instructor']; ?></small>
                    </div>
                    <a href="materia_detalle.php?id=<?php echo $materia['id']; ?>" class="btn-ver-materia">
                        Ver →
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Acciones Rápidas -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">⚡ Acciones Rápidas</h3>
        </div>
        <div class="card-body">
            <a href="mis_materias.php" class="btn btn-primary" style="width: 100%; margin-bottom: 10px;">
                <span class="btn-icon">✅</span>
                Registrar Asistencia
            </a>
            <a href="horario_aprendiz.php" class="btn btn-secondary" style="width: 100%; margin-bottom: 10px;">
                <span class="btn-icon">📅</span>
                Ver Mi Horario
            </a>
            <a href="mis_excusas.php" class="btn btn-secondary" style="width: 100%;">
                <span class="btn-icon">📝</span>
                Mis Excusas
            </a>
        </div>
    </div>
</div>

<!-- Asistencias Recientes -->
<?php if (!empty($misAsistencias)): ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">📊 Asistencias Recientes</h3>
    </div>
    <div class="card-body">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Materia</th>
                        <th>Método</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $asistenciasRecientes = array_slice(array_reverse($misAsistencias), 0, 5);
                    foreach ($asistenciasRecientes as $asistencia): 
                    ?>
                    <tr>
                        <td><?php echo date('d/m/Y', strtotime($asistencia['fecha'])); ?></td>
                        <td><?php echo date('H:i', strtotime($asistencia['hora'])); ?></td>
                        <td><?php echo $asistencia['materia_nombre'] ?? 'N/A'; ?></td>
                        <td>
                            <span class="badge badge-<?php echo $asistencia['metodo']; ?>">
                                <?php 
                                $metodos = [
                                    'facial' => '👤 Facial',
                                    'qr' => '📱 QR',
                                    'huella' => '👆 Huella',
                                    'manual' => '✍️ Manual'
                                ];
                                echo $metodos[$asistencia['metodo']] ?? ucfirst($asistencia['metodo']);
                                ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
.materias-lista {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.materia-item-dash {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    background: var(--color-gris-claro);
    border-radius: var(--radio-borde);
    transition: var(--transicion);
}

.materia-item-dash:hover {
    background: #e9ecef;
}

.materia-icon-tipo {
    font-size: 24px;
}

.materia-info-dash {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.materia-info-dash strong {
    color: var(--color-gris-oscuro);
    margin-bottom: 3px;
}

.materia-info-dash small {
    color: var(--color-gris-medio);
    font-size: 12px;
}

.btn-ver-materia {
    padding: 6px 12px;
    background: var(--color-sena-verde);
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-size: 14px;
    transition: var(--transicion);
}

.btn-ver-materia:hover {
    background: var(--color-sena-verde-oscuro);
}
</style>

<?php include_once 'includes/footer.php'; ?>
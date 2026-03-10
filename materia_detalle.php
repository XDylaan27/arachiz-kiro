<?php
/**
 * Detalle de Materia
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_fichas.php';
include_once 'includes/funciones_asistencia.php';

requiereLogin();

$usuario = obtenerUsuarioActual();
$materiaId = $_GET['id'] ?? '';

if (empty($materiaId)) {
    header('Location: ' . (esAprendiz() ? 'mis_materias.php' : 'mis_materias_instructor.php'));
    exit();
}

// Obtener materia
$materias = obtenerDatos(__DIR__ . '/data/materias.json');
$materia = null;
foreach ($materias as $m) {
    if ($m['id'] === $materiaId) {
        $materia = $m;
        break;
    }
}

if (!$materia) {
    die('Materia no encontrada');
}

// Verificar permisos
$puedeVer = false;
if (esAprendiz()) {
    $ficha = obtenerFichaActual();
    $puedeVer = ($ficha && $ficha['codigo'] === $materia['ficha']);
} else {
    $puedeVer = ($materia['instructor'] === $usuario['documento']);
}

if (!$puedeVer) {
    die('No tienes permisos para ver esta materia');
}

// Obtener datos
$ficha = obtenerFichaPorCodigo($materia['ficha']);
$asistencias = obtenerAsistenciasDeMateria($materiaId);
$sesionActiva = obtenerSesionActiva($materiaId);

if (esAprendiz()) {
    $misAsistencias = obtenerAsistenciasAprendizMateria($usuario['documento'], $materiaId);
}

$titulo = $materia['nombre'];
$mostrarTitulo = true;
include_once 'includes/header.php';
?>

<?php if (isset($_GET['mensaje'])): ?>
<div class="alert alert-success">
    <span class="alert-icon">✅</span>
    <?php echo htmlspecialchars($_GET['mensaje']); ?>
</div>
<?php endif; ?>

<!-- Header de la Materia -->
<div class="materia-detail-header">
    <div class="materia-detail-icon">
        <?php echo $materia['tipo'] === 'tecnica' ? '📘' : '📗'; ?>
    </div>
    <div class="materia-detail-info">
        <h2><?php echo $materia['nombre']; ?></h2>
        <p><strong>Instructor:</strong> <?php echo $materia['nombre_instructor']; ?></p>
        <p><strong>Ficha:</strong> <?php echo $ficha['numero_ficha']; ?> (<?php echo $ficha['codigo']; ?>)</p>
        <span class="badge badge-<?php echo $materia['tipo']; ?>">
            <?php echo ucfirst($materia['tipo']); ?>
        </span>
        <?php if ($sesionActiva): ?>
        <span class="badge badge-success">🟢 Sesión Activa</span>
        <?php endif; ?>
    </div>
</div>

<!-- Estadísticas -->
<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-icon">📊</span>
        <div class="stat-number"><?php echo count($asistencias); ?></div>
        <div class="stat-label">Total Asistencias</div>
    </div>
    
    <?php if (esAprendiz()): ?>
    <div class="stat-card">
        <span class="stat-icon">✅</span>
        <div class="stat-number"><?php echo count($misAsistencias); ?></div>
        <div class="stat-label">Mis Asistencias</div>
    </div>
    <?php else: ?>
    <div class="stat-card">
        <span class="stat-icon">👥</span>
        <div class="stat-number"><?php echo count(obtenerAprendicesDeFicha($materia['ficha'])); ?></div>
        <div class="stat-label">Aprendices</div>
    </div>
    <?php endif; ?>
    
    <div class="stat-card">
        <span class="stat-icon">📅</span>
        <div class="stat-number">
            <?php 
            $fechas = array_unique(array_column($asistencias, 'fecha'));
            echo count($fechas);
            ?>
        </div>
        <div class="stat-label">Días de Clase</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">🕐</span>
        <div class="stat-number" id="reloj-tiempo">--:--:--</div>
        <div class="stat-label">Hora Actual</div>
    </div>
</div>

<!-- Acciones -->
<div class="acciones-materia">
    <?php if (esInstructor()): ?>
    <a href="iniciar_sesion_asistencia.php?materia=<?php echo $materiaId; ?>" class="btn btn-primary">
        <span class="btn-icon">▶️</span>
        <?php echo $sesionActiva ? 'Ver Sesión Activa' : 'Iniciar Sesión de Asistencia'; ?>
    </a>
    <a href="ver_excusas_materia.php?materia=<?php echo $materiaId; ?>" class="btn btn-secondary">
        <span class="btn-icon">📝</span>
        Ver Excusas
    </a>
    <?php else: ?>
    <?php if ($sesionActiva): ?>
    <a href="registrar_asistencia_aprendiz.php?materia=<?php echo $materiaId; ?>" class="btn btn-primary">
        <span class="btn-icon">✅</span>
        Registrar Asistencia
    </a>
    <?php endif; ?>
    <a href="enviar_excusa.php?materia=<?php echo $materiaId; ?>" class="btn btn-secondary">
        <span class="btn-icon">📝</span>
        Enviar Excusa
    </a>
    <a href="mis_excusas.php?materia=<?php echo $materiaId; ?>" class="btn btn-secondary">
        <span class="btn-icon">📋</span>
        Mis Excusas
    </a>
    <?php endif; ?>
</div>

<!-- Historial de Asistencias -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <?php echo esAprendiz() ? '📊 Mi Historial de Asistencias' : '📊 Historial de Asistencias'; ?>
        </h3>
    </div>
    <div class="card-body">
        <?php 
        $asistenciasMostrar = esAprendiz() ? $misAsistencias : $asistencias;
        if (empty($asistenciasMostrar)): 
        ?>
        <p class="text-center">No hay registros de asistencia aún</p>
        <?php else: ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <?php if (esInstructor()): ?>
                        <th>Aprendiz</th>
                        <th>Documento</th>
                        <?php endif; ?>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Método</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $asistenciasOrdenadas = array_reverse($asistenciasMostrar);
                    foreach ($asistenciasOrdenadas as $asistencia): 
                    ?>
                    <tr>
                        <?php if (esInstructor()): ?>
                        <td><strong><?php echo $asistencia['nombre']; ?></strong></td>
                        <td><?php echo $asistencia['documento']; ?></td>
                        <?php endif; ?>
                        <td><?php echo date('d/m/Y', strtotime($asistencia['fecha'])); ?></td>
                        <td><?php echo date('H:i', strtotime($asistencia['hora'])); ?></td>
                        <td>
                            <span class="badge badge-metodo-<?php echo $asistencia['metodo']; ?>">
                                <?php 
                                $metodos = [
                                    'facial' => '👤 Facial',
                                    'qr' => '📱 QR',
                                    'manual' => '✍️ Manual',
                                    'huella' => '👆 Huella'
                                ];
                                echo $metodos[$asistencia['metodo']] ?? ucfirst($asistencia['metodo']);
                                ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-success">✅ Presente</span>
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
.materia-detail-header {
    background: linear-gradient(135deg, var(--color-sena-verde) 0%, var(--color-sena-verde-oscuro) 100%);
    color: white;
    padding: 30px;
    border-radius: var(--radio-borde);
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    gap: 25px;
}

.materia-detail-icon {
    font-size: 80px;
}

.materia-detail-info h2 {
    margin: 0 0 10px 0;
}

.materia-detail-info p {
    margin: 5px 0;
    opacity: 0.9;
}

.acciones-materia {
    display: flex;
    gap: 15px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.badge-metodo-facial {
    background-color: #17a2b8;
    color: white;
}

.badge-metodo-qr {
    background-color: #6f42c1;
    color: white;
}

.badge-metodo-manual {
    background-color: #28a745;
    color: white;
}

.badge-metodo-huella {
    background-color: #fd7e14;
    color: white;
}

@media (max-width: 768px) {
    .materia-detail-header {
        flex-direction: column;
        text-align: center;
    }
    
    .acciones-materia {
        flex-direction: column;
    }
    
    .acciones-materia .btn {
        width: 100%;
    }
}
</style>

<?php include_once 'includes/footer.php'; ?>
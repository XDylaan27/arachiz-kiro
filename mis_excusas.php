<?php
/**
 * Mis Excusas - Aprendiz
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_fichas.php';
include_once 'includes/funciones_excusas.php';

requiereAprendiz();

$usuario = obtenerUsuarioActual();
$ficha = obtenerFichaActual();

if (!$ficha) {
    header('Location: dashboard_aprendiz_v2.php');
    exit();
}

$materiaId = $_GET['materia'] ?? '';
$excusas = obtenerExcusasAprendiz($usuario['documento'], $materiaId ?: null);

$titulo = 'Mis Excusas';
$mostrarTitulo = true;
include_once 'includes/header.php';
?>

<?php if (isset($_GET['mensaje'])): ?>
<div class="alert alert-success">
    <span class="alert-icon">✅</span>
    <?php echo htmlspecialchars($_GET['mensaje']); ?>
</div>
<?php endif; ?>

<!-- Estadísticas -->
<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-icon">📝</span>
        <div class="stat-number"><?php echo count($excusas); ?></div>
        <div class="stat-label">Total Excusas</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">⏳</span>
        <div class="stat-number">
            <?php 
            $pendientes = array_filter($excusas, fn($e) => $e['estado'] === 'pendiente');
            echo count($pendientes);
            ?>
        </div>
        <div class="stat-label">Pendientes</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">✅</span>
        <div class="stat-number">
            <?php 
            $aprobadas = array_filter($excusas, fn($e) => $e['estado'] === 'aprobada');
            echo count($aprobadas);
            ?>
        </div>
        <div class="stat-label">Aprobadas</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">❌</span>
        <div class="stat-number">
            <?php 
            $rechazadas = array_filter($excusas, fn($e) => $e['estado'] === 'rechazada');
            echo count($rechazadas);
            ?>
        </div>
        <div class="stat-label">Rechazadas</div>
    </div>
</div>

<!-- Filtros -->
<?php if (!$materiaId): ?>
<div class="filtros-section">
    <label for="filtro-materia">Filtrar por materia:</label>
    <select id="filtro-materia" class="form-select" onchange="filtrarPorMateria(this.value)">
        <option value="">Todas las materias</option>
        <?php 
        $materias = obtenerMateriasDeFicha($ficha['codigo']);
        foreach ($materias as $m): 
        ?>
        <option value="<?php echo $m['id']; ?>"><?php echo $m['nombre']; ?></option>
        <?php endforeach; ?>
    </select>
</div>
<?php endif; ?>

<!-- Lista de Excusas -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">📋 Historial de Excusas</h3>
    </div>
    <div class="card-body">
        <?php if (empty($excusas)): ?>
        <p class="text-center">No has enviado excusas aún</p>
        <?php else: ?>
        <div class="excusas-lista">
            <?php 
            $excusasOrdenadas = array_reverse($excusas);
            foreach ($excusasOrdenadas as $excusa): 
            ?>
            <div class="excusa-card">
                <div class="excusa-header">
                    <div class="excusa-info">
                        <h4><?php echo $excusa['materia_nombre']; ?></h4>
                        <p class="excusa-instructor">Instructor: <?php echo $excusa['instructor']; ?></p>
                    </div>
                    <span class="badge badge-estado-<?php echo $excusa['estado']; ?>">
                        <?php 
                        $estados = [
                            'pendiente' => '⏳ Pendiente',
                            'aprobada' => '✅ Aprobada',
                            'rechazada' => '❌ Rechazada'
                        ];
                        echo $estados[$excusa['estado']];
                        ?>
                    </span>
                </div>
                
                <div class="excusa-body">
                    <div class="excusa-fechas">
                        <strong>Fecha(s) de falta:</strong>
                        <div class="fechas-lista">
                            <?php foreach ($excusa['fechas_falta'] as $fecha): ?>
                            <span class="fecha-badge"><?php echo date('d/m/Y', strtotime($fecha)); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="excusa-motivo">
                        <strong>Motivo:</strong>
                        <p><?php echo nl2br(htmlspecialchars($excusa['motivo'])); ?></p>
                    </div>
                    
                    <?php if (!empty($excusa['archivo'])): ?>
                    <div class="excusa-archivo">
                        <strong>Archivo adjunto:</strong>
                        <a href="uploads/excusas/<?php echo $excusa['archivo']; ?>" 
                           target="_blank" class="btn btn-sm btn-secondary">
                            📎 Ver archivo
                        </a>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($excusa['estado'] !== 'pendiente' && !empty($excusa['respuesta_instructor'])): ?>
                    <div class="excusa-respuesta">
                        <strong>Respuesta del instructor:</strong>
                        <p><?php echo nl2br(htmlspecialchars($excusa['respuesta_instructor'])); ?></p>
                        <small>Respondido el: <?php echo date('d/m/Y H:i', strtotime($excusa['fecha_respuesta'])); ?></small>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="excusa-footer">
                    <small>Enviado el: <?php echo date('d/m/Y H:i', strtotime($excusa['fecha_envio'])); ?></small>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.filtros-section {
    background: var(--color-gris-claro);
    padding: 15px 20px;
    border-radius: var(--radio-borde);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.filtros-section label {
    font-weight: 500;
}

.excusas-lista {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.excusa-card {
    border: 1px solid #e9ecef;
    border-radius: var(--radio-borde);
    overflow: hidden;
    transition: var(--transicion);
}

.excusa-card:hover {
    box-shadow: var(--sombra-suave);
}

.excusa-header {
    background: var(--color-gris-claro);
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.excusa-info h4 {
    margin: 0 0 5px 0;
    color: var(--color-sena-verde);
}

.excusa-instructor {
    margin: 0;
    font-size: 14px;
    color: var(--color-gris-medio);
}

.badge-estado-pendiente {
    background-color: #ffc107;
    color: #856404;
}

.badge-estado-aprobada {
    background-color: var(--color-exito);
    color: white;
}

.badge-estado-rechazada {
    background-color: var(--color-error);
    color: white;
}

.excusa-body {
    padding: 20px;
}

.excusa-fechas,
.excusa-motivo,
.excusa-archivo,
.excusa-respuesta {
    margin-bottom: 15px;
}

.fechas-lista {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 8px;
}

.fecha-badge {
    padding: 5px 12px;
    background: var(--color-sena-verde);
    color: white;
    border-radius: 15px;
    font-size: 13px;
}

.excusa-motivo p {
    margin: 8px 0 0 0;
    color: var(--color-gris-oscuro);
}

.excusa-respuesta {
    background: #f8f9fa;
    padding: 15px;
    border-radius: var(--radio-borde);
    border-left: 4px solid var(--color-sena-verde);
}

.excusa-respuesta p {
    margin: 8px 0 0 0;
}

.excusa-respuesta small {
    color: var(--color-gris-medio);
}

.excusa-footer {
    padding: 10px 20px;
    background: var(--color-gris-claro);
    border-top: 1px solid #e9ecef;
}

.excusa-footer small {
    color: var(--color-gris-medio);
}
</style>

<script>
function filtrarPorMateria(materiaId) {
    if (materiaId) {
        window.location.href = '?materia=' + materiaId;
    } else {
        window.location.href = 'mis_excusas.php';
    }
}
</script>

<?php include_once 'includes/footer.php'; ?>
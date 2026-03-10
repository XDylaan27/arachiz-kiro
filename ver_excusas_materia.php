<?php
/**
 * Ver Excusas de una Materia - Instructor
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_excusas.php';

requiereInstructor();

$usuario = obtenerUsuarioActual();
$materiaId = $_GET['materia'] ?? '';

if (empty($materiaId)) {
    header('Location: mis_materias_instructor.php');
    exit();
}

// Obtener materia
$materias = obtenerDatos(__DIR__ . '/data/materias.json');
$materia = null;
foreach ($materias as $m) {
    if ($m['id'] === $materiaId && $m['instructor'] === $usuario['documento']) {
        $materia = $m;
        break;
    }
}

if (!$materia) {
    die('Materia no encontrada o no tienes permisos');
}

$error = '';
$mensaje = '';

// Procesar respuesta a excusa
if ($_POST && isset($_POST['accion']) && $_POST['accion'] === 'responder_excusa') {
    $excusaId = $_POST['excusa_id'];
    $estado = $_POST['estado'];
    $respuesta = trim($_POST['respuesta'] ?? '');
    
    $resultado = responderExcusa($excusaId, $estado, $respuesta, $usuario['documento']);
    
    if ($resultado['exito']) {
        $mensaje = $resultado['mensaje'];
    } else {
        $error = $resultado['mensaje'];
    }
}

$excusas = obtenerExcusasMateria($materiaId);

$titulo = 'Excusas - ' . $materia['nombre'];
$mostrarTitulo = true;
include_once 'includes/header.php';
?>

<?php if ($error): ?>
<div class="alert alert-error">
    <span class="alert-icon">⚠️</span>
    <?php echo htmlspecialchars($error); ?>
</div>
<?php endif; ?>

<?php if ($mensaje): ?>
<div class="alert alert-success">
    <span class="alert-icon">✅</span>
    <?php echo htmlspecialchars($mensaje); ?>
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
<div class="filtros-section">
    <label for="filtro-estado">Filtrar por estado:</label>
    <select id="filtro-estado" class="form-select" onchange="filtrarExcusas()">
        <option value="">Todos</option>
        <option value="pendiente">Pendientes</option>
        <option value="aprobada">Aprobadas</option>
        <option value="rechazada">Rechazadas</option>
    </select>
</div>

<!-- Lista de Excusas -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">📋 Excusas Recibidas</h3>
    </div>
    <div class="card-body">
        <?php if (empty($excusas)): ?>
        <p class="text-center">No hay excusas para esta materia</p>
        <?php else: ?>
        <div class="excusas-lista">
            <?php 
            $excusasOrdenadas = array_reverse($excusas);
            foreach ($excusasOrdenadas as $excusa): 
            ?>
            <div class="excusa-card-instructor" data-estado="<?php echo $excusa['estado']; ?>">
                <div class="excusa-header-instructor">
                    <div class="excusa-aprendiz-info">
                        <div class="aprendiz-avatar">
                            <?php echo strtoupper(substr($excusa['nombre_aprendiz'], 0, 1)); ?>
                        </div>
                        <div>
                            <h4><?php echo $excusa['nombre_aprendiz']; ?></h4>
                            <p>Doc: <?php echo $excusa['documento_aprendiz']; ?></p>
                        </div>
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
                
                <div class="excusa-body-instructor">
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
                    
                    <?php if ($excusa['estado'] === 'pendiente'): ?>
                    <div class="excusa-responder">
                        <form method="POST" action="">
                            <input type="hidden" name="accion" value="responder_excusa">
                            <input type="hidden" name="excusa_id" value="<?php echo $excusa['id']; ?>">
                            
                            <div class="form-group">
                                <label for="respuesta_<?php echo $excusa['id']; ?>" class="form-label">
                                    Tu respuesta (opcional):
                                </label>
                                <textarea 
                                    id="respuesta_<?php echo $excusa['id']; ?>" 
                                    name="respuesta" 
                                    class="form-textarea" 
                                    rows="3"
                                    placeholder="Comentarios adicionales..."
                                ></textarea>
                            </div>
                            
                            <div class="responder-acciones">
                                <button type="submit" name="estado" value="aprobada" 
                                        class="btn btn-success">
                                    ✅ Aprobar
                                </button>
                                <button type="submit" name="estado" value="rechazada" 
                                        class="btn btn-danger">
                                    ❌ Rechazar
                                </button>
                            </div>
                        </form>
                    </div>
                    <?php else: ?>
                    <div class="excusa-respondida">
                        <strong>Tu respuesta:</strong>
                        <p><?php echo !empty($excusa['respuesta_instructor']) ? nl2br(htmlspecialchars($excusa['respuesta_instructor'])) : 'Sin comentarios'; ?></p>
                        <small>Respondido el: <?php echo date('d/m/Y H:i', strtotime($excusa['fecha_respuesta'])); ?></small>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="excusa-footer-instructor">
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

.excusas-lista {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.excusa-card-instructor {
    border: 2px solid #e9ecef;
    border-radius: var(--radio-borde);
    overflow: hidden;
    transition: var(--transicion);
}

.excusa-card-instructor:hover {
    box-shadow: var(--sombra-media);
}

.excusa-header-instructor {
    background: linear-gradient(135deg, var(--color-sena-verde) 0%, var(--color-sena-verde-oscuro) 100%);
    color: white;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.excusa-aprendiz-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.aprendiz-avatar {
    width: 50px;
    height: 50px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: bold;
}

.excusa-aprendiz-info h4 {
    margin: 0 0 5px 0;
}

.excusa-aprendiz-info p {
    margin: 0;
    opacity: 0.9;
    font-size: 14px;
}

.excusa-body-instructor {
    padding: 20px;
}

.excusa-fechas,
.excusa-motivo,
.excusa-archivo,
.excusa-responder,
.excusa-respondida {
    margin-bottom: 20px;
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
}

.excusa-responder {
    background: #f8f9fa;
    padding: 20px;
    border-radius: var(--radio-borde);
    border: 2px dashed var(--color-sena-verde);
}

.responder-acciones {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

.excusa-respondida {
    background: #f8f9fa;
    padding: 15px;
    border-radius: var(--radio-borde);
    border-left: 4px solid var(--color-sena-verde);
}

.excusa-respondida p {
    margin: 8px 0 0 0;
}

.excusa-footer-instructor {
    padding: 10px 20px;
    background: var(--color-gris-claro);
    border-top: 1px solid #e9ecef;
}

.form-textarea {
    width: 100%;
    padding: 12px;
    border: 2px solid #e9ecef;
    border-radius: 5px;
    font-family: var(--fuente-principal);
    resize: vertical;
}

.form-textarea:focus {
    outline: none;
    border-color: var(--color-sena-verde);
}

@media (max-width: 768px) {
    .excusa-header-instructor {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .responder-acciones {
        flex-direction: column;
    }
}
</style>

<script>
function filtrarExcusas() {
    const estado = document.getElementById('filtro-estado').value;
    const excusas = document.querySelectorAll('.excusa-card-instructor');
    
    excusas.forEach(excusa => {
        if (!estado || excusa.dataset.estado === estado) {
            excusa.style.display = '';
        } else {
            excusa.style.display = 'none';
        }
    });
}
</script>

<?php include_once 'includes/footer.php'; ?>
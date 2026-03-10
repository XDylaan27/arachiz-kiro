<?php
/**
 * Gestionar Horario de Ficha (Solo Administrador)
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_fichas.php';
include_once 'includes/funciones_horarios.php';

requiereInstructor();

$usuario = obtenerUsuarioActual();
$codigoFicha = $_GET['ficha'] ?? '';

if (empty($codigoFicha)) {
    header('Location: dashboard_instructor_v2.php');
    exit();
}

$ficha = obtenerFichaPorCodigo($codigoFicha);
if (!$ficha) {
    die('Ficha no encontrada');
}

if (!esAdministradorActual($codigoFicha)) {
    die('Solo el administrador de la ficha puede gestionar el horario');
}

$error = '';
$mensaje = '';

// Obtener materias de la ficha
$materias = obtenerMateriasDeFicha($codigoFicha);
$horarioActual = obtenerHorarioFicha($codigoFicha);

// Procesar guardado de horario
if ($_POST && isset($_POST['accion']) && $_POST['accion'] === 'guardar_horario') {
    $horarioNuevo = [];
    $dias = obtenerDiasSemana();
    
    foreach ($dias as $diaKey => $diaNombre) {
        if (isset($_POST['horario'][$diaKey])) {
            $horarioNuevo[$diaKey] = [];
            foreach ($_POST['horario'][$diaKey] as $clase) {
                if (!empty($clase['materia_id']) && !empty($clase['hora'])) {
                    $horarioNuevo[$diaKey][] = [
                        'materia_id' => $clase['materia_id'],
                        'hora' => $clase['hora']
                    ];
                }
            }
        }
    }
    
    $resultado = guardarHorario($codigoFicha, $horarioNuevo, $usuario['documento']);
    
    if ($resultado['exito']) {
        $mensaje = $resultado['mensaje'];
        $horarioActual = $horarioNuevo;
    } else {
        $error = $resultado['mensaje'];
    }
}

$titulo = 'Gestionar Horario';
$mostrarTitulo = true;
include_once 'includes/header.php';

$dias = obtenerDiasSemana();
$franjas = obtenerFranjasHorarias($ficha['jornada']);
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

<!-- Información de la Ficha -->
<div class="ficha-info-box">
    <h3>📚 Ficha <?php echo $ficha['numero_ficha']; ?></h3>
    <p><strong>Jornada:</strong> <?php echo ucfirst($ficha['jornada']); ?></p>
    <p><strong>Franjas horarias:</strong> <?php echo implode(' | ', $franjas); ?></p>
</div>

<?php if (empty($materias)): ?>
<div class="card">
    <div class="card-body text-center">
        <p>No hay materias agregadas a la ficha. Agrega materias primero.</p>
        <a href="agregar_materia.php?ficha=<?php echo $codigoFicha; ?>" class="btn btn-primary">
            Agregar Materias
        </a>
    </div>
</div>
<?php else: ?>

<form method="POST" action="">
    <input type="hidden" name="accion" value="guardar_horario">
    
    <div class="horario-editor">
        <?php foreach ($dias as $diaKey => $diaNombre): ?>
        <div class="dia-editor">
            <div class="dia-header">
                <h4><?php echo $diaNombre; ?></h4>
                <button type="button" onclick="agregarClase('<?php echo $diaKey; ?>')" 
                        class="btn btn-sm btn-secondary">
                    ➕ Agregar Clase
                </button>
            </div>
            
            <div class="clases-container" id="clases-<?php echo $diaKey; ?>">
                <?php 
                $clasesDelDia = $horarioActual[$diaKey] ?? [];
                if (empty($clasesDelDia)): 
                ?>
                <p class="sin-clases">Sin clases programadas</p>
                <?php else: ?>
                    <?php foreach ($clasesDelDia as $index => $clase): ?>
                    <div class="clase-editor">
                        <select name="horario[<?php echo $diaKey; ?>][<?php echo $index; ?>][hora]" 
                                class="form-select" required>
                            <option value="">Seleccionar hora</option>
                            <?php foreach ($franjas as $franja): ?>
                            <option value="<?php echo $franja; ?>" 
                                    <?php echo ($clase['hora'] === $franja) ? 'selected' : ''; ?>>
                                <?php echo $franja; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        
                        <select name="horario[<?php echo $diaKey; ?>][<?php echo $index; ?>][materia_id]" 
                                class="form-select" required>
                            <option value="">Seleccionar materia</option>
                            <?php foreach ($materias as $materia): ?>
                            <option value="<?php echo $materia['id']; ?>"
                                    <?php echo ($clase['materia_id'] === $materia['id']) ? 'selected' : ''; ?>>
                                <?php echo $materia['nombre']; ?> (<?php echo $materia['nombre_instructor']; ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                        
                        <button type="button" onclick="eliminarClase(this)" 
                                class="btn-eliminar-clase">❌</button>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <span class="btn-icon">💾</span>
            Guardar Horario
        </button>
        <a href="ver_ficha.php?codigo=<?php echo $codigoFicha; ?>" class="btn btn-secondary">
            <span class="btn-icon">↩️</span>
            Volver
        </a>
    </div>
</form>

<?php endif; ?>

<style>
.ficha-info-box {
    background: var(--color-gris-claro);
    padding: 20px;
    border-radius: var(--radio-borde);
    margin-bottom: 20px;
}

.ficha-info-box h3 {
    margin: 0 0 10px 0;
    color: var(--color-sena-verde);
}

.horario-editor {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.dia-editor {
    background: var(--color-blanco);
    border: 2px solid #e9ecef;
    border-radius: var(--radio-borde);
    overflow: hidden;
}

.dia-header {
    background: var(--color-sena-verde);
    color: white;
    padding: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.dia-header h4 {
    margin: 0;
    font-size: 16px;
}

.clases-container {
    padding: 15px;
    min-height: 100px;
}

.sin-clases {
    text-align: center;
    color: var(--color-gris-medio);
    font-style: italic;
    padding: 20px;
}

.clase-editor {
    display: flex;
    gap: 10px;
    margin-bottom: 10px;
    align-items: center;
}

.clase-editor select {
    flex: 1;
}

.btn-eliminar-clase {
    padding: 8px 12px;
    background: var(--color-error);
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
}

.btn-eliminar-clase:hover {
    background: #c82333;
}

.form-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

@media (max-width: 768px) {
    .horario-editor {
        grid-template-columns: 1fr;
    }
    
    .clase-editor {
        flex-direction: column;
    }
    
    .form-actions {
        flex-direction: column;
    }
}
</style>

<script>
let contadores = {
    <?php foreach ($dias as $diaKey => $diaNombre): ?>
    '<?php echo $diaKey; ?>': <?php echo count($horarioActual[$diaKey] ?? []); ?>,
    <?php endforeach; ?>
};

function agregarClase(dia) {
    const container = document.getElementById('clases-' + dia);
    const sinClases = container.querySelector('.sin-clases');
    if (sinClases) {
        sinClases.remove();
    }
    
    const index = contadores[dia]++;
    const claseDiv = document.createElement('div');
    claseDiv.className = 'clase-editor';
    claseDiv.innerHTML = `
        <select name="horario[${dia}][${index}][hora]" class="form-select" required>
            <option value="">Seleccionar hora</option>
            <?php foreach ($franjas as $franja): ?>
            <option value="<?php echo $franja; ?>"><?php echo $franja; ?></option>
            <?php endforeach; ?>
        </select>
        
        <select name="horario[${dia}][${index}][materia_id]" class="form-select" required>
            <option value="">Seleccionar materia</option>
            <?php foreach ($materias as $materia): ?>
            <option value="<?php echo $materia['id']; ?>">
                <?php echo $materia['nombre']; ?> (<?php echo $materia['nombre_instructor']; ?>)
            </option>
            <?php endforeach; ?>
        </select>
        
        <button type="button" onclick="eliminarClase(this)" class="btn-eliminar-clase">❌</button>
    `;
    
    container.appendChild(claseDiv);
}

function eliminarClase(btn) {
    const claseDiv = btn.parentElement;
    const container = claseDiv.parentElement;
    claseDiv.remove();
    
    if (container.children.length === 0) {
        container.innerHTML = '<p class="sin-clases">Sin clases programadas</p>';
    }
}
</script>

<?php include_once 'includes/footer.php'; ?>
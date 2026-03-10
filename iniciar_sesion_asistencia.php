<?php
/**
 * Iniciar Sesión de Asistencia (Instructor)
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_fichas.php';
include_once 'includes/funciones_asistencia.php';

requiereInstructor();

$usuario = obtenerUsuarioActual();
$materiaId = $_GET['materia'] ?? '';
$error = '';
$mensaje = '';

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

// Verificar si ya hay sesión activa
$sesionActiva = obtenerSesionActiva($materiaId);

// Procesar inicio de sesión
if ($_POST && isset($_POST['accion']) && $_POST['accion'] === 'iniciar_sesion' && !$sesionActiva) {
    $datos = [
        'materia_id' => $materiaId,
        'materia_nombre' => $materia['nombre'],
        'instructor' => $usuario['documento'],
        'ficha' => $materia['ficha']
    ];
    
    $sesionActiva = crearSesionAsistencia($datos);
    $mensaje = 'Sesión de asistencia iniciada';
}

// Procesar registro manual por instructor
if ($_POST && isset($_POST['accion']) && $_POST['accion'] === 'registrar_manual' && $sesionActiva) {
    $documentoAprendiz = $_POST['documento_aprendiz'];
    $metodo = $_POST['metodo'];
    
    $resultado = registrarAsistenciaEnSesion($sesionActiva['id'], $documentoAprendiz, $metodo);
    
    if ($resultado['exito']) {
        $mensaje = $resultado['mensaje'];
        // Recargar sesión
        $sesionActiva = obtenerSesionActiva($materiaId);
    } else {
        $error = $resultado['mensaje'];
    }
}

// Procesar cierre de sesión
if ($_POST && isset($_POST['accion']) && $_POST['accion'] === 'cerrar_sesion' && $sesionActiva) {
    $resultado = cerrarSesionAsistencia($sesionActiva['id'], $usuario['documento']);
    
    if ($resultado['exito']) {
        header('Location: materia_detalle.php?id=' . $materiaId . '&mensaje=Sesión cerrada exitosamente');
        exit();
    } else {
        $error = $resultado['mensaje'];
    }
}

// Obtener aprendices de la ficha
$aprendices = obtenerAprendicesDeFicha($materia['ficha']);

$titulo = 'Sesión de Asistencia';
$mostrarTitulo = true;
include_once 'includes/header.php';
?>

<!-- Información de la Materia -->
<div class="materia-info-header">
    <div class="materia-info-content">
        <h2><?php echo $materia['nombre']; ?></h2>
        <p>Ficha: <?php echo $materia['ficha']; ?> | Instructor: <?php echo $usuario['nombre']; ?></p>
        <p>Fecha: <?php echo date('d/m/Y'); ?> | Hora: <span id="reloj-tiempo">--:--:--</span></p>
    </div>
</div>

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

<?php if (!$sesionActiva): ?>
<!-- Iniciar Sesión -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">🚀 Iniciar Sesión de Asistencia</h3>
    </div>
    <div class="card-body text-center">
        <p>No hay una sesión activa para esta materia hoy.</p>
        <p>Inicia una sesión para que los aprendices puedan registrar su asistencia.</p>
        
        <form method="POST" action="" style="margin-top: 20px;">
            <input type="hidden" name="accion" value="iniciar_sesion">
            <button type="submit" class="btn btn-primary btn-large">
                <span class="btn-icon">▶️</span>
                Iniciar Sesión de Asistencia
            </button>
        </form>
    </div>
</div>

<?php else: ?>
<!-- Sesión Activa -->
<div class="sesion-activa-container">
    <!-- Panel de Códigos -->
    <div class="cards-grid">
        <div class="card codigo-card">
            <div class="card-header">
                <h3 class="card-title">📱 Código QR</h3>
            </div>
            <div class="card-body text-center">
                <div class="qr-container" id="qr-container">
                    <div class="qr-code">
                        <div class="qr-pattern"></div>
                        <div class="qr-code-text"><?php echo $sesionActiva['codigo_qr']; ?></div>
                    </div>
                </div>
                <p class="codigo-instruccion">Los aprendices pueden escanear este código</p>
                <button onclick="mostrarQRGrande()" class="btn btn-secondary">
                    🔍 Ver en Grande
                </button>
            </div>
        </div>
        
        <div class="card codigo-card">
            <div class="card-header">
                <h3 class="card-title">🔢 Código Manual</h3>
            </div>
            <div class="card-body text-center">
                <div class="codigo-manual-display">
                    <?php echo $sesionActiva['codigo_manual']; ?>
                </div>
                <p class="codigo-instruccion">Los aprendices pueden ingresar este código</p>
                <button onclick="copiarCodigo('<?php echo $sesionActiva['codigo_manual']; ?>')" class="btn btn-secondary">
                    📋 Copiar Código
                </button>
            </div>
        </div>
    </div>
    
    <!-- Estadísticas -->
    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-icon">👥</span>
            <div class="stat-number"><?php echo count($aprendices); ?></div>
            <div class="stat-label">Total Aprendices</div>
        </div>
        
        <div class="stat-card">
            <span class="stat-icon">✅</span>
            <div class="stat-number"><?php echo count($sesionActiva['registros']); ?></div>
            <div class="stat-label">Registrados</div>
        </div>
        
        <div class="stat-card">
            <span class="stat-icon">⏰</span>
            <div class="stat-number">
                <?php 
                $horaInicio = strtotime($sesionActiva['hora_inicio']);
                $ahora = time();
                $minutos = floor(($ahora - $horaInicio) / 60);
                echo $minutos;
                ?>
            </div>
            <div class="stat-label">Minutos Activa</div>
        </div>
        
        <div class="stat-card">
            <span class="stat-icon">❌</span>
            <div class="stat-number"><?php echo count($aprendices) - count($sesionActiva['registros']); ?></div>
            <div class="stat-label">Pendientes</div>
        </div>
    </div>
    
    <!-- Lista de Aprendices -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">📋 Lista de Asistencia</h3>
            <div class="card-header-actions">
                <button onclick="toggleMetodoRegistro()" class="btn btn-sm btn-secondary">
                    ⚙️ Registro Manual
                </button>
                <form method="POST" action="" style="display: inline;">
                    <input type="hidden" name="accion" value="cerrar_sesion">
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Cerrar la sesión de asistencia?')">
                        🔒 Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
        <div class="card-body">
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Aprendiz</th>
                            <th>Documento</th>
                            <th>Estado</th>
                            <th>Hora Registro</th>
                            <th>Método</th>
                            <th id="th-acciones" style="display: none;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $registrados = array_column($sesionActiva['registros'], 'documento');
                        foreach ($aprendices as $aprendiz): 
                            $registrado = in_array($aprendiz['documento'], $registrados);
                            $registro = null;
                            if ($registrado) {
                                foreach ($sesionActiva['registros'] as $r) {
                                    if ($r['documento'] === $aprendiz['documento']) {
                                        $registro = $r;
                                        break;
                                    }
                                }
                            }
                        ?>
                        <tr class="<?php echo $registrado ? 'fila-registrado' : 'fila-pendiente'; ?>">
                            <td><strong><?php echo $aprendiz['nombre']; ?></strong></td>
                            <td><?php echo $aprendiz['documento']; ?></td>
                            <td>
                                <?php if ($registrado): ?>
                                <span class="badge badge-success">✅ Presente</span>
                                <?php else: ?>
                                <span class="badge badge-warning">⏳ Pendiente</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php echo $registrado ? $registro['hora_registro'] : '-'; ?>
                            </td>
                            <td>
                                <?php if ($registrado): ?>
                                <span class="badge badge-metodo-<?php echo $registro['metodo']; ?>">
                                    <?php 
                                    $metodos = [
                                        'facial' => '👤 Facial',
                                        'qr' => '📱 QR',
                                        'manual' => '✍️ Manual',
                                        'huella' => '👆 Huella'
                                    ];
                                    echo $metodos[$registro['metodo']] ?? $registro['metodo'];
                                    ?>
                                </span>
                                <?php else: ?>
                                -
                                <?php endif; ?>
                            </td>
                            <td class="td-acciones" style="display: none;">
                                <?php if (!$registrado): ?>
                                <div class="acciones-registro">
                                    <button onclick="registrarManual('<?php echo $aprendiz['documento']; ?>', 'facial')" 
                                            class="btn-metodo" title="Reconocimiento Facial">
                                        👤
                                    </button>
                                    <button onclick="registrarManual('<?php echo $aprendiz['documento']; ?>', 'huella')" 
                                            class="btn-metodo" title="Huella">
                                        👆
                                    </button>
                                    <button onclick="registrarManual('<?php echo $aprendiz['documento']; ?>', 'manual')" 
                                            class="btn-metodo" title="Manual">
                                        ✍️
                                    </button>
                                </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal QR Grande -->
<div id="modal-qr" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="modal-close" onclick="cerrarModalQR()">&times;</span>
        <h2>Código QR</h2>
        <div class="qr-grande">
            <div class="qr-pattern-grande"></div>
            <div class="qr-code-text-grande"><?php echo $sesionActiva['codigo_qr']; ?></div>
        </div>
        <p>Código: <strong><?php echo $sesionActiva['codigo_qr']; ?></strong></p>
    </div>
</div>

<?php endif; ?>

<style>
.materia-info-header {
    background: var(--color-sena-verde);
    color: white;
    padding: 20px;
    border-radius: var(--radio-borde);
    margin-bottom: 20px;
}

.materia-info-content h2 {
    margin: 0 0 10px 0;
}

.materia-info-content p {
    margin: 5px 0;
    opacity: 0.9;
}

.codigo-card {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.qr-container {
    margin: 20px 0;
}

.qr-code {
    width: 200px;
    height: 200px;
    background: white;
    border: 3px solid var(--color-sena-verde);
    border-radius: 10px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    position: relative;
    box-shadow: var(--sombra-suave);
}

.qr-pattern {
    width: 150px;
    height: 150px;
    background: 
        linear-gradient(90deg, #000 2px, transparent 2px),
        linear-gradient(#000 2px, transparent 2px);
    background-size: 10px 10px;
    opacity: 0.3;
}

.qr-code-text {
    position: absolute;
    bottom: 10px;
    font-size: 14px;
    font-weight: bold;
    color: var(--color-sena-verde);
    background: white;
    padding: 5px 10px;
    border-radius: 5px;
}

.codigo-manual-display {
    font-size: 48px;
    font-weight: bold;
    color: var(--color-sena-verde);
    background: white;
    padding: 30px;
    border-radius: var(--radio-borde);
    margin: 20px 0;
    letter-spacing: 8px;
    font-family: 'Courier New', monospace;
    border: 3px solid var(--color-sena-verde);
}

.codigo-instruccion {
    color: var(--color-gris-medio);
    margin: 10px 0;
}

.fila-registrado {
    background-color: #d4edda;
}

.fila-pendiente {
    background-color: #fff3cd;
}

.badge-warning {
    background-color: #ffc107;
    color: #856404;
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

.card-header-actions {
    display: flex;
    gap: 10px;
}

.acciones-registro {
    display: flex;
    gap: 5px;
}

.btn-metodo {
    padding: 8px 12px;
    border: none;
    background: var(--color-sena-verde);
    color: white;
    border-radius: 5px;
    cursor: pointer;
    font-size: 18px;
    transition: var(--transicion);
}

.btn-metodo:hover {
    background: var(--color-sena-verde-oscuro);
    transform: scale(1.1);
}

.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-content {
    background: white;
    padding: 40px;
    border-radius: var(--radio-borde);
    text-align: center;
    max-width: 500px;
}

.modal-close {
    position: absolute;
    top: 10px;
    right: 20px;
    font-size: 30px;
    cursor: pointer;
    color: var(--color-gris-medio);
}

.qr-grande {
    width: 300px;
    height: 300px;
    background: white;
    border: 5px solid var(--color-sena-verde);
    border-radius: 10px;
    margin: 20px auto;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    position: relative;
}

.qr-pattern-grande {
    width: 250px;
    height: 250px;
    background: 
        linear-gradient(90deg, #000 3px, transparent 3px),
        linear-gradient(#000 3px, transparent 3px);
    background-size: 15px 15px;
    opacity: 0.3;
}

.qr-code-text-grande {
    position: absolute;
    bottom: 15px;
    font-size: 18px;
    font-weight: bold;
    color: var(--color-sena-verde);
    background: white;
    padding: 8px 15px;
    border-radius: 5px;
}

.btn-large {
    padding: 15px 30px;
    font-size: 18px;
}
</style>

<script>
function toggleMetodoRegistro() {
    const thAcciones = document.getElementById('th-acciones');
    const tdAcciones = document.querySelectorAll('.td-acciones');
    
    if (thAcciones.style.display === 'none') {
        thAcciones.style.display = '';
        tdAcciones.forEach(td => td.style.display = '');
    } else {
        thAcciones.style.display = 'none';
        tdAcciones.forEach(td => td.style.display = 'none');
    }
}

function registrarManual(documento, metodo) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '';
    
    const inputAccion = document.createElement('input');
    inputAccion.type = 'hidden';
    inputAccion.name = 'accion';
    inputAccion.value = 'registrar_manual';
    
    const inputDoc = document.createElement('input');
    inputDoc.type = 'hidden';
    inputDoc.name = 'documento_aprendiz';
    inputDoc.value = documento;
    
    const inputMetodo = document.createElement('input');
    inputMetodo.type = 'hidden';
    inputMetodo.name = 'metodo';
    inputMetodo.value = metodo;
    
    form.appendChild(inputAccion);
    form.appendChild(inputDoc);
    form.appendChild(inputMetodo);
    
    document.body.appendChild(form);
    form.submit();
}

function mostrarQRGrande() {
    document.getElementById('modal-qr').style.display = 'flex';
}

function cerrarModalQR() {
    document.getElementById('modal-qr').style.display = 'none';
}

function copiarCodigo(codigo) {
    navigator.clipboard.writeText(codigo).then(() => {
        mostrarNotificacion('Código copiado al portapapeles', 'success');
    });
}

// Auto-refresh cada 30 segundos
setInterval(() => {
    location.reload();
}, 30000);
</script>

<?php include_once 'includes/footer.php'; ?>
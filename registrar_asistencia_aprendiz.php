<?php
/**
 * Registrar Asistencia - Aprendiz
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_fichas.php';
include_once 'includes/funciones_asistencia.php';

requiereAprendiz();

$usuario = obtenerUsuarioActual();
$ficha = obtenerFichaActual();

if (!$ficha) {
    header('Location: dashboard_aprendiz_v2.php');
    exit();
}

$materiaId = $_GET['materia'] ?? '';
$error = '';
$mensaje = '';
$metodo = $_GET['metodo'] ?? 'menu'; // menu, qr, codigo

// Obtener materia
$materias = obtenerMateriasDeFicha($ficha['codigo']);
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

// Verificar sesión activa
$sesionActiva = obtenerSesionActiva($materiaId);

if (!$sesionActiva) {
    $error = 'No hay una sesión de asistencia activa para esta materia. Consulta con tu instructor.';
}

// Procesar registro por código manual
if ($_POST && isset($_POST['accion']) && $_POST['accion'] === 'registrar_codigo') {
    $codigo = trim($_POST['codigo']);
    
    if (empty($codigo)) {
        $error = 'Por favor ingresa el código';
    } else {
        $verificacion = verificarCodigoSesion($codigo, 'manual');
        
        if ($verificacion['exito']) {
            $resultado = registrarAsistenciaEnSesion(
                $verificacion['sesion']['id'],
                $usuario['documento'],
                'manual'
            );
            
            if ($resultado['exito']) {
                header('Location: registrar_asistencia_aprendiz.php?materia=' . $materiaId . '&exito=1');
                exit();
            } else {
                $error = $resultado['mensaje'];
            }
        } else {
            $error = 'Código inválido o sesión no activa';
        }
    }
}

// Procesar registro por QR (simulado)
if ($_POST && isset($_POST['accion']) && $_POST['accion'] === 'registrar_qr') {
    $codigoQR = trim($_POST['codigo_qr']);
    
    if (empty($codigoQR)) {
        $error = 'No se detectó código QR';
    } else {
        $verificacion = verificarCodigoSesion($codigoQR, 'qr');
        
        if ($verificacion['exito']) {
            $resultado = registrarAsistenciaEnSesion(
                $verificacion['sesion']['id'],
                $usuario['documento'],
                'qr'
            );
            
            if ($resultado['exito']) {
                header('Location: registrar_asistencia_aprendiz.php?materia=' . $materiaId . '&exito=1');
                exit();
            } else {
                $error = $resultado['mensaje'];
            }
        } else {
            $error = 'Código QR inválido o sesión no activa';
        }
    }
}

// Procesar "Pasar Lista" (registro directo)
if ($_POST && isset($_POST['accion']) && $_POST['accion'] === 'pasar_lista') {
    if ($sesionActiva) {
        $resultado = registrarAsistenciaEnSesion(
            $sesionActiva['id'],
            $usuario['documento'],
            'manual'
        );
        
        if ($resultado['exito']) {
            header('Location: registrar_asistencia_aprendiz.php?materia=' . $materiaId . '&exito=1');
            exit();
        } else {
            $error = $resultado['mensaje'];
        }
    } else {
        $error = 'No hay sesión activa';
    }
}

// Verificar si ya registró
$yaRegistrado = false;
if ($sesionActiva) {
    foreach ($sesionActiva['registros'] as $registro) {
        if ($registro['documento'] === $usuario['documento']) {
            $yaRegistrado = true;
            break;
        }
    }
}

$titulo = 'Registrar Asistencia';
$mostrarTitulo = true;
include_once 'includes/header.php';
?>

<!-- Información de la Materia -->
<div class="materia-info-header">
    <div class="materia-info-content">
        <h2><?php echo $materia['nombre']; ?></h2>
        <p>Instructor: <?php echo $materia['nombre_instructor']; ?></p>
        <p>Fecha: <?php echo date('d/m/Y'); ?> | Hora: <span id="reloj-tiempo">--:--:--</span></p>
    </div>
</div>

<?php if (isset($_GET['exito'])): ?>
<div class="alert alert-success">
    <span class="alert-icon">✅</span>
    ¡Asistencia registrada exitosamente!
</div>
<?php endif; ?>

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

<?php if ($yaRegistrado): ?>
<!-- Ya Registrado -->
<div class="card">
    <div class="card-body text-center">
        <div class="success-icon">✅</div>
        <h2>¡Asistencia Registrada!</h2>
        <p>Ya registraste tu asistencia para esta clase.</p>
        <p><strong>Hora de registro:</strong> 
            <?php 
            foreach ($sesionActiva['registros'] as $registro) {
                if ($registro['documento'] === $usuario['documento']) {
                    echo $registro['hora_registro'];
                    break;
                }
            }
            ?>
        </p>
        <a href="materia_detalle.php?id=<?php echo $materiaId; ?>" class="btn btn-primary">
            Ver Detalles de la Materia
        </a>
    </div>
</div>

<?php elseif (!$sesionActiva): ?>
<!-- No hay sesión activa -->
<div class="cards-grid" style="grid-template-columns: 1fr 1fr;">
    <div class="card">
        <div class="card-body text-center">
            <div class="warning-icon">⏰</div>
            <h2>No hay sesión activa</h2>
            <p>El instructor aún no ha iniciado la sesión de asistencia para esta materia.</p>
            <p>Por favor espera a que el instructor inicie la sesión.</p>
            <button onclick="location.reload()" class="btn btn-secondary">
                🔄 Actualizar
            </button>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">👥 Compañeros de Clase</h3>
        </div>
        <div class="card-body">
            <?php 
            $aprendices = obtenerAprendicesDeFicha($ficha['codigo']);
            if (empty($aprendices)): 
            ?>
                <p class="text-center" style="color: var(--color-gris-medio);">No hay aprendices en esta ficha</p>
            <?php else: ?>
                <div class="lista-aprendices">
                    <?php foreach ($aprendices as $aprendiz): ?>
                    <div class="aprendiz-item">
                        <div class="aprendiz-avatar">👤</div>
                        <div class="aprendiz-info">
                            <strong><?php echo htmlspecialchars($aprendiz['nombre']); ?></strong>
                            <small>Doc: <?php echo htmlspecialchars($aprendiz['documento']); ?></small>
                        </div>
                        <div class="aprendiz-estado">
                            <span class="badge badge-secondary">En espera</span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php elseif ($metodo === 'menu'): ?>
<!-- Menú de Métodos con Lista de Aprendices -->
<div class="cards-grid" style="grid-template-columns: 2fr 1fr;">
    <div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">✅ Registrar Mi Asistencia</h3>
            </div>
            <div class="card-body">
                <div class="metodos-grid">
                    <button onclick="window.location.href='?materia=<?php echo $materiaId; ?>&metodo=qr'" class="metodo-btn">
                        <div class="metodo-icon">📱</div>
                        <div class="metodo-text">
                            <strong>Escanear QR</strong>
                            <small>Activa la cámara</small>
                        </div>
                    </button>
                    
                    <button onclick="window.location.href='?materia=<?php echo $materiaId; ?>&metodo=codigo'" class="metodo-btn">
                        <div class="metodo-icon">✍️</div>
                        <div class="metodo-text">
                            <strong>Código Manual</strong>
                            <small>Ingresa el código</small>
                        </div>
                    </button>
                    
                    <button onclick="pasarLista()" class="metodo-btn metodo-btn-primary">
                        <div class="metodo-icon">📋</div>
                        <div class="metodo-text">
                            <strong>Pasar Lista</strong>
                            <small>Registrar ahora</small>
                        </div>
                    </button>
                </div>
                
                <div class="info-box">
                    <p><strong>ℹ️ Información:</strong></p>
                    <p>Puedes registrar tu asistencia escaneando el QR, ingresando el código, o usando el botón "Pasar Lista".</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">👥 Compañeros</h3>
        </div>
        <div class="card-body">
            <?php 
            $aprendices = obtenerAprendicesDeFicha($ficha['codigo']);
            if (empty($aprendices)): 
            ?>
                <p class="text-center" style="color: var(--color-gris-medio);">No hay aprendices</p>
            <?php else: ?>
                <div class="lista-aprendices-compacta">
                    <?php foreach ($aprendices as $aprendiz): 
                        // Verificar si ya registró
                        $registrado = false;
                        if ($sesionActiva) {
                            foreach ($sesionActiva['registros'] as $registro) {
                                if ($registro['documento'] === $aprendiz['documento']) {
                                    $registrado = true;
                                    break;
                                }
                            }
                        }
                    ?>
                    <div class="aprendiz-item-compacto">
                        <div class="aprendiz-avatar-small">
                            <?php echo $registrado ? '✅' : '👤'; ?>
                        </div>
                        <div class="aprendiz-info-small">
                            <strong><?php echo htmlspecialchars($aprendiz['nombre']); ?></strong>
                            <?php if ($registrado): ?>
                                <span class="badge badge-success">Presente</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">Pendiente</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function pasarLista() {
    if (confirm('¿Confirmas que estás presente en clase?')) {
        // Simular registro automático
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '';
        
        const accion = document.createElement('input');
        accion.type = 'hidden';
        accion.name = 'accion';
        accion.value = 'pasar_lista';
        form.appendChild(accion);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php elseif ($metodo === 'qr'): ?>
<!-- Escanear QR -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">📱 Escanear Código QR</h3>
    </div>
    <div class="card-body">
        <div class="scanner-container">
            <div class="camera-view" id="camera-view">
                <video id="video" autoplay playsinline></video>
                <div class="scanner-overlay">
                    <div class="scanner-frame"></div>
                </div>
                <div class="scanner-instructions">
                    Coloca el código QR dentro del marco
                </div>
            </div>
            
            <div class="scanner-controls">
                <button onclick="iniciarCamara()" class="btn btn-primary" id="btn-iniciar">
                    📷 Iniciar Cámara
                </button>
                <button onclick="detenerCamara()" class="btn btn-secondary" id="btn-detener" style="display: none;">
                    ⏹️ Detener
                </button>
                <button onclick="simularEscaneoQR()" class="btn btn-success" id="btn-escanear" style="display: none;">
                    ✅ Simular Escaneo
                </button>
            </div>
            
            <form method="POST" action="" id="form-qr" style="display: none;">
                <input type="hidden" name="accion" value="registrar_qr">
                <input type="hidden" name="codigo_qr" id="codigo_qr_input">
            </form>
        </div>
        
        <div class="metodo-alternativo">
            <p>¿No puedes escanear el QR?</p>
            <a href="?materia=<?php echo $materiaId; ?>&metodo=codigo" class="btn btn-secondary">
                Usar Código Manual
            </a>
        </div>
    </div>
</div>

<?php elseif ($metodo === 'codigo'): ?>
<!-- Ingresar Código -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">✍️ Ingresar Código Manual</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <input type="hidden" name="accion" value="registrar_codigo">
            
            <div class="form-group">
                <label for="codigo" class="form-label">Código de 6 dígitos</label>
                <input 
                    type="text" 
                    id="codigo" 
                    name="codigo" 
                    class="form-input codigo-input" 
                    placeholder="000000"
                    maxlength="6"
                    pattern="[0-9]{6}"
                    required
                    autofocus
                >
                <small class="form-help">
                    Ingresa el código numérico mostrado por el instructor
                </small>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <span class="btn-icon">✅</span>
                Registrar Asistencia
            </button>
        </form>
        
        <div class="metodo-alternativo">
            <p>¿Prefieres escanear el QR?</p>
            <a href="?materia=<?php echo $materiaId; ?>&metodo=qr" class="btn btn-secondary">
                Escanear QR
            </a>
        </div>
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

.success-icon,
.warning-icon {
    font-size: 80px;
    margin: 20px 0;
}

.metodo-card {
    transition: var(--transicion);
}

.metodo-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--sombra-media);
}

.metodo-icon {
    font-size: 60px;
    margin: 20px 0;
}

.scanner-container {
    max-width: 500px;
    margin: 0 auto;
}

.camera-view {
    position: relative;
    width: 100%;
    height: 400px;
    background: #000;
    border-radius: var(--radio-borde);
    overflow: hidden;
    margin-bottom: 20px;
}

#video {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.scanner-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.scanner-frame {
    width: 250px;
    height: 250px;
    border: 3px solid var(--color-sena-verde);
    border-radius: 10px;
    box-shadow: 0 0 0 9999px rgba(0, 0, 0, 0.5);
}

.scanner-instructions {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(0, 0, 0, 0.7);
    color: white;
    padding: 10px 20px;
    border-radius: 20px;
    font-size: 14px;
}

.scanner-controls {
    display: flex;
    gap: 10px;
    justify-content: center;
    margin-bottom: 20px;
}

.codigo-input {
    font-size: 32px;
    text-align: center;
    letter-spacing: 10px;
    font-family: 'Courier New', monospace;
}

.metodo-alternativo {
    text-align: center;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #e9ecef;
}

/* Nuevos estilos para Pasar Lista */
.metodos-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.metodo-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 20px;
    background: white;
    border: 2px solid #e9ecef;
    border-radius: var(--radio-borde);
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
}

.metodo-btn:hover {
    border-color: var(--color-sena-verde);
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(57, 169, 0, 0.2);
}

.metodo-btn-primary {
    background: linear-gradient(135deg, var(--color-sena-verde) 0%, #2d7a00 100%);
    border-color: var(--color-sena-verde);
    color: white;
}

.metodo-btn-primary:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 6px 20px rgba(57, 169, 0, 0.4);
}

.metodo-btn-primary .metodo-text {
    color: white;
}

.metodo-btn .metodo-icon {
    font-size: 40px;
    margin-bottom: 10px;
}

.metodo-btn .metodo-text {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.metodo-btn .metodo-text strong {
    font-size: 16px;
    color: var(--color-gris-oscuro);
}

.metodo-btn .metodo-text small {
    font-size: 12px;
    color: var(--color-gris-medio);
}

.info-box {
    background: #f8f9fa;
    padding: 15px;
    border-radius: var(--radio-borde);
    border-left: 4px solid var(--color-sena-verde);
    margin-top: 20px;
}

.info-box p {
    margin: 5px 0;
    font-size: 14px;
}

.lista-aprendices-compacta {
    display: flex;
    flex-direction: column;
    gap: 10px;
    max-height: 500px;
    overflow-y: auto;
}

.aprendiz-item-compacto {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 8px;
    transition: all 0.2s ease;
}

.aprendiz-item-compacto:hover {
    background: #e9ecef;
}

.aprendiz-avatar-small {
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    background: white;
    border-radius: 50%;
    border: 2px solid #e9ecef;
}

.aprendiz-info-small {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.aprendiz-info-small strong {
    font-size: 14px;
    color: var(--color-gris-oscuro);
    display: block;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.aprendiz-info-small .badge {
    font-size: 11px;
    padding: 2px 8px;
    display: inline-block;
    width: fit-content;
}

.badge-success {
    background: #28a745;
    color: white;
}

.badge-secondary {
    background: #6c757d;
    color: white;
}

.lista-aprendices {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.aprendiz-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    background: #f8f9fa;
    border-radius: 8px;
    transition: all 0.2s ease;
}

.aprendiz-item:hover {
    background: #e9ecef;
    transform: translateX(5px);
}

.aprendiz-avatar {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    background: white;
    border-radius: 50%;
    border: 2px solid #e9ecef;
}

.aprendiz-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.aprendiz-info strong {
    font-size: 15px;
    color: var(--color-gris-oscuro);
}

.aprendiz-info small {
    font-size: 12px;
    color: var(--color-gris-medio);
}

.aprendiz-estado {
    display: flex;
    align-items: center;
}

@media (max-width: 768px) {
    .metodos-grid {
        grid-template-columns: 1fr;
    }
    
    .cards-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script>
let stream = null;

async function iniciarCamara() {
    try {
        stream = await navigator.mediaDevices.getUserMedia({ 
            video: { facingMode: 'environment' } 
        });
        
        const video = document.getElementById('video');
        video.srcObject = stream;
        
        document.getElementById('btn-iniciar').style.display = 'none';
        document.getElementById('btn-detener').style.display = 'inline-block';
        document.getElementById('btn-escanear').style.display = 'inline-block';
        
        mostrarNotificacion('Cámara activada', 'success');
    } catch (error) {
        console.error('Error al acceder a la cámara:', error);
        mostrarNotificacion('No se pudo acceder a la cámara. Usa el código manual.', 'error');
    }
}

function detenerCamara() {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        stream = null;
        
        document.getElementById('btn-iniciar').style.display = 'inline-block';
        document.getElementById('btn-detener').style.display = 'none';
        document.getElementById('btn-escanear').style.display = 'none';
        
        mostrarNotificacion('Cámara detenida', 'info');
    }
}

function simularEscaneoQR() {
    // Simular escaneo exitoso
    const codigoQR = prompt('Ingresa el código QR escaneado (simulación):');
    
    if (codigoQR) {
        document.getElementById('codigo_qr_input').value = codigoQR;
        document.getElementById('form-qr').submit();
    }
}

// Limpiar al salir
window.addEventListener('beforeunload', () => {
    detenerCamara();
});
</script>

<?php include_once 'includes/footer.php'; ?>
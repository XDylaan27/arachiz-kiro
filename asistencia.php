<?php
/**
 * Sistema de Registro de Asistencia
 */
include_once 'includes/sesiones.php';
include_once 'includes/datos.php';

// Verificar que esté logueado
requiereLogin();

$usuario = obtenerUsuarioActual();
$mensaje = '';
$error = '';

// Procesar registro de asistencia
if ($_POST && esAprendiz()) {
    $metodo = $_POST['metodo'] ?? '';
    $codigo = $_POST['codigo'] ?? '';
    
    if ($metodo === 'codigo' && !empty($codigo)) {
        // Validar código (simulado)
        $codigoValido = strlen($codigo) === 8 && ctype_alnum($codigo);
        
        if ($codigoValido) {
            // Registrar asistencia
            $asistenciasData = obtenerDatos(__DIR__ . '/data/asistencias.json');
            
            $nuevaAsistencia = [
                'id' => uniqid(),
                'documento' => $usuario['documento'],
                'nombre' => $usuario['nombre'],
                'ficha' => $usuario['ficha'],
                'fecha' => date('Y-m-d'),
                'hora' => date('H:i:s'),
                'metodo' => 'codigo',
                'codigo_usado' => $codigo
            ];
            
            $asistenciasData[] = $nuevaAsistencia;
            guardarDatos(__DIR__ . '/data/asistencias.json', $asistenciasData);
            
            $mensaje = 'Asistencia registrada exitosamente';
        } else {
            $error = 'Código inválido o expirado';
        }
    } else {
        // Registrar asistencia por otros métodos (simulado)
        $asistenciasData = obtenerDatos(__DIR__ . '/data/asistencias.json');
        
        $nuevaAsistencia = [
            'id' => uniqid(),
            'documento' => $usuario['documento'],
            'nombre' => $usuario['nombre'],
            'ficha' => $usuario['ficha'],
            'fecha' => date('Y-m-d'),
            'hora' => date('H:i:s'),
            'metodo' => $metodo
        ];
        
        $asistenciasData[] = $nuevaAsistencia;
        guardarDatos(__DIR__ . '/data/asistencias.json', $asistenciasData);
        
        $mensaje = 'Asistencia registrada exitosamente por ' . $metodo;
    }
}

// Obtener datos para mostrar
$asistenciasData = obtenerDatos(__DIR__ . '/data/asistencias.json');

if (esAprendiz()) {
    $titulo = 'Registrar Asistencia';
    $misAsistencias = array_filter($asistenciasData, function($asistencia) use ($usuario) {
        return $asistencia['documento'] === $usuario['documento'];
    });
} else {
    $titulo = 'Control de Asistencias';
    // Filtrar asistencias de las fichas del instructor
    $misAsistencias = array_filter($asistenciasData, function($asistencia) use ($usuario) {
        return in_array($asistencia['ficha'], $usuario['fichas']);
    });
}

$mostrarTitulo = true;
include_once 'includes/header.php';
?>

<?php if ($mensaje): ?>
<div class="alert alert-success">
    <span class="alert-icon">✅</span>
    <?php echo htmlspecialchars($mensaje); ?>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="alert alert-error">
    <span class="alert-icon">❌</span>
    <?php echo htmlspecialchars($error); ?>
</div>
<?php endif; ?>

<?php if (esAprendiz()): ?>
<!-- Panel de Registro para Aprendices -->
<div class="cards-grid">
    <!-- Métodos Biométricos Simulados -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Métodos Biométricos</h3>
        </div>
        <div class="card-body text-center">
            <button onclick="simularReconocimientoFacial()" class="btn btn-primary" style="width: 100%; margin-bottom: 10px;">
                <span class="btn-icon">👤</span>
                Reconocimiento Facial
            </button>
            <button onclick="simularLecturaHuella()" class="btn btn-primary" style="width: 100%; margin-bottom: 10px;">
                <span class="btn-icon">👆</span>
                Lectura de Huella
            </button>
            <button onclick="simularEscaneoQR()" class="btn btn-primary" style="width: 100%;">
                <span class="btn-icon">📱</span>
                Escanear Código QR
            </button>
        </div>
    </div>
    
    <!-- Registro por Código -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Código de Asistencia</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <input type="hidden" name="metodo" value="codigo">
                <div class="form-group">
                    <label for="codigo" class="form-label">Código proporcionado por el instructor:</label>
                    <input 
                        type="text" 
                        id="codigo" 
                        name="codigo" 
                        class="form-input" 
                        placeholder="Ingrese el código de 8 caracteres"
                        maxlength="8"
                        style="text-transform: uppercase;"
                        required
                    >
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <span class="btn-icon">✅</span>
                    Registrar Asistencia
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Estado de Asistencia -->
<div id="estado-asistencia"></div>

<?php endif; ?>

<!-- Historial de Asistencias -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <?php echo esAprendiz() ? 'Mi Historial de Asistencia' : 'Asistencias de Mis Fichas'; ?>
        </h3>
    </div>
    <div class="card-body">
        <?php if (empty($misAsistencias)): ?>
        <p class="text-center">No hay registros de asistencia.</p>
        <?php else: ?>
        
        <!-- Filtros -->
        <div class="filtros-asistencia">
            <div class="filtros-row">
                <div class="filtro-item">
                    <label for="filtro-fecha">Fecha:</label>
                    <input type="date" id="filtro-fecha" class="form-input" onchange="filtrarAsistencias()">
                </div>
                <?php if (esInstructor()): ?>
                <div class="filtro-item">
                    <label for="filtro-ficha">Ficha:</label>
                    <select id="filtro-ficha" class="form-select" onchange="filtrarAsistencias()">
                        <option value="">Todas las fichas</option>
                        <?php foreach ($usuario['fichas'] as $codigoFicha): ?>
                        <option value="<?php echo $codigoFicha; ?>"><?php echo $codigoFicha; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                <div class="filtro-item">
                    <label for="filtro-metodo">Método:</label>
                    <select id="filtro-metodo" class="form-select" onchange="filtrarAsistencias()">
                        <option value="">Todos los métodos</option>
                        <option value="facial">Reconocimiento Facial</option>
                        <option value="huella">Huella Dactilar</option>
                        <option value="qr">Código QR</option>
                        <option value="codigo">Código Manual</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="table-container">
            <table class="table" id="tabla-asistencias">
                <thead>
                    <tr>
                        <?php if (esInstructor()): ?>
                        <th>Aprendiz</th>
                        <th>Documento</th>
                        <th>Ficha</th>
                        <?php endif; ?>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Método</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $asistenciasOrdenadas = array_reverse($misAsistencias);
                    foreach ($asistenciasOrdenadas as $asistencia): 
                    ?>
                    <tr class="fila-asistencia" 
                        data-fecha="<?php echo $asistencia['fecha']; ?>"
                        data-ficha="<?php echo $asistencia['ficha']; ?>"
                        data-metodo="<?php echo $asistencia['metodo']; ?>">
                        <?php if (esInstructor()): ?>
                        <td><?php echo $asistencia['nombre']; ?></td>
                        <td><?php echo $asistencia['documento']; ?></td>
                        <td><?php echo $asistencia['ficha']; ?></td>
                        <?php endif; ?>
                        <td><?php echo date('d/m/Y', strtotime($asistencia['fecha'])); ?></td>
                        <td><?php echo date('H:i', strtotime($asistencia['hora'])); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $asistencia['metodo']; ?>">
                                <?php 
                                $metodos = [
                                    'facial' => 'Reconocimiento Facial',
                                    'huella' => 'Huella Dactilar', 
                                    'qr' => 'Código QR',
                                    'codigo' => 'Código Manual'
                                ];
                                echo $metodos[$asistencia['metodo']] ?? ucfirst($asistencia['metodo']);
                                ?>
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
.filtros-asistencia {
    margin-bottom: 20px;
    padding: 20px;
    background: var(--color-gris-claro);
    border-radius: var(--radio-borde);
}

.filtros-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.filtro-item label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
}

.filtro-item input,
.filtro-item select {
    width: 100%;
}
</style>

<script>
function filtrarAsistencias() {
    const fecha = document.getElementById('filtro-fecha').value;
    const ficha = document.getElementById('filtro-ficha')?.value || '';
    const metodo = document.getElementById('filtro-metodo').value;
    
    const filas = document.querySelectorAll('.fila-asistencia');
    
    filas.forEach(fila => {
        let mostrar = true;
        
        if (fecha && fila.dataset.fecha !== fecha) {
            mostrar = false;
        }
        
        if (ficha && fila.dataset.ficha !== ficha) {
            mostrar = false;
        }
        
        if (metodo && fila.dataset.metodo !== metodo) {
            mostrar = false;
        }
        
        fila.style.display = mostrar ? '' : 'none';
    });
}

// Simular registro exitoso para métodos biométricos
function registrarAsistenciaBiometrica(metodo) {
    const formData = new FormData();
    formData.append('metodo', metodo);
    
    fetch('asistencia.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(() => {
        location.reload();
    });
}

// Sobrescribir funciones del script.js para esta página
window.simularReconocimientoFacial = function() {
    mostrarNotificacion('Iniciando reconocimiento facial...', 'info');
    setTimeout(() => {
        registrarAsistenciaBiometrica('facial');
    }, 2000);
};

window.simularLecturaHuella = function() {
    mostrarNotificacion('Coloque su dedo en el lector...', 'info');
    setTimeout(() => {
        registrarAsistenciaBiometrica('huella');
    }, 2500);
};

window.simularEscaneoQR = function() {
    mostrarNotificacion('Escaneando código QR...', 'info');
    setTimeout(() => {
        registrarAsistenciaBiometrica('qr');
    }, 1500);
};
</script>

<?php include_once 'includes/footer.php'; ?>
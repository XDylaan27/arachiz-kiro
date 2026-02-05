<?php
/**
 * Sistema de Excusas
 */
include_once 'includes/sesiones.php';
include_once 'includes/datos.php';

// Verificar que esté logueado
requiereLogin();

$usuario = obtenerUsuarioActual();
$mensaje = '';
$error = '';

// Procesar envío de excusa (solo aprendices)
if ($_POST && esAprendiz()) {
    $fecha = $_POST['fecha'] ?? '';
    $motivo = trim($_POST['motivo'] ?? '');
    
    if (empty($fecha) || empty($motivo)) {
        $error = 'Por favor complete todos los campos obligatorios';
    } else {
        $excusasData = obtenerDatos(__DIR__ . '/data/excusas.json');
        
        // Manejar archivo adjunto
        $archivoNombre = '';
        if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/uploads/excusas/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $archivoNombre = uniqid() . '_' . $_FILES['archivo']['name'];
            $rutaArchivo = $uploadDir . $archivoNombre;
            
            if (move_uploaded_file($_FILES['archivo']['tmp_name'], $rutaArchivo)) {
                // Archivo subido exitosamente
            } else {
                $archivoNombre = '';
            }
        }
        
        $nuevaExcusa = [
            'id' => uniqid(),
            'documento' => $usuario['documento'],
            'nombre' => $usuario['nombre'],
            'ficha' => $usuario['ficha'],
            'fecha_falta' => $fecha,
            'motivo' => $motivo,
            'archivo' => $archivoNombre,
            'fecha_envio' => date('Y-m-d H:i:s'),
            'estado' => 'pendiente',
            'respuesta_instructor' => ''
        ];
        
        $excusasData[] = $nuevaExcusa;
        guardarDatos(__DIR__ . '/data/excusas.json', $excusasData);
        
        $mensaje = 'Excusa enviada exitosamente';
    }
}

// Procesar respuesta del instructor
if ($_POST && esInstructor() && isset($_POST['responder_excusa'])) {
    $excusaId = $_POST['excusa_id'] ?? '';
    $estado = $_POST['estado'] ?? '';
    $respuesta = trim($_POST['respuesta'] ?? '');
    
    if (!empty($excusaId) && !empty($estado)) {
        $excusasData = obtenerDatos(__DIR__ . '/data/excusas.json');
        
        foreach ($excusasData as &$excusa) {
            if ($excusa['id'] === $excusaId) {
                $excusa['estado'] = $estado;
                $excusa['respuesta_instructor'] = $respuesta;
                $excusa['fecha_respuesta'] = date('Y-m-d H:i:s');
                break;
            }
        }
        
        guardarDatos(__DIR__ . '/data/excusas.json', $excusasData);
        $mensaje = 'Respuesta enviada exitosamente';
    }
}

// Obtener excusas
$excusasData = obtenerDatos(__DIR__ . '/data/excusas.json');

if (esAprendiz()) {
    $titulo = 'Mis Excusas';
    $misExcusas = array_filter($excusasData, function($excusa) use ($usuario) {
        return $excusa['documento'] === $usuario['documento'];
    });
} else {
    $titulo = 'Excusas de Mis Aprendices';
    // Obtener excusas de aprendices de las fichas del instructor
    $misExcusas = array_filter($excusasData, function($excusa) use ($usuario) {
        return in_array($excusa['ficha'], $usuario['fichas']);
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
<!-- Formulario para enviar excusa -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Enviar Nueva Excusa</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label for="fecha" class="form-label">Fecha de la falta *</label>
                <input 
                    type="date" 
                    id="fecha" 
                    name="fecha" 
                    class="form-input"
                    max="<?php echo date('Y-m-d'); ?>"
                    required
                >
            </div>
            
            <div class="form-group">
                <label for="motivo" class="form-label">Motivo de la falta *</label>
                <textarea 
                    id="motivo" 
                    name="motivo" 
                    class="form-textarea" 
                    rows="4"
                    placeholder="Describa detalladamente el motivo de su ausencia..."
                    required
                ></textarea>
            </div>
            
            <div class="form-group">
                <label for="archivo" class="form-label">Archivo adjunto (opcional)</label>
                <input 
                    type="file" 
                    id="archivo" 
                    name="archivo" 
                    class="form-input"
                    accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                >
                <small class="form-help">
                    Formatos permitidos: PDF, JPG, PNG, DOC, DOCX. Tamaño máximo: 5MB
                </small>
                <div id="preview-archivo"></div>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <span class="btn-icon">📝</span>
                Enviar Excusa
            </button>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Lista de excusas -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <?php echo esAprendiz() ? 'Historial de Excusas' : 'Excusas Recibidas'; ?>
        </h3>
    </div>
    <div class="card-body">
        <?php if (empty($misExcusas)): ?>
        <p class="text-center">No hay excusas registradas.</p>
        <?php else: ?>
        
        <!-- Filtros -->
        <div class="filtros-excusas">
            <div class="filtros-row">
                <div class="filtro-item">
                    <label for="filtro-estado">Estado:</label>
                    <select id="filtro-estado" class="form-select" onchange="filtrarExcusas()">
                        <option value="">Todos los estados</option>
                        <option value="pendiente">Pendiente</option>
                        <option value="aprobada">Aprobada</option>
                        <option value="rechazada">Rechazada</option>
                    </select>
                </div>
                <div class="filtro-item">
                    <label for="filtro-fecha-desde">Desde:</label>
                    <input type="date" id="filtro-fecha-desde" class="form-input" onchange="filtrarExcusas()">
                </div>
                <div class="filtro-item">
                    <label for="filtro-fecha-hasta">Hasta:</label>
                    <input type="date" id="filtro-fecha-hasta" class="form-input" onchange="filtrarExcusas()">
                </div>
            </div>
        </div>
        
        <div class="excusas-lista">
            <?php 
            $excusasOrdenadas = array_reverse($misExcusas);
            foreach ($excusasOrdenadas as $excusa): 
            ?>
            <div class="excusa-item" 
                 data-estado="<?php echo $excusa['estado']; ?>"
                 data-fecha="<?php echo $excusa['fecha_falta']; ?>">
                <div class="excusa-header">
                    <div class="excusa-info">
                        <?php if (esInstructor()): ?>
                        <h4><?php echo $excusa['nombre']; ?> (<?php echo $excusa['documento']; ?>)</h4>
                        <p><strong>Ficha:</strong> <?php echo $excusa['ficha']; ?></p>
                        <?php endif; ?>
                        <p><strong>Fecha de falta:</strong> <?php echo date('d/m/Y', strtotime($excusa['fecha_falta'])); ?></p>
                        <p><strong>Enviado:</strong> <?php echo date('d/m/Y H:i', strtotime($excusa['fecha_envio'])); ?></p>
                    </div>
                    <div class="excusa-estado">
                        <span class="badge badge-estado-<?php echo $excusa['estado']; ?>">
                            <?php echo ucfirst($excusa['estado']); ?>
                        </span>
                    </div>
                </div>
                
                <div class="excusa-contenido">
                    <div class="excusa-motivo">
                        <h5>Motivo:</h5>
                        <p><?php echo nl2br(htmlspecialchars($excusa['motivo'])); ?></p>
                    </div>
                    
                    <?php if (!empty($excusa['archivo'])): ?>
                    <div class="excusa-archivo">
                        <h5>Archivo adjunto:</h5>
                        <a href="uploads/excusas/<?php echo $excusa['archivo']; ?>" 
                           target="_blank" class="btn btn-sm">
                            <span class="btn-icon">📎</span>
                            Ver archivo
                        </a>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($excusa['respuesta_instructor'])): ?>
                    <div class="excusa-respuesta">
                        <h5>Respuesta del instructor:</h5>
                        <p><?php echo nl2br(htmlspecialchars($excusa['respuesta_instructor'])); ?></p>
                        <small>Respondido el: <?php echo date('d/m/Y H:i', strtotime($excusa['fecha_respuesta'])); ?></small>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (esInstructor() && $excusa['estado'] === 'pendiente'): ?>
                    <div class="excusa-acciones">
                        <form method="POST" action="" class="respuesta-form">
                            <input type="hidden" name="responder_excusa" value="1">
                            <input type="hidden" name="excusa_id" value="<?php echo $excusa['id']; ?>">
                            
                            <div class="form-group">
                                <label for="respuesta_<?php echo $excusa['id']; ?>" class="form-label">
                                    Respuesta (opcional):
                                </label>
                                <textarea 
                                    id="respuesta_<?php echo $excusa['id']; ?>" 
                                    name="respuesta" 
                                    class="form-textarea" 
                                    rows="3"
                                    placeholder="Comentarios adicionales..."
                                ></textarea>
                            </div>
                            
                            <div class="acciones-botones">
                                <button type="submit" name="estado" value="aprobada" 
                                        class="btn btn-success">
                                    <span class="btn-icon">✅</span>
                                    Aprobar
                                </button>
                                <button type="submit" name="estado" value="rechazada" 
                                        class="btn btn-danger">
                                    <span class="btn-icon">❌</span>
                                    Rechazar
                                </button>
                            </div>
                        </form>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.form-textarea {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e9ecef;
    border-radius: var(--radio-borde);
    font-size: 16px;
    font-family: var(--fuente-principal);
    resize: vertical;
    transition: var(--transicion);
}

.form-textarea:focus {
    outline: none;
    border-color: var(--color-sena-verde);
    box-shadow: 0 0 0 3px rgba(57, 169, 0, 0.1);
}

.form-help {
    display: block;
    margin-top: 5px;
    color: var(--color-gris-medio);
    font-size: 14px;
}

.filtros-excusas {
    margin-bottom: 20px;
    padding: 20px;
    background: var(--color-gris-claro);
    border-radius: var(--radio-borde);
}

.excusas-lista {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.excusa-item {
    background: var(--color-blanco);
    border: 1px solid #e9ecef;
    border-radius: var(--radio-borde);
    overflow: hidden;
}

.excusa-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 20px;
    background: var(--color-gris-claro);
    border-bottom: 1px solid #e9ecef;
}

.excusa-info h4 {
    margin: 0 0 5px 0;
    color: var(--color-sena-verde);
}

.excusa-info p {
    margin: 3px 0;
    font-size: 14px;
    color: var(--color-gris-medio);
}

.badge-estado-pendiente {
    background-color: var(--color-advertencia);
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

.excusa-contenido {
    padding: 20px;
}

.excusa-motivo,
.excusa-archivo,
.excusa-respuesta {
    margin-bottom: 20px;
}

.excusa-motivo h5,
.excusa-archivo h5,
.excusa-respuesta h5 {
    margin: 0 0 10px 0;
    color: var(--color-gris-oscuro);
}

.excusa-respuesta {
    background: #f8f9fa;
    padding: 15px;
    border-radius: var(--radio-borde);
    border-left: 4px solid var(--color-sena-verde);
}

.excusa-acciones {
    border-top: 1px solid #e9ecef;
    padding-top: 20px;
}

.acciones-botones {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

.btn-success {
    background-color: var(--color-exito);
    color: white;
}

.btn-success:hover {
    background-color: #218838;
}

.btn-danger {
    background-color: var(--color-error);
    color: white;
}

.btn-danger:hover {
    background-color: #c82333;
}

@media (max-width: 768px) {
    .excusa-header {
        flex-direction: column;
        gap: 15px;
    }
    
    .acciones-botones {
        flex-direction: column;
    }
}
</style>

<script>
function filtrarExcusas() {
    const estado = document.getElementById('filtro-estado').value;
    const fechaDesde = document.getElementById('filtro-fecha-desde').value;
    const fechaHasta = document.getElementById('filtro-fecha-hasta').value;
    
    const excusas = document.querySelectorAll('.excusa-item');
    
    excusas.forEach(excusa => {
        let mostrar = true;
        
        if (estado && excusa.dataset.estado !== estado) {
            mostrar = false;
        }
        
        const fechaExcusa = excusa.dataset.fecha;
        if (fechaDesde && fechaExcusa < fechaDesde) {
            mostrar = false;
        }
        
        if (fechaHasta && fechaExcusa > fechaHasta) {
            mostrar = false;
        }
        
        excusa.style.display = mostrar ? '' : 'none';
    });
}

// Previsualizar archivo
document.getElementById('archivo')?.addEventListener('change', function(e) {
    const archivo = e.target.files[0];
    const preview = document.getElementById('preview-archivo');
    
    if (archivo) {
        const reader = new FileReader();
        reader.onload = function(e) {
            if (archivo.type.startsWith('image/')) {
                preview.innerHTML = `
                    <div style="margin-top: 10px;">
                        <img src="${e.target.result}" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 4px;">
                    </div>
                `;
            } else {
                preview.innerHTML = `
                    <div style="margin-top: 10px; padding: 10px; background: #f8f9fa; border-radius: 4px;">
                        <p><strong>Archivo seleccionado:</strong> ${archivo.name}</p>
                        <p><strong>Tamaño:</strong> ${(archivo.size / 1024).toFixed(2)} KB</p>
                    </div>
                `;
            }
        };
        reader.readAsDataURL(archivo);
    } else {
        preview.innerHTML = '';
    }
});
</script>

<?php include_once 'includes/footer.php'; ?>
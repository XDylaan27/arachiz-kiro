<?php
/**
 * Enviar Excusa - Aprendiz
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
$error = '';
$mensaje = '';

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

// Procesar envío de excusa
if ($_POST && isset($_POST['accion']) && $_POST['accion'] === 'enviar_excusa') {
    $fechasFalta = $_POST['fechas_falta'] ?? [];
    $motivo = trim($_POST['motivo'] ?? '');
    
    if (empty($fechasFalta) || empty($motivo)) {
        $error = 'Por favor completa todos los campos obligatorios';
    } else {
        $docInstructor = $materia['documento_instructor'] ?? $materia['instructor'] ?? '';
        $datos = [
            'materia_id' => $materiaId,
            'materia_nombre' => $materia['nombre'],
            'documento_instructor' => $docInstructor,
            'instructor' => $docInstructor, // Compatibilidad
            'documento_aprendiz' => $usuario['documento'],
            'nombre_aprendiz' => $usuario['nombre'],
            'ficha' => $ficha['codigo'],
            'fechas_falta' => $fechasFalta,
            'motivo' => $motivo,
            'archivo' => $_FILES['archivo'] ?? null
        ];
        
        $resultado = enviarExcusa($datos);
        
        if ($resultado['exito']) {
            header('Location: mis_excusas.php?materia=' . $materiaId . '&mensaje=Excusa enviada exitosamente');
            exit();
        } else {
            $error = $resultado['mensaje'];
        }
    }
}

$titulo = 'Enviar Excusa';
$mostrarTitulo = true;
include_once 'includes/header.php';
?>

<!-- Información de la Materia -->
<div class="materia-info-box">
    <h3>📖 <?php echo $materia['nombre']; ?></h3>
    <p>Instructor: <?php echo $materia['nombre_instructor']; ?></p>
</div>

<?php if ($error): ?>
<div class="alert alert-error">
    <span class="alert-icon">⚠️</span>
    <?php echo htmlspecialchars($error); ?>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">📝 Nueva Excusa</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="accion" value="enviar_excusa">
            
            <div class="form-group">
                <label class="form-label">Fecha(s) de Falta *</label>
                <div class="fechas-selector">
                    <div class="fecha-item">
                        <input type="date" name="fechas_falta[]" class="form-input" 
                               max="<?php echo date('Y-m-d'); ?>" required>
                        <button type="button" onclick="agregarFecha()" class="btn-add-fecha">➕</button>
                    </div>
                </div>
                <small class="form-help">
                    Puedes agregar múltiples fechas si faltaste varios días
                </small>
            </div>
            
            <div class="form-group">
                <label for="motivo" class="form-label">Motivo de la Falta *</label>
                <textarea 
                    id="motivo" 
                    name="motivo" 
                    class="form-textarea" 
                    rows="5"
                    placeholder="Describe detalladamente el motivo de tu ausencia..."
                    required
                ></textarea>
            </div>
            
            <div class="form-group">
                <label for="archivo" class="form-label">Archivo Adjunto (Opcional)</label>
                <input 
                    type="file" 
                    id="archivo" 
                    name="archivo" 
                    class="form-input"
                    accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                >
                <small class="form-help">
                    Formatos permitidos: PDF, JPG, PNG, DOC, DOCX. Máximo 5MB
                </small>
                <div id="preview-archivo"></div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <span class="btn-icon">📤</span>
                    Enviar Excusa
                </button>
                <a href="materia_detalle.php?id=<?php echo $materiaId; ?>" class="btn btn-secondary">
                    <span class="btn-icon">↩️</span>
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<style>
.materia-info-box {
    background: var(--color-gris-claro);
    padding: 20px;
    border-radius: var(--radio-borde);
    margin-bottom: 20px;
}

.materia-info-box h3 {
    margin: 0 0 10px 0;
    color: var(--color-sena-verde);
}

.materia-info-box p {
    margin: 0;
    color: var(--color-gris-medio);
}

.fechas-selector {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.fecha-item {
    display: flex;
    gap: 10px;
    align-items: center;
}

.fecha-item input {
    flex: 1;
}

.btn-add-fecha {
    padding: 10px 15px;
    background: var(--color-sena-verde);
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

.btn-add-fecha:hover {
    background: var(--color-sena-verde-oscuro);
}

.btn-remove-fecha {
    padding: 10px 15px;
    background: var(--color-error);
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

.btn-remove-fecha:hover {
    background: #c82333;
}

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

.form-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

@media (max-width: 768px) {
    .form-actions {
        flex-direction: column;
    }
}
</style>

<script>
function agregarFecha() {
    const container = document.querySelector('.fechas-selector');
    const nuevaFecha = document.createElement('div');
    nuevaFecha.className = 'fecha-item';
    nuevaFecha.innerHTML = `
        <input type="date" name="fechas_falta[]" class="form-input" 
               max="<?php echo date('Y-m-d'); ?>" required>
        <button type="button" onclick="eliminarFecha(this)" class="btn-remove-fecha">❌</button>
    `;
    container.appendChild(nuevaFecha);
}

function eliminarFecha(btn) {
    btn.parentElement.remove();
}

// Preview de archivo
document.getElementById('archivo')?.addEventListener('change', function(e) {
    const archivo = e.target.files[0];
    const preview = document.getElementById('preview-archivo');
    
    if (archivo) {
        const reader = new FileReader();
        reader.onload = function(e) {
            if (archivo.type.startsWith('image/')) {
                preview.innerHTML = `
                    <div style="margin-top: 10px;">
                        <img src="${e.target.result}" alt="Preview" 
                             style="max-width: 200px; max-height: 200px; border-radius: 5px;">
                    </div>
                `;
            } else {
                preview.innerHTML = `
                    <div style="margin-top: 10px; padding: 10px; background: #f8f9fa; border-radius: 5px;">
                        <p><strong>📎 Archivo:</strong> ${archivo.name}</p>
                        <p><strong>📊 Tamaño:</strong> ${(archivo.size / 1024).toFixed(2)} KB</p>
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
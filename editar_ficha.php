<?php
/**
 * Editar Ficha (Solo Administrador)
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_fichas.php';

requiereInstructor();

$usuario = obtenerUsuarioActual();
$codigoFicha = $_GET['codigo'] ?? '';
$error = '';
$mensaje = '';

if (empty($codigoFicha)) {
    header('Location: dashboard_instructor_v2.php');
    exit();
}

// Obtener ficha
$ficha = obtenerFichaPorCodigo($codigoFicha);

if (!$ficha) {
    die('Ficha no encontrada');
}

// Verificar que sea administrador
if (!esAdministradorActual($codigoFicha)) {
    die('Solo el administrador de la ficha puede editarla');
}

// Procesar formulario
if ($_POST && isset($_POST['accion']) && $_POST['accion'] === 'editar') {
    $numeroFicha = trim($_POST['numero_ficha'] ?? '');
    $regional = trim($_POST['regional'] ?? '');
    $centro = trim($_POST['centro'] ?? '');
    $nivel = $_POST['nivel'] ?? '';
    $jornada = $_POST['jornada'] ?? '';
    $duracion = trim($_POST['duracion'] ?? '');
    
    if (empty($numeroFicha) || empty($regional) || empty($centro) || empty($nivel) || empty($jornada)) {
        $error = 'Por favor complete todos los campos obligatorios';
    } else {
        $resultado = editarFicha($codigoFicha, [
            'numero_ficha' => $numeroFicha,
            'regional' => $regional,
            'centro' => $centro,
            'nivel' => $nivel,
            'jornada' => $jornada,
            'duracion' => $duracion
        ], $usuario['documento']);
        
        if ($resultado['exito']) {
            header('Location: ver_ficha.php?codigo=' . $codigoFicha . '&mensaje=' . urlencode($resultado['mensaje']));
            exit();
        } else {
            $error = $resultado['mensaje'];
        }
    }
}

$titulo = 'Editar Ficha';
$mostrarTitulo = true;
include_once 'includes/header.php';
?>

<div class="page-header">
    <h2>✏️ Editar Ficha</h2>
    <a href="ver_ficha.php?codigo=<?php echo $codigoFicha; ?>" class="btn btn-secondary">
        <span class="btn-icon">←</span>
        Volver a la Ficha
    </a>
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

<div class="card">
    <div class="card-header">
        <h3 class="card-title">📝 Información de la Ficha</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="" class="form-ficha">
            <input type="hidden" name="accion" value="editar">
            
            <div class="form-group">
                <label for="numero_ficha" class="form-label">Número de Ficha *</label>
                <input 
                    type="text" 
                    id="numero_ficha" 
                    name="numero_ficha" 
                    class="form-input" 
                    placeholder="Ej: 2693093"
                    value="<?php echo htmlspecialchars($ficha['numero_ficha']); ?>"
                    required
                >
                <small class="form-help">Número único de identificación de la ficha</small>
            </div>
            
            <div class="form-group">
                <label for="regional" class="form-label">Regional *</label>
                <input 
                    type="text" 
                    id="regional" 
                    name="regional" 
                    class="form-input" 
                    placeholder="Ej: Regional Tolima"
                    value="<?php echo htmlspecialchars($ficha['regional']); ?>"
                    required
                >
                <small class="form-help">Regional del SENA donde se encuentra la ficha</small>
            </div>
            
            <div class="form-group">
                <label for="centro" class="form-label">Centro de Formación *</label>
                <input 
                    type="text" 
                    id="centro" 
                    name="centro" 
                    class="form-input" 
                    placeholder="Ej: Centro de Industria y Construcción"
                    value="<?php echo htmlspecialchars($ficha['centro']); ?>"
                    required
                >
                <small class="form-help">Nombre completo del centro de formación</small>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="nivel" class="form-label">Nivel de Formación *</label>
                    <select id="nivel" name="nivel" class="form-select" required>
                        <option value="">Seleccione el nivel</option>
                        <option value="tecnico" <?php echo $ficha['nivel'] === 'tecnico' ? 'selected' : ''; ?>>
                            Técnico
                        </option>
                        <option value="tecnologo" <?php echo $ficha['nivel'] === 'tecnologo' ? 'selected' : ''; ?>>
                            Tecnólogo
                        </option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="jornada" class="form-label">Jornada *</label>
                    <select id="jornada" name="jornada" class="form-select" required>
                        <option value="">Seleccione la jornada</option>
                        <option value="diurna" <?php echo $ficha['jornada'] === 'diurna' ? 'selected' : ''; ?>>
                            Diurna (6:00 AM - 12:00 PM)
                        </option>
                        <option value="tarde" <?php echo $ficha['jornada'] === 'tarde' ? 'selected' : ''; ?>>
                            Tarde (12:00 PM - 6:00 PM)
                        </option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="duracion" class="form-label">Duración del Programa</label>
                <input 
                    type="text" 
                    id="duracion" 
                    name="duracion" 
                    class="form-input" 
                    placeholder="Ej: 18 meses, 2 años"
                    value="<?php echo htmlspecialchars($ficha['duracion'] ?? ''); ?>"
                >
                <small class="form-help">Duración total del programa de formación (opcional)</small>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <span class="btn-icon">💾</span>
                    Guardar Cambios
                </button>
                <a href="ver_ficha.php?codigo=<?php echo $codigoFicha; ?>" class="btn btn-secondary">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<div class="info-box">
    <h4>ℹ️ Información Importante</h4>
    <ul>
        <li>Solo el administrador de la ficha puede editar esta información</li>
        <li>Los cambios se aplicarán inmediatamente</li>
        <li>El código de la ficha no se puede modificar</li>
        <li>Los campos marcados con * son obligatorios</li>
    </ul>
</div>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.page-header h2 {
    margin: 0;
    color: var(--color-sena-verde);
}

.form-ficha {
    max-width: 800px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-actions {
    display: flex;
    gap: 10px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 2px solid #e9ecef;
}

.info-box {
    background: #e7f3ff;
    border-left: 4px solid #2196F3;
    padding: 20px;
    margin-top: 20px;
    border-radius: var(--radio-borde);
}

.info-box h4 {
    margin-top: 0;
    color: #1976D2;
}

.info-box ul {
    margin: 10px 0 0 0;
    padding-left: 20px;
}

.info-box li {
    margin: 8px 0;
    color: var(--color-gris-oscuro);
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .form-actions .btn {
        width: 100%;
    }
}
</style>

<?php include_once 'includes/footer.php'; ?>

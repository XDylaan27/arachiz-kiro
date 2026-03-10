<?php
/**
 * Gestión de Fichas - Crear o Unirse
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_fichas.php';

requiereLogin();

$usuario = obtenerUsuarioActual();
$error = '';
$mensaje = '';
$accion = $_GET['accion'] ?? 'menu'; // menu, crear, unirse

// Procesar creación de ficha (solo instructores)
if ($_POST && isset($_POST['accion']) && $_POST['accion'] === 'crear_ficha' && esInstructor()) {
    $datos = [
        'codigo' => 'F' . strtoupper(substr(uniqid(), -6)),
        'numero_ficha' => trim($_POST['numero_ficha']),
        'lugar' => trim($_POST['lugar']),
        'regional' => trim($_POST['regional']),
        'centro' => trim($_POST['centro']),
        'nivel' => $_POST['nivel'],
        'duracion' => trim($_POST['duracion']),
        'jornada' => $_POST['jornada'],
        'administrador' => $usuario['documento']
    ];
    
    if (empty($datos['numero_ficha']) || empty($datos['regional']) || empty($datos['centro'])) {
        $error = 'Por favor complete todos los campos obligatorios';
    } else {
        $ficha = crearFicha($datos);
        $mensaje = 'Ficha creada exitosamente. Código: ' . $ficha['codigo'];
        header('Location: ver_ficha.php?codigo=' . $ficha['codigo']);
        exit();
    }
}

// Procesar unión a ficha
if ($_POST && isset($_POST['accion']) && $_POST['accion'] === 'unirse_ficha') {
    $codigoInvitacion = trim($_POST['codigo_invitacion']);
    
    if (empty($codigoInvitacion)) {
        $error = 'Por favor ingrese el código de invitación';
    } else {
        if (esAprendiz()) {
            $resultado = unirAprendizAFicha($usuario['documento'], $codigoInvitacion);
        } else {
            $resultado = unirInstructorAFicha($usuario['documento'], $codigoInvitacion);
        }
        
        if ($resultado['exito']) {
            $mensaje = $resultado['mensaje'];
            if (esAprendiz()) {
                // Actualizar sesión
                $_SESSION['ficha'] = $resultado['ficha']['codigo'];
                header('Location: dashboard_aprendiz_v2.php');
                exit();
            } else {
                // Redirigir a agregar materia
                header('Location: agregar_materia.php?ficha=' . $resultado['ficha']['codigo']);
                exit();
            }
        } else {
            $error = $resultado['mensaje'];
        }
    }
}

$titulo = 'Gestionar Ficha';
$mostrarTitulo = true;
include_once 'includes/header.php';
?>

<div class="cards-grid">
    <?php if ($accion === 'menu'): ?>
    <!-- Menú Principal -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">¿Qué deseas hacer?</h3>
        </div>
        <div class="card-body">
            <?php if (esInstructor()): ?>
            <a href="?accion=crear" class="btn btn-primary" style="width: 100%; margin-bottom: 15px;">
                <span class="btn-icon">➕</span>
                Crear Nueva Ficha
            </a>
            <?php endif; ?>
            
            <a href="?accion=unirse" class="btn btn-secondary" style="width: 100%;">
                <span class="btn-icon">🔗</span>
                Unirse a una Ficha
            </a>
        </div>
    </div>
    
    <?php elseif ($accion === 'crear' && esInstructor()): ?>
    <!-- Formulario Crear Ficha -->
    <div class="card" style="grid-column: 1 / -1;">
        <div class="card-header">
            <h3 class="card-title">Crear Nueva Ficha</h3>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
            <div class="alert alert-error">
                <span class="alert-icon">⚠️</span>
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <input type="hidden" name="accion" value="crear_ficha">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="numero_ficha" class="form-label">Número de Ficha *</label>
                        <input 
                            type="text" 
                            id="numero_ficha" 
                            name="numero_ficha" 
                            class="form-input" 
                            placeholder="Ej: 2693093"
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="nivel" class="form-label">Nivel *</label>
                        <select id="nivel" name="nivel" class="form-select" required>
                            <option value="">Seleccione...</option>
                            <option value="tecnico">Técnico</option>
                            <option value="tecnologo">Tecnólogo</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="regional" class="form-label">Regional *</label>
                        <input 
                            type="text" 
                            id="regional" 
                            name="regional" 
                            class="form-input" 
                            placeholder="Ej: Regional Tolima"
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="centro" class="form-label">Centro de Formación *</label>
                        <input 
                            type="text" 
                            id="centro" 
                            name="centro" 
                            class="form-input" 
                            placeholder="Ej: Centro de Industria y Construcción"
                            required
                        >
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="duracion" class="form-label">Duración</label>
                        <input 
                            type="text" 
                            id="duracion" 
                            name="duracion" 
                            class="form-input" 
                            placeholder="Ej: 24 meses"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="jornada" class="form-label">Jornada *</label>
                        <select id="jornada" name="jornada" class="form-select" required>
                            <option value="">Seleccione...</option>
                            <option value="diurna">Diurna (6:00 AM - 12:00 PM)</option>
                            <option value="tarde">Tarde (12:00 PM - 6:00 PM)</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="lugar" class="form-label">Lugar/Sede</label>
                    <input 
                        type="text" 
                        id="lugar" 
                        name="lugar" 
                        class="form-input" 
                        placeholder="Ej: Sede Principal - Ibagué"
                    >
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <span class="btn-icon">✅</span>
                        Crear Ficha
                    </button>
                    <a href="?accion=menu" class="btn btn-secondary">
                        <span class="btn-icon">↩️</span>
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <?php elseif ($accion === 'unirse'): ?>
    <!-- Formulario Unirse a Ficha -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Unirse a una Ficha</h3>
        </div>
        <div class="card-body">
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
            
            <form method="POST" action="">
                <input type="hidden" name="accion" value="unirse_ficha">
                
                <div class="form-group">
                    <label for="codigo_invitacion" class="form-label">Código de Invitación</label>
                    <input 
                        type="text" 
                        id="codigo_invitacion" 
                        name="codigo_invitacion" 
                        class="form-input" 
                        placeholder="Ingrese el código de 8 caracteres"
                        maxlength="8"
                        style="text-transform: uppercase; font-size: 18px; text-align: center; letter-spacing: 2px;"
                        required
                    >
                    <small class="form-help">
                        <?php if (esAprendiz()): ?>
                        Solicita el código de invitación al administrador de la ficha
                        <?php else: ?>
                        Solicita el código de invitación para instructores al administrador de la ficha
                        <?php endif; ?>
                    </small>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <span class="btn-icon">🔗</span>
                        Unirse a Ficha
                    </button>
                    <a href="?accion=menu" class="btn btn-secondary">
                        <span class="btn-icon">↩️</span>
                        Volver
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">ℹ️ Información</h3>
        </div>
        <div class="card-body">
            <p><strong>¿Qué es el código de invitación?</strong></p>
            <p>Es un código único de 8 caracteres que te permite unirte a una ficha existente.</p>
            
            <?php if (esAprendiz()): ?>
            <p><strong>Como aprendiz:</strong></p>
            <ul>
                <li>Solo puedes estar en una ficha a la vez</li>
                <li>El código te lo proporciona el instructor administrador</li>
                <li>Una vez unido, verás todas las materias de la ficha</li>
            </ul>
            <?php else: ?>
            <p><strong>Como instructor:</strong></p>
            <ul>
                <li>Puedes dictar en múltiples fichas</li>
                <li>Después de unirte, deberás agregar tus materias</li>
                <li>Cada materia puede ser técnica o transversal</li>
            </ul>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.form-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.form-help {
    display: block;
    margin-top: 5px;
    color: var(--color-gris-medio);
    font-size: 14px;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .form-actions {
        flex-direction: column;
    }
}
</style>

<?php include_once 'includes/footer.php'; ?>
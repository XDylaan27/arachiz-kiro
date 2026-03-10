<?php
/**
 * Agregar Materia a una Ficha
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_fichas.php';

requiereInstructor();

$usuario = obtenerUsuarioActual();
$codigoFicha = $_GET['ficha'] ?? '';
$error = '';
$mensaje = '';

if (empty($codigoFicha)) {
    header('Location: dashboard_instructor_v2.php');
    exit();
}

$ficha = obtenerFichaPorCodigo($codigoFicha);
if (!$ficha) {
    $error = 'Ficha no encontrada';
}

// Procesar agregar materia
if ($_POST && isset($_POST['accion']) && $_POST['accion'] === 'agregar_materia') {
    $datos = [
        'nombre' => trim($_POST['nombre_materia']),
        'instructor' => $usuario['documento'],
        'nombre_instructor' => $usuario['nombre'],
        'tipo' => $_POST['tipo'],
        'ficha' => $codigoFicha
    ];
    
    if (empty($datos['nombre']) || empty($datos['tipo'])) {
        $error = 'Por favor complete todos los campos';
    } else {
        $resultado = agregarMateria($datos);
        if ($resultado['exito']) {
            $mensaje = $resultado['mensaje'];
        } else {
            $error = $resultado['mensaje'];
        }
    }
}

$materias = obtenerMateriasDeFicha($codigoFicha);
$misMaterias = array_filter($materias, function($m) use ($usuario) {
    $docInstructor = $m['documento_instructor'] ?? $m['instructor'] ?? '';
    return $docInstructor === $usuario['documento'];
});

$titulo = 'Agregar Materias';
$mostrarTitulo = true;
include_once 'includes/header.php';
?>

<div class="cards-grid">
    <!-- Información de la Ficha -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">📋 Información de la Ficha</h3>
        </div>
        <div class="card-body">
            <p><strong>Número:</strong> <?php echo $ficha['numero_ficha']; ?></p>
            <p><strong>Código:</strong> <?php echo $ficha['codigo']; ?></p>
            <p><strong>Regional:</strong> <?php echo $ficha['regional']; ?></p>
            <p><strong>Centro:</strong> <?php echo $ficha['centro']; ?></p>
            <p><strong>Nivel:</strong> <?php echo ucfirst($ficha['nivel']); ?></p>
            <p><strong>Jornada:</strong> <?php echo ucfirst($ficha['jornada']); ?></p>
            
            <?php if (esAdministradorActual($codigoFicha)): ?>
            <div class="admin-badge">
                <span class="badge badge-success">👑 Administrador</span>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Formulario Agregar Materia -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">➕ Agregar Nueva Materia</h3>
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
                <input type="hidden" name="accion" value="agregar_materia">
                
                <div class="form-group">
                    <label for="nombre_materia" class="form-label">Nombre de la Materia *</label>
                    <input 
                        type="text" 
                        id="nombre_materia" 
                        name="nombre_materia" 
                        class="form-input" 
                        placeholder="Ej: Programación Web"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label for="tipo" class="form-label">Tipo de Materia *</label>
                    <select id="tipo" name="tipo" class="form-select" required>
                        <option value="">Seleccione...</option>
                        <option value="tecnica">📘 Técnica</option>
                        <option value="transversal">📗 Transversal</option>
                    </select>
                    <small class="form-help">
                        <strong>Técnica:</strong> Materias específicas del programa<br>
                        <strong>Transversal:</strong> Materias complementarias (ética, emprendimiento, etc.)
                    </small>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Instructor</label>
                    <input 
                        type="text" 
                        class="form-input" 
                        value="<?php echo $usuario['nombre']; ?>"
                        disabled
                    >
                    <small class="form-help">Tú serás el instructor de esta materia</small>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <span class="btn-icon">✅</span>
                    Agregar Materia
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Mis Materias en esta Ficha -->
<?php if (!empty($misMaterias)): ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">📚 Mis Materias en esta Ficha</h3>
    </div>
    <div class="card-body">
        <div class="materias-lista-grid">
            <?php foreach ($misMaterias as $materia): ?>
            <div class="materia-card">
                <div class="materia-icon-tipo">
                    <?php echo $materia['tipo'] === 'tecnica' ? '📘' : '📗'; ?>
                </div>
                <div class="materia-info">
                    <h4><?php echo $materia['nombre']; ?></h4>
                    <p class="materia-tipo"><?php echo ucfirst($materia['tipo']); ?></p>
                </div>
                <?php if (esAdministradorActual($codigoFicha)): ?>
                <button onclick="eliminarMateria('<?php echo $materia['id']; ?>')" 
                        class="btn-eliminar" title="Eliminar materia">
                    ❌
                </button>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Todas las Materias de la Ficha -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">📖 Todas las Materias de la Ficha</h3>
    </div>
    <div class="card-body">
        <?php if (empty($materias)): ?>
        <p class="text-center">No hay materias agregadas aún</p>
        <?php else: ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Materia</th>
                        <th>Instructor</th>
                        <th>Tipo</th>
                        <th>Fecha Agregada</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($materias as $materia): ?>
                    <tr>
                        <td><?php echo $materia['nombre']; ?></td>
                        <td><?php echo $materia['nombre_instructor']; ?></td>
                        <td>
                            <span class="badge badge-<?php echo $materia['tipo']; ?>">
                                <?php echo $materia['tipo'] === 'tecnica' ? '📘 Técnica' : '📗 Transversal'; ?>
                            </span>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($materia['fecha_creacion'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="form-actions">
    <a href="ver_ficha.php?codigo=<?php echo $codigoFicha; ?>" class="btn btn-primary">
        <span class="btn-icon">👁️</span>
        Ver Ficha Completa
    </a>
    <a href="dashboard_instructor_v2.php" class="btn btn-secondary">
        <span class="btn-icon">🏠</span>
        Volver al Dashboard
    </a>
</div>

<style>
.admin-badge {
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #e9ecef;
}

.materias-lista-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 15px;
}

.materia-card {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    background: var(--color-gris-claro);
    border-radius: var(--radio-borde);
    position: relative;
}

.materia-icon-tipo {
    font-size: 32px;
}

.materia-info h4 {
    margin: 0 0 5px 0;
    font-size: 16px;
    color: var(--color-gris-oscuro);
}

.materia-tipo {
    margin: 0;
    font-size: 12px;
    color: var(--color-gris-medio);
}

.btn-eliminar {
    position: absolute;
    top: 5px;
    right: 5px;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 14px;
    opacity: 0.6;
    transition: var(--transicion);
}

.btn-eliminar:hover {
    opacity: 1;
    transform: scale(1.2);
}

.badge-tecnica {
    background-color: #007bff;
    color: white;
}

.badge-transversal {
    background-color: #28a745;
    color: white;
}

.form-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

@media (max-width: 768px) {
    .materias-lista-grid {
        grid-template-columns: 1fr;
    }
    
    .form-actions {
        flex-direction: column;
    }
}
</style>

<script>
function eliminarMateria(idMateria) {
    if (confirm('¿Estás seguro de eliminar esta materia?')) {
        // Implementar eliminación
        window.location.href = 'eliminar_materia.php?id=' + idMateria + '&ficha=<?php echo $codigoFicha; ?>';
    }
}
</script>

<?php include_once 'includes/footer.php'; ?>
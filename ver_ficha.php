<?php
/**
 * Ver Detalles Completos de una Ficha
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_fichas.php';

requiereLogin();

$usuario = obtenerUsuarioActual();
$codigoFicha = $_GET['codigo'] ?? '';

if (empty($codigoFicha)) {
    header('Location: ' . (esAprendiz() ? 'dashboard_aprendiz_v2.php' : 'dashboard_instructor_v2.php'));
    exit();
}

$ficha = obtenerFichaPorCodigo($codigoFicha);
if (!$ficha) {
    die('Ficha no encontrada');
}

// Verificar permisos
$esAdmin = esAdministradorActual($codigoFicha);
$puedeVer = false;

if (esAprendiz()) {
    $puedeVer = ($usuario['ficha'] === $codigoFicha);
} else {
    // Instructor puede ver si dicta en esta ficha o es admin
    $materias = obtenerMateriasDeFicha($codigoFicha);
    foreach ($materias as $materia) {
        if ($materia['instructor'] === $usuario['documento']) {
            $puedeVer = true;
            break;
        }
    }
    if ($esAdmin) $puedeVer = true;
}

if (!$puedeVer) {
    die('No tienes permisos para ver esta ficha');
}

$materias = obtenerMateriasDeFicha($codigoFicha);
$aprendices = obtenerAprendicesDeFicha($codigoFicha);
$instructores = obtenerInstructoresDeFicha($codigoFicha);

$titulo = 'Ficha ' . $ficha['numero_ficha'];
$mostrarTitulo = true;
include_once 'includes/header.php';
?>

<!-- Información Principal -->
<div class="ficha-header-card">
    <div class="ficha-header-content">
        <div class="ficha-header-info">
            <h2>Ficha <?php echo $ficha['numero_ficha']; ?></h2>
            <p class="ficha-subtitle"><?php echo $ficha['regional']; ?> - <?php echo $ficha['centro']; ?></p>
            <div class="ficha-badges">
                <span class="badge badge-nivel"><?php echo ucfirst($ficha['nivel']); ?></span>
                <span class="badge badge-jornada"><?php echo ucfirst($ficha['jornada']); ?></span>
                <?php if ($esAdmin): ?>
                <span class="badge badge-admin">👑 Administrador</span>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if ($esAdmin): ?>
        <div class="ficha-header-actions">
            <a href="editar_ficha.php?codigo=<?php echo $ficha['codigo']; ?>" class="btn btn-secondary">
                <span class="btn-icon">✏️</span>
                Editar Ficha
            </a>
            <a href="gestionar_horario.php?ficha=<?php echo $ficha['codigo']; ?>" class="btn btn-primary">
                <span class="btn-icon">📅</span>
                Gestionar Horario
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Estadísticas -->
<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-icon">🎓</span>
        <div class="stat-number"><?php echo count($aprendices); ?></div>
        <div class="stat-label">Aprendices</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">👨‍🏫</span>
        <div class="stat-number"><?php echo count($instructores); ?></div>
        <div class="stat-label">Instructores</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">📖</span>
        <div class="stat-number"><?php echo count($materias); ?></div>
        <div class="stat-label">Materias</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">🕐</span>
        <div class="stat-number" id="reloj-tiempo">--:--:--</div>
        <div class="stat-label">Hora Actual</div>
    </div>
</div>

<!-- Tabs -->
<div class="tabs-container">
    <div class="tabs-header">
        <button class="tab-btn active" onclick="cambiarTab('materias')">📖 Materias</button>
        <button class="tab-btn" onclick="cambiarTab('aprendices')">🎓 Aprendices</button>
        <button class="tab-btn" onclick="cambiarTab('instructores')">👨‍🏫 Instructores</button>
        <?php if ($esAdmin): ?>
        <button class="tab-btn" onclick="cambiarTab('codigos')">🔑 Códigos</button>
        <?php endif; ?>
    </div>
    
    <!-- Tab Materias -->
    <div class="tab-content active" id="tab-materias">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">📖 Materias de la Ficha</h3>
                <?php if (esInstructor()): ?>
                <a href="agregar_materia.php?ficha=<?php echo $ficha['codigo']; ?>" class="btn btn-sm btn-primary">
                    <span class="btn-icon">➕</span>
                    Agregar Materia
                </a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (empty($materias)): ?>
                <p class="text-center">No hay materias agregadas aún</p>
                <?php else: ?>
                <div class="materias-grid">
                    <?php foreach ($materias as $materia): ?>
                    <div class="materia-card-full">
                        <div class="materia-header-full">
                            <span class="materia-icon-big">
                                <?php echo $materia['tipo'] === 'tecnica' ? '📘' : '📗'; ?>
                            </span>
                            <div>
                                <h4><?php echo $materia['nombre']; ?></h4>
                                <p class="materia-instructor"><?php echo $materia['nombre_instructor']; ?></p>
                            </div>
                        </div>
                        <div class="materia-footer-full">
                            <span class="badge badge-<?php echo $materia['tipo']; ?>">
                                <?php echo ucfirst($materia['tipo']); ?>
                            </span>
                            <a href="materia_detalle.php?id=<?php echo $materia['id']; ?>" class="btn-link">
                                Ver detalles →
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Tab Aprendices -->
    <div class="tab-content" id="tab-aprendices">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">🎓 Aprendices (<?php echo count($aprendices); ?>)</h3>
            </div>
            <div class="card-body">
                <?php if (empty($aprendices)): ?>
                <p class="text-center">No hay aprendices en esta ficha aún</p>
                <?php else: ?>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Documento</th>
                                <th>Email</th>
                                <th>Fecha Registro</th>
                                <?php if ($esAdmin): ?>
                                <th>Acciones</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($aprendices as $aprendiz): ?>
                            <tr>
                                <td><strong><?php echo $aprendiz['nombre']; ?></strong></td>
                                <td><?php echo $aprendiz['documento']; ?></td>
                                <td><?php echo $aprendiz['email'] ?? 'N/A'; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($aprendiz['fecha_registro'])); ?></td>
                                <?php if ($esAdmin): ?>
                                <td>
                                    <button onclick="eliminarAprendiz('<?php echo $aprendiz['documento']; ?>')" 
                                            class="btn btn-sm btn-danger">
                                        Eliminar
                                    </button>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Tab Instructores -->
    <div class="tab-content" id="tab-instructores">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">👨‍🏫 Instructores (<?php echo count($instructores); ?>)</h3>
            </div>
            <div class="card-body">
                <?php if (empty($instructores)): ?>
                <p class="text-center">No hay instructores asignados aún</p>
                <?php else: ?>
                <div class="instructores-grid">
                    <?php foreach ($instructores as $instructor): ?>
                    <div class="instructor-card-mini">
                        <div class="instructor-avatar-mini">
                            <?php echo strtoupper(substr($instructor['nombre'], 0, 1)); ?>
                        </div>
                        <div class="instructor-info-mini">
                            <h4><?php echo $instructor['nombre']; ?></h4>
                            <p>Doc: <?php echo $instructor['documento']; ?></p>
                            <?php if ($ficha['administrador'] === $instructor['documento']): ?>
                            <span class="badge badge-admin">👑 Administrador</span>
                            <?php endif; ?>
                            
                            <!-- Materias que dicta -->
                            <div class="materias-instructor-mini">
                                <?php 
                                $materiasInstructor = array_filter($materias, function($m) use ($instructor) {
                                    return $m['instructor'] === $instructor['documento'];
                                });
                                foreach ($materiasInstructor as $mat):
                                ?>
                                <span class="materia-tag-mini"><?php echo $mat['nombre']; ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Tab Códigos (solo admin) -->
    <?php if ($esAdmin): ?>
    <div class="tab-content" id="tab-codigos">
        <div class="cards-grid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">🔑 Código para Aprendices</h3>
                </div>
                <div class="card-body text-center">
                    <div class="codigo-display">
                        <?php echo $ficha['codigo_invitacion_aprendiz']; ?>
                    </div>
                    <p>Comparte este código con los aprendices para que se unan a la ficha</p>
                    <button onclick="copiarCodigo('<?php echo $ficha['codigo_invitacion_aprendiz']; ?>')" 
                            class="btn btn-secondary">
                        📋 Copiar Código
                    </button>
                    <button onclick="regenerarCodigo('aprendiz')" class="btn btn-secondary">
                        🔄 Regenerar
                    </button>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">🔑 Código para Instructores</h3>
                </div>
                <div class="card-body text-center">
                    <div class="codigo-display">
                        <?php echo $ficha['codigo_invitacion_instructor']; ?>
                    </div>
                    <p>Comparte este código con los instructores para que se unan a la ficha</p>
                    <button onclick="copiarCodigo('<?php echo $ficha['codigo_invitacion_instructor']; ?>')" 
                            class="btn btn-secondary">
                        📋 Copiar Código
                    </button>
                    <button onclick="regenerarCodigo('instructor')" class="btn btn-secondary">
                        🔄 Regenerar
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
.ficha-header-card {
    background: var(--color-blanco);
    border-radius: var(--radio-borde);
    box-shadow: var(--sombra-suave);
    padding: 30px;
    margin-bottom: 30px;
}

.ficha-header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.ficha-header-info h2 {
    margin: 0 0 10px 0;
    color: var(--color-sena-verde);
}

.ficha-subtitle {
    margin: 0 0 15px 0;
    color: var(--color-gris-medio);
}

.ficha-badges {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.badge-nivel {
    background: #007bff;
    color: white;
}

.badge-jornada {
    background: #17a2b8;
    color: white;
}

.tabs-container {
    background: var(--color-blanco);
    border-radius: var(--radio-borde);
    box-shadow: var(--sombra-suave);
    overflow: hidden;
}

.tabs-header {
    display: flex;
    border-bottom: 2px solid #e9ecef;
    background: var(--color-gris-claro);
}

.tab-btn {
    flex: 1;
    padding: 15px 20px;
    border: none;
    background: transparent;
    color: var(--color-gris-medio);
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    border-bottom: 3px solid transparent;
    transition: var(--transicion);
}

.tab-btn:hover {
    color: var(--color-sena-verde);
    background: rgba(57, 169, 0, 0.05);
}

.tab-btn.active {
    color: var(--color-sena-verde);
    border-bottom-color: var(--color-sena-verde);
    background: var(--color-blanco);
}

.tab-content {
    display: none;
    padding: 20px;
}

.tab-content.active {
    display: block;
}

.materias-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

.materia-card-full {
    background: var(--color-gris-claro);
    border-radius: var(--radio-borde);
    padding: 20px;
    transition: var(--transicion);
}

.materia-card-full:hover {
    box-shadow: var(--sombra-suave);
    transform: translateY(-2px);
}

.materia-header-full {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 15px;
}

.materia-icon-big {
    font-size: 40px;
}

.materia-header-full h4 {
    margin: 0 0 5px 0;
    color: var(--color-gris-oscuro);
}

.materia-instructor {
    margin: 0;
    color: var(--color-gris-medio);
    font-size: 14px;
}

.materia-footer-full {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.btn-link {
    color: var(--color-sena-verde);
    text-decoration: none;
    font-weight: 500;
}

.btn-link:hover {
    text-decoration: underline;
}

.instructores-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
}

.instructor-card-mini {
    display: flex;
    gap: 15px;
    padding: 15px;
    background: var(--color-gris-claro);
    border-radius: var(--radio-borde);
}

.instructor-avatar-mini {
    width: 50px;
    height: 50px;
    background: var(--color-sena-verde);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: bold;
    flex-shrink: 0;
}

.instructor-info-mini h4 {
    margin: 0 0 5px 0;
    font-size: 16px;
}

.instructor-info-mini p {
    margin: 0 0 8px 0;
    font-size: 12px;
    color: var(--color-gris-medio);
}

.materias-instructor-mini {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-top: 8px;
}

.materia-tag-mini {
    padding: 3px 8px;
    background: var(--color-blanco);
    border-radius: 10px;
    font-size: 11px;
    color: var(--color-gris-oscuro);
}

.codigo-display {
    font-size: 36px;
    font-weight: bold;
    color: var(--color-sena-verde);
    background: var(--color-gris-claro);
    padding: 20px;
    border-radius: var(--radio-borde);
    margin: 20px 0;
    letter-spacing: 4px;
    font-family: 'Courier New', monospace;
}

.btn-danger {
    background-color: var(--color-error);
    color: white;
}

.btn-danger:hover {
    background-color: #c82333;
}

@media (max-width: 768px) {
    .tabs-header {
        flex-wrap: wrap;
    }
    
    .tab-btn {
        flex: 1 1 50%;
    }
    
    .materias-grid,
    .instructores-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
function cambiarTab(tabName) {
    // Ocultar todos los tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
    });
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Mostrar el tab seleccionado
    document.getElementById('tab-' + tabName).classList.add('active');
    event.target.classList.add('active');
}

function copiarCodigo(codigo) {
    navigator.clipboard.writeText(codigo).then(() => {
        mostrarNotificacion('Código copiado al portapapeles', 'success');
    });
}

function regenerarCodigo(tipo) {
    if (confirm('¿Estás seguro de regenerar el código? El código anterior dejará de funcionar.')) {
        window.location.href = 'regenerar_codigo.php?ficha=<?php echo $ficha['codigo']; ?>&tipo=' + tipo;
    }
}

function eliminarAprendiz(documento) {
    if (confirm('¿Estás seguro de eliminar este aprendiz de la ficha?')) {
        window.location.href = 'eliminar_aprendiz.php?documento=' + documento + '&ficha=<?php echo $ficha['codigo']; ?>';
    }
}
</script>

<?php include_once 'includes/footer.php'; ?>
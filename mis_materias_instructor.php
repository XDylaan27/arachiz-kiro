<?php
/**
 * Mis Materias - Instructor
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_fichas.php';
include_once 'includes/funciones_asistencia.php';
include_once 'includes/funciones_excusas.php';

requiereInstructor();

$usuario = obtenerUsuarioActual();
$fichas = obtenerFichasActuales();

// Obtener todas las materias del instructor
$todasMaterias = [];
foreach ($fichas as $ficha) {
    $materiasFicha = obtenerMateriasDeFicha($ficha['codigo']);
    foreach ($materiasFicha as $materia) {
        if ($materia['instructor'] === $usuario['documento']) {
            $materia['ficha_info'] = $ficha;
            $todasMaterias[] = $materia;
        }
    }
}

$titulo = 'Mis Materias';
$mostrarTitulo = true;
include_once 'includes/header.php';
?>

<div class="page-intro">
    <p>Gestiona tus materias, inicia sesiones de asistencia y revisa excusas</p>
</div>

<?php if (empty($todasMaterias)): ?>
<div class="card">
    <div class="card-body text-center">
        <p>No tienes materias asignadas aún.</p>
        <a href="gestionar_ficha.php" class="btn btn-primary">
            Unirse a una Ficha
        </a>
    </div>
</div>
<?php else: ?>

<div class="materias-grid-instructor">
    <?php foreach ($todasMaterias as $materia): ?>
    <?php
    // Obtener datos de la materia
    $sesionActiva = obtenerSesionActiva($materia['id']);
    $asistencias = obtenerAsistenciasDeMateria($materia['id']);
    $excusas = obtenerExcusasMateria($materia['id']);
    $excusasPendientes = array_filter($excusas, fn($e) => $e['estado'] === 'pendiente');
    ?>
    
    <div class="materia-card-instructor">
        <div class="materia-card-header-inst">
            <div class="materia-icon-inst">
                <?php echo $materia['tipo'] === 'tecnica' ? '📘' : '📗'; ?>
            </div>
            <div class="materia-info-inst">
                <h3><?php echo $materia['nombre']; ?></h3>
                <p class="materia-ficha">Ficha: <?php echo $materia['ficha_info']['numero_ficha']; ?></p>
                <span class="badge badge-<?php echo $materia['tipo']; ?>">
                    <?php echo ucfirst($materia['tipo']); ?>
                </span>
                <?php if ($sesionActiva): ?>
                <span class="badge badge-success">🟢 Sesión Activa</span>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="materia-card-body-inst">
            <div class="materia-stats-inst">
                <div class="stat-mini-inst">
                    <span class="stat-icon-mini">📊</span>
                    <div>
                        <div class="stat-number-mini"><?php echo count($asistencias); ?></div>
                        <div class="stat-label-mini">Asistencias</div>
                    </div>
                </div>
                
                <div class="stat-mini-inst">
                    <span class="stat-icon-mini">📝</span>
                    <div>
                        <div class="stat-number-mini"><?php echo count($excusasPendientes); ?></div>
                        <div class="stat-label-mini">Excusas Pendientes</div>
                    </div>
                </div>
            </div>
            
            <?php if ($sesionActiva): ?>
            <div class="alert-info-mini">
                ⏰ Sesión activa - <?php echo count($sesionActiva['registros']); ?> registrados
            </div>
            <?php endif; ?>
        </div>
        
        <div class="materia-card-footer-inst">
            <a href="iniciar_sesion_asistencia.php?materia=<?php echo $materia['id']; ?>" 
               class="btn btn-primary btn-sm-full">
                <span class="btn-icon">▶️</span>
                <?php echo $sesionActiva ? 'Ver Sesión' : 'Iniciar Sesión'; ?>
            </a>
            <a href="ver_excusas_materia.php?materia=<?php echo $materia['id']; ?>" 
               class="btn btn-secondary btn-sm-full">
                <span class="btn-icon">📝</span>
                Excusas <?php echo count($excusasPendientes) > 0 ? '(' . count($excusasPendientes) . ')' : ''; ?>
            </a>
            <a href="materia_detalle.php?id=<?php echo $materia['id']; ?>" 
               class="btn btn-secondary btn-sm-full">
                <span class="btn-icon">👁️</span>
                Ver Detalles
            </a>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php endif; ?>

<style>
.page-intro {
    text-align: center;
    margin-bottom: 30px;
    color: var(--color-gris-medio);
}

.materias-grid-instructor {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 25px;
}

.materia-card-instructor {
    background: var(--color-blanco);
    border-radius: var(--radio-borde);
    box-shadow: var(--sombra-suave);
    overflow: hidden;
    transition: var(--transicion);
}

.materia-card-instructor:hover {
    box-shadow: var(--sombra-media);
    transform: translateY(-3px);
}

.materia-card-header-inst {
    background: linear-gradient(135deg, var(--color-sena-verde) 0%, var(--color-sena-verde-oscuro) 100%);
    color: white;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.materia-icon-inst {
    font-size: 40px;
}

.materia-info-inst h3 {
    margin: 0 0 5px 0;
    font-size: 18px;
}

.materia-ficha {
    margin: 0 0 8px 0;
    opacity: 0.9;
    font-size: 13px;
}

.materia-card-body-inst {
    padding: 20px;
}

.materia-stats-inst {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
}

.stat-mini-inst {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
    padding: 12px;
    background: var(--color-gris-claro);
    border-radius: var(--radio-borde);
}

.stat-icon-mini {
    font-size: 24px;
}

.stat-number-mini {
    font-size: 18px;
    font-weight: bold;
    color: var(--color-sena-verde);
}

.stat-label-mini {
    font-size: 11px;
    color: var(--color-gris-medio);
}

.alert-info-mini {
    padding: 10px;
    background: #d1ecf1;
    color: #0c5460;
    border-radius: 5px;
    font-size: 13px;
    text-align: center;
}

.materia-card-footer-inst {
    padding: 15px;
    background: var(--color-gris-claro);
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.btn-sm-full {
    width: 100%;
    justify-content: center;
    padding: 10px;
    font-size: 14px;
}

@media (max-width: 768px) {
    .materias-grid-instructor {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include_once 'includes/footer.php'; ?>
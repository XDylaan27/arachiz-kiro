<?php
/**
 * Mis Materias - Aprendiz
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

$materias = obtenerMateriasDeFicha($ficha['codigo']);

$titulo = 'Mis Materias';
$mostrarTitulo = true;
include_once 'includes/header.php';
?>

<div class="page-intro">
    <p>Selecciona una materia para registrar tu asistencia o ver detalles</p>
</div>

<?php if (empty($materias)): ?>
<div class="card">
    <div class="card-body text-center">
        <p>No hay materias agregadas a tu ficha aún.</p>
    </div>
</div>
<?php else: ?>

<div class="materias-grid-full">
    <?php foreach ($materias as $materia): ?>
    <?php
    // Verificar si hay sesión activa
    $sesionActiva = obtenerSesionActiva($materia['id']);
    
    // Obtener asistencias del aprendiz en esta materia
    $asistenciasMateria = obtenerAsistenciasAprendizMateria($usuario['documento'], $materia['id']);
    $totalAsistencias = count($asistenciasMateria);
    
    // Verificar si ya registró hoy
    $registradoHoy = false;
    if ($sesionActiva) {
        foreach ($sesionActiva['registros'] as $registro) {
            if ($registro['documento'] === $usuario['documento']) {
                $registradoHoy = true;
                break;
            }
        }
    }
    ?>
    
    <div class="materia-card-completa">
        <div class="materia-card-header">
            <div class="materia-icon-grande">
                <?php echo $materia['tipo'] === 'tecnica' ? '📘' : '📗'; ?>
            </div>
            <div class="materia-info-completa">
                <h3><?php echo $materia['nombre']; ?></h3>
                <p class="materia-instructor-nombre"><?php echo $materia['nombre_instructor']; ?></p>
                <span class="badge badge-<?php echo $materia['tipo']; ?>">
                    <?php echo ucfirst($materia['tipo']); ?>
                </span>
            </div>
        </div>
        
        <div class="materia-card-body">
            <div class="materia-stats">
                <div class="stat-mini">
                    <span class="stat-mini-icon">✅</span>
                    <div>
                        <div class="stat-mini-number"><?php echo $totalAsistencias; ?></div>
                        <div class="stat-mini-label">Asistencias</div>
                    </div>
                </div>
                
                <div class="stat-mini">
                    <span class="stat-mini-icon">
                        <?php echo $sesionActiva ? '🟢' : '🔴'; ?>
                    </span>
                    <div>
                        <div class="stat-mini-label">
                            <?php echo $sesionActiva ? 'Sesión Activa' : 'Sin Sesión'; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php if ($registradoHoy): ?>
            <div class="alert alert-success-mini">
                ✅ Ya registraste tu asistencia hoy
            </div>
            <?php elseif ($sesionActiva): ?>
            <div class="alert alert-info-mini">
                ⏰ Sesión activa - Puedes registrar tu asistencia
            </div>
            <?php endif; ?>
        </div>
        
        <div class="materia-card-footer">
            <?php if ($sesionActiva && !$registradoHoy): ?>
            <a href="registrar_asistencia_aprendiz.php?materia=<?php echo $materia['id']; ?>" 
               class="btn btn-primary btn-full">
                <span class="btn-icon">✅</span>
                Registrar Asistencia
            </a>
            <?php else: ?>
            <a href="materia_detalle.php?id=<?php echo $materia['id']; ?>" 
               class="btn btn-secondary btn-full">
                <span class="btn-icon">👁️</span>
                Ver Detalles
            </a>
            <?php endif; ?>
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

.materias-grid-full {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 25px;
}

.materia-card-completa {
    background: var(--color-blanco);
    border-radius: var(--radio-borde);
    box-shadow: var(--sombra-suave);
    overflow: hidden;
    transition: var(--transicion);
}

.materia-card-completa:hover {
    box-shadow: var(--sombra-media);
    transform: translateY(-3px);
}

.materia-card-header {
    background: linear-gradient(135deg, var(--color-sena-verde) 0%, var(--color-sena-verde-oscuro) 100%);
    color: white;
    padding: 25px;
    display: flex;
    align-items: center;
    gap: 20px;
}

.materia-icon-grande {
    font-size: 50px;
}

.materia-info-completa h3 {
    margin: 0 0 8px 0;
    font-size: 20px;
}

.materia-instructor-nombre {
    margin: 0 0 10px 0;
    opacity: 0.9;
    font-size: 14px;
}

.materia-card-body {
    padding: 20px;
}

.materia-stats {
    display: flex;
    gap: 20px;
    margin-bottom: 15px;
}

.stat-mini {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
    padding: 12px;
    background: var(--color-gris-claro);
    border-radius: var(--radio-borde);
}

.stat-mini-icon {
    font-size: 24px;
}

.stat-mini-number {
    font-size: 20px;
    font-weight: bold;
    color: var(--color-sena-verde);
}

.stat-mini-label {
    font-size: 12px;
    color: var(--color-gris-medio);
}

.alert-success-mini,
.alert-info-mini {
    padding: 10px;
    border-radius: 5px;
    font-size: 14px;
    text-align: center;
}

.alert-success-mini {
    background: #d4edda;
    color: #155724;
}

.alert-info-mini {
    background: #d1ecf1;
    color: #0c5460;
}

.materia-card-footer {
    padding: 15px 20px;
    background: var(--color-gris-claro);
}

.btn-full {
    width: 100%;
    justify-content: center;
}

@media (max-width: 768px) {
    .materias-grid-full {
        grid-template-columns: 1fr;
    }
    
    .materia-stats {
        flex-direction: column;
    }
}
</style>

<?php include_once 'includes/footer.php'; ?>
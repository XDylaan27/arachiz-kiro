<?php
/**
 * Gestión de Fichas
 */
include_once 'includes/sesiones.php';
include_once 'includes/datos.php';

// Verificar que sea instructor
requiereInstructor();

$usuario = obtenerUsuarioActual();

// Obtener fichas del instructor
$fichasInstructor = [];
foreach ($usuario['fichas'] as $codigoFicha) {
    if (isset($fichas[$codigoFicha])) {
        $fichasInstructor[] = $fichas[$codigoFicha];
    }
}

$titulo = 'Mis Fichas';
$mostrarTitulo = true;
$subtitulo = 'Gestión de fichas asignadas';

include_once 'includes/header.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-icon">👥</span>
        <div class="stat-number"><?php echo count($fichasInstructor); ?></div>
        <div class="stat-label">Fichas Asignadas</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">🎓</span>
        <div class="stat-number">
            <?php 
            $totalAprendices = 0;
            foreach ($usuario['fichas'] as $codigoFicha) {
                foreach ($aprendices as $aprendiz) {
                    if ($aprendiz['ficha'] === $codigoFicha) {
                        $totalAprendices++;
                    }
                }
            }
            echo $totalAprendices;
            ?>
        </div>
        <div class="stat-label">Total Aprendices</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">📚</span>
        <div class="stat-number"><?php echo count($usuario['materias']); ?></div>
        <div class="stat-label">Materias que Dicto</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">🕐</span>
        <div class="stat-number" id="reloj-tiempo">--:--:--</div>
        <div class="stat-label">Hora Actual</div>
    </div>
</div>

<!-- Lista de Fichas -->
<div class="fichas-grid">
    <?php foreach ($fichasInstructor as $ficha): ?>
    <div class="ficha-card">
        <div class="ficha-header">
            <h3 class="ficha-codigo"><?php echo $ficha['codigo']; ?></h3>
            <span class="ficha-jornada"><?php echo $ficha['jornada']; ?></span>
        </div>
        
        <div class="ficha-body">
            <div class="programa-info">
                <h4><?php echo $programas[$ficha['programa']]['nombre']; ?></h4>
                <p class="programa-duracion">
                    <span class="info-icon">⏱️</span>
                    Duración: <?php echo $programas[$ficha['programa']]['duracion']; ?>
                </p>
            </div>
            
            <div class="aprendices-info">
                <h5>Aprendices en esta ficha:</h5>
                <div class="aprendices-lista">
                    <?php 
                    $aprendicesFicha = array_filter($aprendices, function($aprendiz) use ($ficha) {
                        return $aprendiz['ficha'] === $ficha['codigo'];
                    });
                    ?>
                    
                    <?php if (empty($aprendicesFicha)): ?>
                    <p class="sin-aprendices">No hay aprendices asignados</p>
                    <?php else: ?>
                    <?php foreach ($aprendicesFicha as $aprendiz): ?>
                    <div class="aprendiz-item">
                        <span class="aprendiz-icon">🎓</span>
                        <div class="aprendiz-info">
                            <strong><?php echo $aprendiz['nombre']; ?></strong>
                            <small><?php echo $aprendiz['documento']; ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="materias-programa">
                <h5>Materias del programa:</h5>
                <div class="materias-lista">
                    <?php foreach ($programas[$ficha['programa']]['materias'] as $materia): ?>
                    <span class="materia-tag <?php echo in_array($materia, $usuario['materias']) ? 'materia-mia' : ''; ?>">
                        <?php echo $materia; ?>
                        <?php if (in_array($materia, $usuario['materias'])): ?>
                        <span class="materia-check">✓</span>
                        <?php endif; ?>
                    </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <div class="ficha-footer">
            <a href="aprendices.php?ficha=<?php echo $ficha['codigo']; ?>" class="btn btn-primary">
                <span class="btn-icon">👥</span>
                Ver Aprendices
            </a>
            <a href="asistencia.php?ficha=<?php echo $ficha['codigo']; ?>" class="btn btn-secondary">
                <span class="btn-icon">📊</span>
                Ver Asistencias
            </a>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Información Adicional -->
<div class="cards-grid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Resumen de Programas</h3>
        </div>
        <div class="card-body">
            <?php 
            $programasUnicos = [];
            foreach ($fichasInstructor as $ficha) {
                $programasUnicos[$ficha['programa']] = $programas[$ficha['programa']];
            }
            ?>
            
            <?php foreach ($programasUnicos as $codigo => $programa): ?>
            <div class="programa-resumen">
                <h4><?php echo $programa['nombre']; ?></h4>
                <p><strong>Duración:</strong> <?php echo $programa['duracion']; ?></p>
                <div class="materias-resumen">
                    <?php foreach ($programa['materias'] as $materia): ?>
                    <span class="materia-mini <?php echo in_array($materia, $usuario['materias']) ? 'materia-mia' : ''; ?>">
                        <?php echo $materia; ?>
                    </span>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Acciones Rápidas</h3>
        </div>
        <div class="card-body">
            <a href="asistencia.php" class="btn btn-primary" style="width: 100%; margin-bottom: 10px;">
                <span class="btn-icon">📊</span>
                Ver Todas las Asistencias
            </a>
            <a href="excusas.php" class="btn btn-secondary" style="width: 100%; margin-bottom: 10px;">
                <span class="btn-icon">📝</span>
                Revisar Excusas
            </a>
            <a href="horario.php" class="btn btn-secondary" style="width: 100%;">
                <span class="btn-icon">📅</span>
                Ver Horarios
            </a>
        </div>
    </div>
</div>

<style>
.fichas-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 25px;
    margin-bottom: 30px;
}

.ficha-card {
    background: var(--color-blanco);
    border-radius: var(--radio-borde);
    box-shadow: var(--sombra-suave);
    overflow: hidden;
    transition: var(--transicion);
}

.ficha-card:hover {
    box-shadow: var(--sombra-media);
    transform: translateY(-3px);
}

.ficha-header {
    background: var(--color-sena-verde);
    color: var(--color-blanco);
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.ficha-codigo {
    font-size: 24px;
    font-weight: bold;
    margin: 0;
}

.ficha-jornada {
    background: rgba(255, 255, 255, 0.2);
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 14px;
    font-weight: 500;
}

.ficha-body {
    padding: 20px;
}

.programa-info {
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #e9ecef;
}

.programa-info h4 {
    color: var(--color-sena-verde);
    margin: 0 0 8px 0;
    font-size: 18px;
}

.programa-duracion {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--color-gris-medio);
    margin: 0;
}

.info-icon {
    font-size: 16px;
}

.aprendices-info {
    margin-bottom: 20px;
}

.aprendices-info h5 {
    margin: 0 0 10px 0;
    color: var(--color-gris-oscuro);
    font-size: 16px;
}

.aprendices-lista {
    max-height: 150px;
    overflow-y: auto;
}

.aprendiz-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 0;
    border-bottom: 1px solid #f8f9fa;
}

.aprendiz-item:last-child {
    border-bottom: none;
}

.aprendiz-icon {
    font-size: 18px;
}

.aprendiz-info strong {
    display: block;
    color: var(--color-gris-oscuro);
}

.aprendiz-info small {
    color: var(--color-gris-medio);
    font-size: 12px;
}

.sin-aprendices {
    color: var(--color-gris-medio);
    font-style: italic;
    text-align: center;
    padding: 15px;
}

.materias-programa h5 {
    margin: 0 0 10px 0;
    color: var(--color-gris-oscuro);
    font-size: 16px;
}

.materias-lista {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.materia-tag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 12px;
    background: var(--color-gris-claro);
    color: var(--color-gris-oscuro);
    border-radius: 15px;
    font-size: 12px;
    font-weight: 500;
}

.materia-tag.materia-mia {
    background: var(--color-sena-verde);
    color: var(--color-blanco);
}

.materia-check {
    font-size: 10px;
}

.ficha-footer {
    padding: 15px 20px;
    background: var(--color-gris-claro);
    display: flex;
    gap: 10px;
}

.ficha-footer .btn {
    flex: 1;
    text-align: center;
}

.programa-resumen {
    padding: 15px 0;
    border-bottom: 1px solid #e9ecef;
}

.programa-resumen:last-child {
    border-bottom: none;
}

.programa-resumen h4 {
    color: var(--color-sena-verde);
    margin: 0 0 8px 0;
    font-size: 16px;
}

.materias-resumen {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-top: 10px;
}

.materia-mini {
    padding: 3px 8px;
    background: var(--color-gris-claro);
    color: var(--color-gris-oscuro);
    border-radius: 10px;
    font-size: 11px;
    font-weight: 500;
}

.materia-mini.materia-mia {
    background: var(--color-sena-verde);
    color: var(--color-blanco);
}

@media (max-width: 768px) {
    .fichas-grid {
        grid-template-columns: 1fr;
    }
    
    .ficha-footer {
        flex-direction: column;
    }
}
</style>

<?php include_once 'includes/footer.php'; ?>
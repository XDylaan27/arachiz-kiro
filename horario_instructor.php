<?php
/**
 * Horario del Instructor
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_horarios.php';

requiereInstructor();

$usuario = obtenerUsuarioActual();
$horario = obtenerHorarioInstructor($usuario['documento']);
$dias = obtenerDiasSemana();

$titulo = 'Mi Horario Personal';
$mostrarTitulo = true;
include_once 'includes/header.php';
?>

<div class="page-intro">
    <p>Este es tu horario personal con todas las materias que dictas</p>
</div>

<?php if (empty($horario)): ?>
<div class="card">
    <div class="card-body text-center">
        <p>No tienes clases programadas aún.</p>
        <p>Los horarios son configurados por los administradores de cada ficha.</p>
    </div>
</div>
<?php else: ?>

<div class="horario-grid">
    <?php foreach ($dias as $diaKey => $diaNombre): ?>
    <div class="dia-horario">
        <div class="dia-titulo"><?php echo $diaNombre; ?></div>
        <div class="dia-clases">
            <?php if (isset($horario[$diaKey]) && !empty($horario[$diaKey])): ?>
                <?php 
                // Ordenar por hora
                usort($horario[$diaKey], function($a, $b) {
                    return strcmp($a['hora'], $b['hora']);
                });
                ?>
                <?php foreach ($horario[$diaKey] as $clase): ?>
                <div class="clase-item-instructor">
                    <div class="clase-hora"><?php echo $clase['hora']; ?></div>
                    <div class="clase-info-instructor">
                        <div class="clase-materia"><?php echo $clase['materia']; ?></div>
                        <div class="clase-ficha">Ficha: <?php echo $clase['ficha']; ?></div>
                    </div>
                    <a href="materia_detalle.php?id=<?php echo $clase['materia_id']; ?>" 
                       class="btn-ver-clase">
                        →
                    </a>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="sin-clases">Sin clases</div>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Resumen Semanal -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">📊 Resumen Semanal</h3>
    </div>
    <div class="card-body">
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-icon">📅</span>
                <div class="stat-number">
                    <?php 
                    $totalClases = 0;
                    foreach ($horario as $dia => $clases) {
                        $totalClases += count($clases);
                    }
                    echo $totalClases;
                    ?>
                </div>
                <div class="stat-label">Clases por Semana</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-icon">📖</span>
                <div class="stat-number">
                    <?php 
                    $materiasUnicas = [];
                    foreach ($horario as $dia => $clases) {
                        foreach ($clases as $clase) {
                            $materiasUnicas[$clase['materia_id']] = true;
                        }
                    }
                    echo count($materiasUnicas);
                    ?>
                </div>
                <div class="stat-label">Materias Diferentes</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-icon">👥</span>
                <div class="stat-number">
                    <?php 
                    $fichasUnicas = [];
                    foreach ($horario as $dia => $clases) {
                        foreach ($clases as $clase) {
                            $fichasUnicas[$clase['ficha']] = true;
                        }
                    }
                    echo count($fichasUnicas);
                    ?>
                </div>
                <div class="stat-label">Fichas</div>
            </div>
            
            <div class="stat-card">
                <span class="stat-icon">🕐</span>
                <div class="stat-number" id="reloj-tiempo">--:--:--</div>
                <div class="stat-label">Hora Actual</div>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>

<style>
.page-intro {
    text-align: center;
    margin-bottom: 30px;
    color: var(--color-gris-medio);
}

.horario-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.dia-horario {
    background: var(--color-blanco);
    border-radius: var(--radio-borde);
    box-shadow: var(--sombra-suave);
    overflow: hidden;
}

.dia-titulo {
    background: var(--color-sena-verde);
    color: white;
    padding: 15px;
    text-align: center;
    font-weight: 600;
    font-size: 16px;
}

.dia-clases {
    padding: 15px;
}

.clase-item-instructor {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
    padding: 12px;
    background: var(--color-gris-claro);
    border-radius: var(--radio-borde);
    border-left: 4px solid var(--color-sena-verde);
}

.clase-item-instructor:last-child {
    margin-bottom: 0;
}

.clase-hora {
    font-weight: bold;
    color: var(--color-sena-verde);
    font-size: 13px;
    min-width: 80px;
}

.clase-info-instructor {
    flex: 1;
}

.clase-materia {
    font-weight: 600;
    color: var(--color-gris-oscuro);
    margin-bottom: 3px;
    font-size: 14px;
}

.clase-ficha {
    font-size: 11px;
    color: var(--color-gris-medio);
}

.btn-ver-clase {
    padding: 8px 12px;
    background: var(--color-sena-verde);
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    transition: var(--transicion);
}

.btn-ver-clase:hover {
    background: var(--color-sena-verde-oscuro);
}

.sin-clases {
    text-align: center;
    color: var(--color-gris-medio);
    font-style: italic;
    padding: 20px;
}

@media (max-width: 768px) {
    .horario-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include_once 'includes/footer.php'; ?>
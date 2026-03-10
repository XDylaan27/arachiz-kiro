<?php
/**
 * Horario del Aprendiz
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_fichas.php';
include_once 'includes/funciones_horarios.php';

requiereAprendiz();

$usuario = obtenerUsuarioActual();
$ficha = obtenerFichaActual();

if (!$ficha) {
    header('Location: dashboard_aprendiz_v2.php');
    exit();
}

$horario = obtenerHorarioFicha($ficha['codigo']);
$materias = obtenerMateriasDeFicha($ficha['codigo']);
$dias = obtenerDiasSemana();

// Crear mapa de materias
$materiasMap = [];
foreach ($materias as $materia) {
    $materiasMap[$materia['id']] = $materia;
}

$titulo = 'Mi Horario';
$mostrarTitulo = true;
include_once 'includes/header.php';
?>

<!-- Información de la Ficha -->
<div class="ficha-info-box">
    <h3>📚 Ficha <?php echo $ficha['numero_ficha']; ?></h3>
    <p><strong>Jornada:</strong> <?php echo ucfirst($ficha['jornada']); ?></p>
    <p><strong>Fecha:</strong> <?php echo date('d/m/Y'); ?> | <strong>Hora:</strong> <span id="reloj-tiempo">--:--:--</span></p>
</div>

<?php if (empty($horario)): ?>
<div class="card">
    <div class="card-body text-center">
        <p>El horario aún no ha sido configurado por el administrador de la ficha.</p>
    </div>
</div>
<?php else: ?>

<div class="horario-grid">
    <?php foreach ($dias as $diaKey => $diaNombre): ?>
    <div class="dia-horario">
        <div class="dia-titulo"><?php echo $diaNombre; ?></div>
        <div class="dia-clases">
            <?php if (isset($horario[$diaKey]) && !empty($horario[$diaKey])): ?>
                <?php foreach ($horario[$diaKey] as $clase): ?>
                <?php $materia = $materiasMap[$clase['materia_id']] ?? null; ?>
                <?php if ($materia): ?>
                <div class="clase-item">
                    <div class="clase-hora"><?php echo $clase['hora']; ?></div>
                    <div class="clase-info">
                        <div class="clase-materia"><?php echo $materia['nombre']; ?></div>
                        <div class="clase-instructor"><?php echo $materia['nombre_instructor']; ?></div>
                        <span class="clase-tipo <?php echo $materia['tipo']; ?>">
                            <?php echo $materia['tipo'] === 'tecnica' ? '📘' : '📗'; ?>
                        </span>
                    </div>
                </div>
                <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="sin-clases">Sin clases</div>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php endif; ?>

<style>
.ficha-info-box {
    background: var(--color-gris-claro);
    padding: 20px;
    border-radius: var(--radio-borde);
    margin-bottom: 20px;
}

.ficha-info-box h3 {
    margin: 0 0 10px 0;
    color: var(--color-sena-verde);
}

.horario-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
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

.clase-item {
    margin-bottom: 15px;
    padding: 15px;
    background: var(--color-gris-claro);
    border-radius: var(--radio-borde);
    border-left: 4px solid var(--color-sena-verde);
}

.clase-item:last-child {
    margin-bottom: 0;
}

.clase-hora {
    font-weight: bold;
    color: var(--color-sena-verde);
    margin-bottom: 8px;
    font-size: 14px;
}

.clase-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.clase-materia {
    font-weight: 600;
    color: var(--color-gris-oscuro);
    margin-bottom: 3px;
}

.clase-instructor {
    font-size: 12px;
    color: var(--color-gris-medio);
}

.clase-tipo {
    font-size: 20px;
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
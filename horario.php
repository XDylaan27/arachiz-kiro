<?php
/**
 * Sistema de Horarios
 */
include_once 'includes/sesiones.php';
include_once 'includes/datos.php';

// Verificar que esté logueado
requiereLogin();

$usuario = obtenerUsuarioActual();

if (esAprendiz()) {
    $titulo = 'Mi Horario';
    $ficha = $fichas[$usuario['ficha']];
    $programa = $programas[$ficha['programa']];
    $horarioFicha = $horarios[$usuario['ficha']] ?? [];
} else {
    $titulo = 'Horarios de Mis Fichas';
    $fichasInstructor = [];
    foreach ($usuario['fichas'] as $codigoFicha) {
        $fichasInstructor[] = $fichas[$codigoFicha];
    }
}

$mostrarTitulo = true;
include_once 'includes/header.php';

$diasSemana = [
    'lunes' => 'Lunes',
    'martes' => 'Martes', 
    'miercoles' => 'Miércoles',
    'jueves' => 'Jueves',
    'viernes' => 'Viernes'
];
?>

<?php if (esAprendiz()): ?>
<!-- Horario del Aprendiz -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            Horario - Ficha <?php echo $ficha['codigo']; ?>
        </h3>
    </div>
    <div class="card-body">
        <div class="programa-info">
            <h4><?php echo $programa['nombre']; ?></h4>
            <p><strong>Jornada:</strong> <?php echo $ficha['jornada']; ?></p>
            <p><strong>Instructor:</strong> <?php echo $instructores[$ficha['instructor']]['nombre']; ?></p>
        </div>
        
        <?php if (empty($horarioFicha)): ?>
        <p class="text-center">No hay horario configurado para esta ficha.</p>
        <?php else: ?>
        <div class="horario-grid">
            <?php foreach ($diasSemana as $dia => $nombreDia): ?>
            <div class="dia-horario">
                <h4 class="dia-titulo"><?php echo $nombreDia; ?></h4>
                <?php if (isset($horarioFicha[$dia])): ?>
                    <?php foreach ($horarioFicha[$dia] as $clase): ?>
                    <div class="clase-horario" 
                         data-hora-inicio="<?php echo explode('-', $clase['hora'])[0]; ?>"
                         data-hora-fin="<?php echo explode('-', $clase['hora'])[1]; ?>">
                        <div class="clase-hora"><?php echo $clase['hora']; ?></div>
                        <div class="clase-materia"><?php echo $clase['materia']; ?></div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="sin-clases">Sin clases</div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Información Adicional -->
<div class="cards-grid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Materias del Programa</h3>
        </div>
        <div class="card-body">
            <?php foreach ($programa['materias'] as $materia): ?>
            <div class="materia-item">
                <span class="materia-icon">📚</span>
                <?php echo $materia; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Información del Día</h3>
        </div>
        <div class="card-body">
            <div class="info-dia">
                <p><strong>Fecha:</strong> <?php echo date('d/m/Y'); ?></p>
                <p><strong>Día:</strong> <?php echo ucfirst(date('l')); ?></p>
                <p><strong>Hora actual:</strong> <span id="reloj-tiempo">--:--:--</span></p>
            </div>
            
            <?php
            $diaHoy = strtolower(date('l'));
            $diaEspanol = [
                'monday' => 'lunes',
                'tuesday' => 'martes', 
                'wednesday' => 'miercoles',
                'thursday' => 'jueves',
                'friday' => 'viernes'
            ];
            $diaActual = $diaEspanol[$diaHoy] ?? '';
            ?>
            
            <?php if (isset($horarioFicha[$diaActual])): ?>
            <h5>Clases de hoy:</h5>
            <?php foreach ($horarioFicha[$diaActual] as $clase): ?>
            <div class="clase-hoy">
                <strong><?php echo $clase['hora']; ?></strong> - <?php echo $clase['materia']; ?>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <p class="sin-clases-hoy">No hay clases programadas para hoy</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php else: ?>
<!-- Horarios del Instructor -->
<div class="fichas-tabs">
    <?php foreach ($fichasInstructor as $index => $ficha): ?>
    <button class="tab-button <?php echo $index === 0 ? 'active' : ''; ?>" 
            onclick="mostrarFicha('<?php echo $ficha['codigo']; ?>')">
        Ficha <?php echo $ficha['codigo']; ?>
    </button>
    <?php endforeach; ?>
</div>

<?php foreach ($fichasInstructor as $index => $ficha): ?>
<div class="ficha-content <?php echo $index === 0 ? 'active' : ''; ?>" 
     id="ficha-<?php echo $ficha['codigo']; ?>">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                Horario - Ficha <?php echo $ficha['codigo']; ?>
            </h3>
        </div>
        <div class="card-body">
            <div class="programa-info">
                <h4><?php echo $programas[$ficha['programa']]['nombre']; ?></h4>
                <p><strong>Jornada:</strong> <?php echo $ficha['jornada']; ?></p>
            </div>
            
            <?php $horarioFicha = $horarios[$ficha['codigo']] ?? []; ?>
            <?php if (empty($horarioFicha)): ?>
            <p class="text-center">No hay horario configurado para esta ficha.</p>
            <?php else: ?>
            <div class="horario-grid">
                <?php foreach ($diasSemana as $dia => $nombreDia): ?>
                <div class="dia-horario">
                    <h4 class="dia-titulo"><?php echo $nombreDia; ?></h4>
                    <?php if (isset($horarioFicha[$dia])): ?>
                        <?php foreach ($horarioFicha[$dia] as $clase): ?>
                        <div class="clase-horario">
                            <div class="clase-hora"><?php echo $clase['hora']; ?></div>
                            <div class="clase-materia"><?php echo $clase['materia']; ?></div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="sin-clases">Sin clases</div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php endif; ?>

<style>
.programa-info {
    background: var(--color-gris-claro);
    padding: 20px;
    border-radius: var(--radio-borde);
    margin-bottom: 20px;
}

.programa-info h4 {
    color: var(--color-sena-verde);
    margin-bottom: 10px;
}

.horario-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.dia-horario {
    background: var(--color-blanco);
    border: 2px solid var(--color-gris-claro);
    border-radius: var(--radio-borde);
    overflow: hidden;
}

.dia-titulo {
    background: var(--color-sena-verde);
    color: var(--color-blanco);
    padding: 15px;
    margin: 0;
    text-align: center;
    font-size: 16px;
}

.clase-horario {
    padding: 15px;
    border-bottom: 1px solid #e9ecef;
    transition: var(--transicion);
}

.clase-horario:last-child {
    border-bottom: none;
}

.clase-horario:hover {
    background: var(--color-gris-claro);
}

.clase-horario.clase-actual {
    background: #d4edda;
    border-left: 4px solid var(--color-exito);
}

.clase-hora {
    font-weight: bold;
    color: var(--color-sena-verde);
    margin-bottom: 5px;
}

.clase-materia {
    color: var(--color-gris-oscuro);
    font-size: 14px;
}

.sin-clases {
    padding: 20px;
    text-align: center;
    color: var(--color-gris-medio);
    font-style: italic;
}

.info-dia {
    background: var(--color-gris-claro);
    padding: 15px;
    border-radius: var(--radio-borde);
    margin-bottom: 15px;
}

.clase-hoy {
    padding: 8px 0;
    border-bottom: 1px solid #e9ecef;
}

.clase-hoy:last-child {
    border-bottom: none;
}

.sin-clases-hoy {
    color: var(--color-gris-medio);
    font-style: italic;
    text-align: center;
    padding: 10px;
}

/* Tabs para instructor */
.fichas-tabs {
    display: flex;
    gap: 5px;
    margin-bottom: 20px;
    border-bottom: 2px solid var(--color-gris-claro);
}

.tab-button {
    padding: 12px 20px;
    border: none;
    background: transparent;
    color: var(--color-gris-medio);
    cursor: pointer;
    border-bottom: 3px solid transparent;
    transition: var(--transicion);
    font-weight: 500;
}

.tab-button.active {
    color: var(--color-sena-verde);
    border-bottom-color: var(--color-sena-verde);
}

.tab-button:hover {
    color: var(--color-sena-verde-oscuro);
}

.ficha-content {
    display: none;
}

.ficha-content.active {
    display: block;
}

@media (max-width: 768px) {
    .horario-grid {
        grid-template-columns: 1fr;
    }
    
    .fichas-tabs {
        flex-wrap: wrap;
    }
}
</style>

<script>
function mostrarFicha(codigoFicha) {
    // Ocultar todas las fichas
    document.querySelectorAll('.ficha-content').forEach(content => {
        content.classList.remove('active');
    });
    
    // Desactivar todos los tabs
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('active');
    });
    
    // Mostrar la ficha seleccionada
    document.getElementById('ficha-' + codigoFicha).classList.add('active');
    
    // Activar el tab correspondiente
    event.target.classList.add('active');
}

// Resaltar clase actual
function resaltarClaseActual() {
    const horaActual = new Date();
    const horaString = horaActual.toTimeString().slice(0, 5);
    
    document.querySelectorAll('.clase-horario').forEach(clase => {
        const horaInicio = clase.dataset.horaInicio;
        const horaFin = clase.dataset.horaFin;
        
        if (horaInicio && horaFin && horaString >= horaInicio && horaString <= horaFin) {
            clase.classList.add('clase-actual');
        }
    });
}

// Ejecutar al cargar
resaltarClaseActual();
setInterval(resaltarClaseActual, 60000); // Verificar cada minuto
</script>

<?php include_once 'includes/footer.php'; ?>
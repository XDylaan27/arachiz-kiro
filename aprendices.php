<?php
/**
 * Gestión de Aprendices
 */
include_once 'includes/sesiones.php';
include_once 'includes/datos.php';

// Verificar que esté logueado
requiereLogin();

$usuario = obtenerUsuarioActual();
$fichaSeleccionada = $_GET['ficha'] ?? '';

if (esAprendiz()) {
    $titulo = 'Mis Compañeros de Ficha';
    $fichaSeleccionada = $usuario['ficha'];
    $aprendicesFiltrados = array_filter($aprendices, function($aprendiz) use ($usuario) {
        return $aprendiz['ficha'] === $usuario['ficha'];
    });
} else {
    $titulo = 'Aprendices de Mis Fichas';
    
    if ($fichaSeleccionada) {
        // Verificar que la ficha pertenezca al instructor
        if (!in_array($fichaSeleccionada, $usuario['fichas'])) {
            $fichaSeleccionada = '';
        }
    }
    
    if ($fichaSeleccionada) {
        $aprendicesFiltrados = array_filter($aprendices, function($aprendiz) use ($fichaSeleccionada) {
            return $aprendiz['ficha'] === $fichaSeleccionada;
        });
    } else {
        $aprendicesFiltrados = array_filter($aprendices, function($aprendiz) use ($usuario) {
            return in_array($aprendiz['ficha'], $usuario['fichas']);
        });
    }
}

// Obtener datos de asistencia para estadísticas
$asistenciasData = obtenerDatos(__DIR__ . '/data/asistencias.json');

$mostrarTitulo = true;
include_once 'includes/header.php';
?>

<?php if (esInstructor()): ?>
<!-- Selector de Ficha para Instructor -->
<div class="filtros-section">
    <div class="filtro-fichas">
        <label for="selector-ficha">Seleccionar Ficha:</label>
        <select id="selector-ficha" class="form-select" onchange="cambiarFicha(this.value)">
            <option value="">Todas mis fichas</option>
            <?php foreach ($usuario['fichas'] as $codigoFicha): ?>
            <option value="<?php echo $codigoFicha; ?>" <?php echo $fichaSeleccionada === $codigoFicha ? 'selected' : ''; ?>>
                Ficha <?php echo $codigoFicha; ?> - <?php echo $programas[$fichas[$codigoFicha]['programa']]['nombre']; ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>
<?php endif; ?>

<!-- Estadísticas -->
<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-icon">🎓</span>
        <div class="stat-number"><?php echo count($aprendicesFiltrados); ?></div>
        <div class="stat-label">
            <?php echo $fichaSeleccionada ? "Aprendices Ficha $fichaSeleccionada" : 'Total Aprendices'; ?>
        </div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">📚</span>
        <div class="stat-number">
            <?php 
            if ($fichaSeleccionada) {
                echo count($programas[$fichas[$fichaSeleccionada]['programa']]['materias']);
            } else {
                $materiasUnicas = [];
                foreach ($usuario['fichas'] as $codigoFicha) {
                    $materiasUnicas = array_merge($materiasUnicas, $programas[$fichas[$codigoFicha]['programa']]['materias']);
                }
                echo count(array_unique($materiasUnicas));
            }
            ?>
        </div>
        <div class="stat-label">Materias</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">✅</span>
        <div class="stat-number">
            <?php 
            $asistenciasHoy = array_filter($asistenciasData, function($asistencia) use ($fichaSeleccionada, $usuario) {
                $fechaHoy = $asistencia['fecha'] === date('Y-m-d');
                if ($fichaSeleccionada) {
                    return $fechaHoy && $asistencia['ficha'] === $fichaSeleccionada;
                } else if (esInstructor()) {
                    return $fechaHoy && in_array($asistencia['ficha'], $usuario['fichas']);
                } else {
                    return $fechaHoy && $asistencia['ficha'] === $usuario['ficha'];
                }
            });
            echo count($asistenciasHoy);
            ?>
        </div>
        <div class="stat-label">Asistencias Hoy</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">📊</span>
        <div class="stat-number">
            <?php 
            if (count($aprendicesFiltrados) > 0 && count($asistenciasHoy) > 0) {
                echo round((count($asistenciasHoy) / count($aprendicesFiltrados)) * 100, 1);
            } else {
                echo '0';
            }
            ?>%
        </div>
        <div class="stat-label">Asistencia Hoy</div>
    </div>
</div>

<!-- Lista de Aprendices -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <?php 
            if ($fichaSeleccionada) {
                echo "Aprendices de la Ficha $fichaSeleccionada";
            } else {
                echo esAprendiz() ? 'Mis Compañeros de Ficha' : 'Lista de Aprendices';
            }
            ?>
        </h3>
    </div>
    <div class="card-body">
        <?php if (empty($aprendicesFiltrados)): ?>
        <p class="text-center">No hay aprendices para mostrar.</p>
        <?php else: ?>
        
        <!-- Filtros de búsqueda -->
        <div class="filtros-busqueda">
            <div class="busqueda-input">
                <input type="text" id="buscar-aprendiz" class="form-input" 
                       placeholder="Buscar por nombre o documento..." 
                       onkeyup="filtrarAprendices()">
            </div>
        </div>
        
        <div class="aprendices-grid">
            <?php foreach ($aprendicesFiltrados as $aprendiz): ?>
            <div class="aprendiz-card" data-nombre="<?php echo strtolower($aprendiz['nombre']); ?>" 
                 data-documento="<?php echo $aprendiz['documento']; ?>">
                <div class="aprendiz-avatar">
                    <span class="avatar-inicial">
                        <?php echo strtoupper(substr($aprendiz['nombre'], 0, 1)); ?>
                    </span>
                </div>
                
                <div class="aprendiz-info">
                    <h4 class="aprendiz-nombre"><?php echo $aprendiz['nombre']; ?></h4>
                    <p class="aprendiz-documento">Doc: <?php echo $aprendiz['documento']; ?></p>
                    <p class="aprendiz-ficha">Ficha: <?php echo $aprendiz['ficha']; ?></p>
                    <p class="aprendiz-programa"><?php echo $programas[$aprendiz['programa']]['nombre']; ?></p>
                </div>
                
                <div class="aprendiz-estadisticas">
                    <?php 
                    $asistenciasAprendiz = array_filter($asistenciasData, function($asistencia) use ($aprendiz) {
                        return $asistencia['documento'] === $aprendiz['documento'];
                    });
                    
                    $totalClases = 20; // Simulado
                    $clasesAsistidas = count($asistenciasAprendiz);
                    $porcentajeAsistencia = $totalClases > 0 ? round(($clasesAsistidas / $totalClases) * 100, 1) : 0;
                    ?>
                    
                    <div class="estadistica-item">
                        <span class="estadistica-numero"><?php echo $clasesAsistidas; ?></span>
                        <span class="estadistica-label">Asistencias</span>
                    </div>
                    
                    <div class="estadistica-item">
                        <span class="estadistica-numero"><?php echo $porcentajeAsistencia; ?>%</span>
                        <span class="estadistica-label">Porcentaje</span>
                    </div>
                </div>
                
                <?php if (esInstructor()): ?>
                <div class="aprendiz-acciones">
                    <a href="asistencia.php?aprendiz=<?php echo $aprendiz['documento']; ?>" 
                       class="btn btn-sm btn-primary">
                        <span class="btn-icon">📊</span>
                        Ver Asistencias
                    </a>
                    <a href="excusas.php?aprendiz=<?php echo $aprendiz['documento']; ?>" 
                       class="btn btn-sm btn-secondary">
                        <span class="btn-icon">📝</span>
                        Ver Excusas
                    </a>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php if ($fichaSeleccionada): ?>
<!-- Información de la Ficha -->
<div class="cards-grid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Información de la Ficha</h3>
        </div>
        <div class="card-body">
            <div class="ficha-detalle">
                <h4>Ficha <?php echo $fichaSeleccionada; ?></h4>
                <p><strong>Programa:</strong> <?php echo $programas[$fichas[$fichaSeleccionada]['programa']]['nombre']; ?></p>
                <p><strong>Duración:</strong> <?php echo $programas[$fichas[$fichaSeleccionada]['programa']]['duracion']; ?></p>
                <p><strong>Jornada:</strong> <?php echo $fichas[$fichaSeleccionada]['jornada']; ?></p>
                <p><strong>Instructor:</strong> <?php echo $instructores[$fichas[$fichaSeleccionada]['instructor']]['nombre']; ?></p>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Materias del Programa</h3>
        </div>
        <div class="card-body">
            <div class="materias-lista">
                <?php foreach ($programas[$fichas[$fichaSeleccionada]['programa']]['materias'] as $materia): ?>
                <div class="materia-item">
                    <span class="materia-icon">📖</span>
                    <?php echo $materia; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
.filtros-section {
    background: var(--color-gris-claro);
    padding: 20px;
    border-radius: var(--radio-borde);
    margin-bottom: 20px;
}

.filtro-fichas label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: var(--color-gris-oscuro);
}

.filtros-busqueda {
    margin-bottom: 20px;
}

.busqueda-input {
    max-width: 400px;
}

.aprendices-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 20px;
}

.aprendiz-card {
    background: var(--color-blanco);
    border: 1px solid #e9ecef;
    border-radius: var(--radio-borde);
    padding: 20px;
    transition: var(--transicion);
}

.aprendiz-card:hover {
    box-shadow: var(--sombra-suave);
    transform: translateY(-2px);
}

.aprendiz-avatar {
    text-align: center;
    margin-bottom: 15px;
}

.avatar-inicial {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 60px;
    height: 60px;
    background: var(--color-sena-verde);
    color: var(--color-blanco);
    border-radius: 50%;
    font-size: 24px;
    font-weight: bold;
}

.aprendiz-info {
    text-align: center;
    margin-bottom: 15px;
}

.aprendiz-nombre {
    margin: 0 0 5px 0;
    color: var(--color-gris-oscuro);
    font-size: 18px;
}

.aprendiz-documento,
.aprendiz-ficha,
.aprendiz-programa {
    margin: 3px 0;
    color: var(--color-gris-medio);
    font-size: 14px;
}

.aprendiz-estadisticas {
    display: flex;
    justify-content: space-around;
    margin-bottom: 15px;
    padding: 15px 0;
    border-top: 1px solid #e9ecef;
    border-bottom: 1px solid #e9ecef;
}

.estadistica-item {
    text-align: center;
}

.estadistica-numero {
    display: block;
    font-size: 20px;
    font-weight: bold;
    color: var(--color-sena-verde);
}

.estadistica-label {
    font-size: 12px;
    color: var(--color-gris-medio);
}

.aprendiz-acciones {
    display: flex;
    gap: 8px;
}

.aprendiz-acciones .btn {
    flex: 1;
    text-align: center;
}

.ficha-detalle h4 {
    color: var(--color-sena-verde);
    margin-bottom: 15px;
}

.ficha-detalle p {
    margin: 8px 0;
}

@media (max-width: 768px) {
    .aprendices-grid {
        grid-template-columns: 1fr;
    }
    
    .aprendiz-acciones {
        flex-direction: column;
    }
}
</style>

<script>
function cambiarFicha(ficha) {
    const url = new URL(window.location);
    if (ficha) {
        url.searchParams.set('ficha', ficha);
    } else {
        url.searchParams.delete('ficha');
    }
    window.location.href = url.toString();
}

function filtrarAprendices() {
    const busqueda = document.getElementById('buscar-aprendiz').value.toLowerCase();
    const tarjetas = document.querySelectorAll('.aprendiz-card');
    
    tarjetas.forEach(tarjeta => {
        const nombre = tarjeta.dataset.nombre;
        const documento = tarjeta.dataset.documento;
        
        const coincide = nombre.includes(busqueda) || documento.includes(busqueda);
        tarjeta.style.display = coincide ? '' : 'none';
    });
}
</script>

<?php include_once 'includes/footer.php'; ?>
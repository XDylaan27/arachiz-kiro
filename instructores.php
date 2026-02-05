<?php
/**
 * Información de Instructores
 */
include_once 'includes/sesiones.php';
include_once 'includes/datos.php';

// Verificar que esté logueado
requiereLogin();

$usuario = obtenerUsuarioActual();

if (esAprendiz()) {
    $titulo = 'Mis Instructores';
    // Mostrar solo instructores de la ficha del aprendiz
    $instructoresFiltrados = array_filter($instructores, function($instructor) use ($usuario) {
        return in_array($usuario['ficha'], $instructor['fichas']);
    });
} else {
    $titulo = 'Información de Instructores';
    // Mostrar todos los instructores para el instructor actual
    $instructoresFiltrados = $instructores;
}

$mostrarTitulo = true;
include_once 'includes/header.php';
?>

<!-- Estadísticas -->
<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-icon">👨‍🏫</span>
        <div class="stat-number"><?php echo count($instructoresFiltrados); ?></div>
        <div class="stat-label">
            <?php echo esAprendiz() ? 'Mis Instructores' : 'Total Instructores'; ?>
        </div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">📚</span>
        <div class="stat-number">
            <?php 
            $materiasUnicas = [];
            foreach ($instructoresFiltrados as $instructor) {
                $materiasUnicas = array_merge($materiasUnicas, $instructor['materias']);
            }
            echo count(array_unique($materiasUnicas));
            ?>
        </div>
        <div class="stat-label">Materias Dictadas</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">👥</span>
        <div class="stat-number">
            <?php 
            $fichasUnicas = [];
            foreach ($instructoresFiltrados as $instructor) {
                $fichasUnicas = array_merge($fichasUnicas, $instructor['fichas']);
            }
            echo count(array_unique($fichasUnicas));
            ?>
        </div>
        <div class="stat-label">Fichas Asignadas</div>
    </div>
    
    <div class="stat-card">
        <span class="stat-icon">🎓</span>
        <div class="stat-number">
            <?php 
            $totalAprendices = 0;
            $fichasUnicas = [];
            foreach ($instructoresFiltrados as $instructor) {
                $fichasUnicas = array_merge($fichasUnicas, $instructor['fichas']);
            }
            $fichasUnicas = array_unique($fichasUnicas);
            
            foreach ($fichasUnicas as $codigoFicha) {
                foreach ($aprendices as $aprendiz) {
                    if ($aprendiz['ficha'] === $codigoFicha) {
                        $totalAprendices++;
                    }
                }
            }
            echo $totalAprendices;
            ?>
        </div>
        <div class="stat-label">Aprendices</div>
    </div>
</div>

<!-- Lista de Instructores -->
<div class="instructores-grid">
    <?php foreach ($instructoresFiltrados as $id => $instructor): ?>
    <div class="instructor-card">
        <div class="instructor-header">
            <div class="instructor-avatar">
                <span class="avatar-inicial">
                    <?php echo strtoupper(substr($instructor['nombre'], 0, 1)); ?>
                </span>
            </div>
            <div class="instructor-info-basica">
                <h3 class="instructor-nombre"><?php echo $instructor['nombre']; ?></h3>
                <p class="instructor-documento">Doc: <?php echo $instructor['documento']; ?></p>
                <?php if (esInstructor() && $id === $_SESSION['usuario_id']): ?>
                <span class="badge-yo">Soy yo</span>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="instructor-body">
            <!-- Fichas Asignadas -->
            <div class="seccion-info">
                <h4 class="seccion-titulo">
                    <span class="seccion-icon">👥</span>
                    Fichas Asignadas
                </h4>
                <div class="fichas-lista">
                    <?php foreach ($instructor['fichas'] as $codigoFicha): ?>
                    <div class="ficha-item">
                        <strong><?php echo $codigoFicha; ?></strong>
                        <small><?php echo $programas[$fichas[$codigoFicha]['programa']]['nombre']; ?></small>
                        <span class="ficha-jornada"><?php echo $fichas[$codigoFicha]['jornada']; ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Materias que Dicta -->
            <div class="seccion-info">
                <h4 class="seccion-titulo">
                    <span class="seccion-icon">📚</span>
                    Materias que Dicta
                </h4>
                <div class="materias-lista">
                    <?php foreach ($instructor['materias'] as $materia): ?>
                    <span class="materia-tag"><?php echo $materia; ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Estadísticas del Instructor -->
            <div class="seccion-info">
                <h4 class="seccion-titulo">
                    <span class="seccion-icon">📊</span>
                    Estadísticas
                </h4>
                <div class="estadisticas-instructor">
                    <?php 
                    $aprendicesInstructor = 0;
                    foreach ($instructor['fichas'] as $codigoFicha) {
                        foreach ($aprendices as $aprendiz) {
                            if ($aprendiz['ficha'] === $codigoFicha) {
                                $aprendicesInstructor++;
                            }
                        }
                    }
                    ?>
                    
                    <div class="estadistica-item">
                        <span class="estadistica-numero"><?php echo count($instructor['fichas']); ?></span>
                        <span class="estadistica-label">Fichas</span>
                    </div>
                    
                    <div class="estadistica-item">
                        <span class="estadistica-numero"><?php echo $aprendicesInstructor; ?></span>
                        <span class="estadistica-label">Aprendices</span>
                    </div>
                    
                    <div class="estadistica-item">
                        <span class="estadistica-numero"><?php echo count($instructor['materias']); ?></span>
                        <span class="estadistica-label">Materias</span>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if (esAprendiz()): ?>
        <div class="instructor-footer">
            <div class="contacto-info">
                <p><strong>Contacto:</strong></p>
                <p>📧 <?php echo strtolower(str_replace(' ', '.', $instructor['nombre'])); ?>@sena.edu.co</p>
                <p>📞 Ext. <?php echo rand(1000, 9999); ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>

<!-- Información Adicional -->
<div class="cards-grid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Resumen de Materias</h3>
        </div>
        <div class="card-body">
            <?php 
            $materiasConteo = [];
            foreach ($instructoresFiltrados as $instructor) {
                foreach ($instructor['materias'] as $materia) {
                    $materiasConteo[$materia] = ($materiasConteo[$materia] ?? 0) + 1;
                }
            }
            arsort($materiasConteo);
            ?>
            
            <div class="materias-resumen">
                <?php foreach ($materiasConteo as $materia => $cantidad): ?>
                <div class="materia-resumen-item">
                    <span class="materia-nombre"><?php echo $materia; ?></span>
                    <span class="materia-cantidad"><?php echo $cantidad; ?> instructor<?php echo $cantidad > 1 ? 'es' : ''; ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Programas de Formación</h3>
        </div>
        <div class="card-body">
            <?php 
            $programasConteo = [];
            foreach ($instructoresFiltrados as $instructor) {
                foreach ($instructor['fichas'] as $codigoFicha) {
                    $programa = $fichas[$codigoFicha]['programa'];
                    $programasConteo[$programa] = ($programasConteo[$programa] ?? 0) + 1;
                }
            }
            ?>
            
            <div class="programas-resumen">
                <?php foreach ($programasConteo as $codigoPrograma => $cantidad): ?>
                <div class="programa-resumen-item">
                    <h5><?php echo $programas[$codigoPrograma]['nombre']; ?></h5>
                    <p><?php echo $cantidad; ?> ficha<?php echo $cantidad > 1 ? 's' : ''; ?> asignada<?php echo $cantidad > 1 ? 's' : ''; ?></p>
                    <small>Duración: <?php echo $programas[$codigoPrograma]['duracion']; ?></small>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<style>
.instructores-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 25px;
    margin-bottom: 30px;
}

.instructor-card {
    background: var(--color-blanco);
    border-radius: var(--radio-borde);
    box-shadow: var(--sombra-suave);
    overflow: hidden;
    transition: var(--transicion);
}

.instructor-card:hover {
    box-shadow: var(--sombra-media);
    transform: translateY(-3px);
}

.instructor-header {
    background: var(--color-sena-verde);
    color: var(--color-blanco);
    padding: 25px;
    display: flex;
    align-items: center;
    gap: 20px;
}

.instructor-avatar {
    flex-shrink: 0;
}

.avatar-inicial {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 70px;
    height: 70px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    font-size: 28px;
    font-weight: bold;
}

.instructor-info-basica {
    flex: 1;
}

.instructor-nombre {
    margin: 0 0 8px 0;
    font-size: 22px;
    font-weight: 600;
}

.instructor-documento {
    margin: 0 0 8px 0;
    opacity: 0.9;
    font-size: 14px;
}

.badge-yo {
    background: rgba(255, 255, 255, 0.2);
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 500;
}

.instructor-body {
    padding: 25px;
}

.seccion-info {
    margin-bottom: 25px;
}

.seccion-info:last-child {
    margin-bottom: 0;
}

.seccion-titulo {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 15px 0;
    color: var(--color-gris-oscuro);
    font-size: 16px;
    font-weight: 600;
}

.seccion-icon {
    font-size: 18px;
}

.fichas-lista {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.ficha-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px;
    background: var(--color-gris-claro);
    border-radius: var(--radio-borde);
}

.ficha-item strong {
    color: var(--color-sena-verde);
}

.ficha-item small {
    color: var(--color-gris-medio);
    flex: 1;
    margin-left: 10px;
}

.ficha-jornada {
    background: var(--color-sena-verde);
    color: var(--color-blanco);
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 500;
}

.materias-lista {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.materia-tag {
    padding: 6px 12px;
    background: var(--color-gris-claro);
    color: var(--color-gris-oscuro);
    border-radius: 15px;
    font-size: 12px;
    font-weight: 500;
}

.estadisticas-instructor {
    display: flex;
    justify-content: space-around;
    padding: 15px 0;
    background: var(--color-gris-claro);
    border-radius: var(--radio-borde);
}

.estadistica-item {
    text-align: center;
}

.estadistica-numero {
    display: block;
    font-size: 24px;
    font-weight: bold;
    color: var(--color-sena-verde);
}

.estadistica-label {
    font-size: 12px;
    color: var(--color-gris-medio);
}

.instructor-footer {
    padding: 20px 25px;
    background: var(--color-gris-claro);
    border-top: 1px solid #e9ecef;
}

.contacto-info p {
    margin: 5px 0;
    font-size: 14px;
    color: var(--color-gris-oscuro);
}

.materias-resumen {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.materia-resumen-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #e9ecef;
}

.materia-resumen-item:last-child {
    border-bottom: none;
}

.materia-nombre {
    font-weight: 500;
    color: var(--color-gris-oscuro);
}

.materia-cantidad {
    color: var(--color-gris-medio);
    font-size: 14px;
}

.programas-resumen {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.programa-resumen-item {
    padding: 15px 0;
    border-bottom: 1px solid #e9ecef;
}

.programa-resumen-item:last-child {
    border-bottom: none;
}

.programa-resumen-item h5 {
    margin: 0 0 5px 0;
    color: var(--color-sena-verde);
    font-size: 16px;
}

.programa-resumen-item p {
    margin: 0 0 3px 0;
    color: var(--color-gris-oscuro);
}

.programa-resumen-item small {
    color: var(--color-gris-medio);
}

@media (max-width: 768px) {
    .instructores-grid {
        grid-template-columns: 1fr;
    }
    
    .instructor-header {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .estadisticas-instructor {
        flex-direction: column;
        gap: 15px;
    }
}
</style>

<?php include_once 'includes/footer.php'; ?>
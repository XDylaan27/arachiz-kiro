<?php
/**
 * Mis Fichas - Instructor
 * Lista de todas las fichas donde el instructor participa
 */
include_once 'includes/sesiones_v2.php';
include_once 'includes/funciones_fichas.php';

requiereInstructor();

$usuario = obtenerUsuarioActual();
$fichas = obtenerFichasActuales();

$titulo = 'Mis Fichas';
$mostrarTitulo = true;
include_once 'includes/header.php';
?>

<?php if (empty($fichas)): ?>
<!-- Sin Fichas -->
<div class="welcome-container">
    <div class="welcome-card">
        <div class="welcome-icon">📚</div>
        <h2>No tienes fichas asignadas</h2>
        <p>Para comenzar, puedes crear una nueva ficha o unirte a una existente.</p>
        
        <div class="welcome-actions">
            <a href="gestionar_ficha.php?accion=crear" class="btn btn-primary btn-large">
                <span class="btn-icon">➕</span>
                Crear Nueva Ficha
            </a>
            <a href="gestionar_ficha.php?accion=unirse" class="btn btn-secondary btn-large">
                <span class="btn-icon">🔗</span>
                Unirse a una Ficha
            </a>
        </div>
    </div>
</div>

<?php else: ?>
<!-- Lista de Fichas -->
<div class="page-actions">
    <a href="gestionar_ficha.php?accion=crear" class="btn btn-primary">
        <span class="btn-icon">➕</span>
        Crear Nueva Ficha
    </a>
    <a href="gestionar_ficha.php?accion=unirse" class="btn btn-secondary">
        <span class="btn-icon">🔗</span>
        Unirse a Ficha
    </a>
</div>

<div class="fichas-grid">
    <?php foreach ($fichas as $ficha): 
        $esAdmin = esAdministradorActual($ficha['codigo']);
        $materias = obtenerMateriasDeFicha($ficha['codigo']);
        $aprendices = obtenerAprendicesDeFicha($ficha['codigo']);
        
        // Contar mis materias
        $misMaterias = 0;
        foreach ($materias as $materia) {
            $docInstructor = $materia['documento_instructor'] ?? $materia['instructor'] ?? '';
            if ($docInstructor === $usuario['documento']) {
                $misMaterias++;
            }
        }
    ?>
    <div class="ficha-card">
        <div class="ficha-header">
            <div class="ficha-title">
                <h3>Ficha <?php echo htmlspecialchars($ficha['numero_ficha']); ?></h3>
                <?php if ($esAdmin): ?>
                <span class="badge badge-admin">👑 Administrador</span>
                <?php endif; ?>
            </div>
            <div class="ficha-codigo">
                <span class="codigo-label">Código:</span>
                <span class="codigo-value"><?php echo htmlspecialchars($ficha['codigo']); ?></span>
            </div>
        </div>
        
        <div class="ficha-body">
            <div class="ficha-info">
                <div class="info-item">
                    <span class="info-icon">🏢</span>
                    <div class="info-text">
                        <strong><?php echo htmlspecialchars($ficha['regional']); ?></strong>
                        <small><?php echo htmlspecialchars($ficha['centro']); ?></small>
                    </div>
                </div>
                
                <div class="info-item">
                    <span class="info-icon">🎓</span>
                    <div class="info-text">
                        <strong><?php echo ucfirst($ficha['nivel']); ?></strong>
                        <small><?php echo ucfirst($ficha['jornada']); ?></small>
                    </div>
                </div>
                
                <div class="info-item">
                    <span class="info-icon">⏱️</span>
                    <div class="info-text">
                        <strong>Duración</strong>
                        <small><?php echo htmlspecialchars($ficha['duracion']); ?></small>
                    </div>
                </div>
            </div>
            
            <div class="ficha-stats">
                <div class="stat-item">
                    <span class="stat-number"><?php echo count($aprendices); ?></span>
                    <span class="stat-label">Aprendices</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php echo count($materias); ?></span>
                    <span class="stat-label">Materias</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php echo $misMaterias; ?></span>
                    <span class="stat-label">Mis Materias</span>
                </div>
            </div>
        </div>
        
        <div class="ficha-actions">
            <a href="ver_ficha.php?codigo=<?php echo $ficha['codigo']; ?>" class="btn btn-primary btn-block">
                <span class="btn-icon">👁️</span>
                Ver Detalles
            </a>
            
            <?php if ($esAdmin): ?>
            <div class="admin-actions">
                <a href="agregar_materia.php?ficha=<?php echo $ficha['codigo']; ?>" class="btn btn-secondary btn-sm">
                    <span class="btn-icon">➕</span>
                    Agregar Materia
                </a>
                <a href="gestionar_horario.php?ficha=<?php echo $ficha['codigo']; ?>" class="btn btn-secondary btn-sm">
                    <span class="btn-icon">📅</span>
                    Gestionar Horario
                </a>
                <a href="editar_ficha.php?codigo=<?php echo $ficha['codigo']; ?>" class="btn btn-secondary btn-sm">
                    <span class="btn-icon">✏️</span>
                    Editar Ficha
                </a>
            </div>
            <?php else: ?>
            <a href="agregar_materia.php?ficha=<?php echo $ficha['codigo']; ?>" class="btn btn-secondary btn-block">
                <span class="btn-icon">➕</span>
                Agregar Materia
            </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php endif; ?>

<style>
.welcome-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 60vh;
}

.welcome-card {
    background: var(--color-blanco);
    padding: 50px;
    border-radius: var(--radio-borde);
    box-shadow: var(--sombra-media);
    text-align: center;
    max-width: 600px;
}

.welcome-icon {
    font-size: 80px;
    margin-bottom: 20px;
}

.welcome-card h2 {
    color: var(--color-gris-oscuro);
    margin-bottom: 15px;
}

.welcome-card p {
    color: var(--color-gris-medio);
    margin-bottom: 30px;
    font-size: 16px;
}

.welcome-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.page-actions {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
    justify-content: flex-end;
}

.fichas-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 25px;
}

.ficha-card {
    background: var(--color-blanco);
    border-radius: var(--radio-borde);
    box-shadow: var(--sombra-suave);
    overflow: hidden;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.ficha-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--sombra-media);
    border-color: var(--color-sena-verde);
}

.ficha-header {
    background: linear-gradient(135deg, var(--color-sena-verde) 0%, #2d7a00 100%);
    color: white;
    padding: 20px;
}

.ficha-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
}

.ficha-title h3 {
    margin: 0;
    font-size: 22px;
}

.badge-admin {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.ficha-codigo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
}

.codigo-label {
    opacity: 0.9;
}

.codigo-value {
    background: rgba(255, 255, 255, 0.2);
    padding: 5px 12px;
    border-radius: 5px;
    font-family: 'Courier New', monospace;
    font-weight: bold;
    letter-spacing: 1px;
}

.ficha-body {
    padding: 20px;
}

.ficha-info {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-bottom: 20px;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 12px;
}

.info-icon {
    font-size: 24px;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
    border-radius: 8px;
}

.info-text {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.info-text strong {
    color: var(--color-gris-oscuro);
    font-size: 15px;
}

.info-text small {
    color: var(--color-gris-medio);
    font-size: 13px;
}

.ficha-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    margin-bottom: 20px;
}

.stat-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px;
}

.stat-number {
    font-size: 28px;
    font-weight: bold;
    color: var(--color-sena-verde);
}

.stat-label {
    font-size: 12px;
    color: var(--color-gris-medio);
    text-align: center;
}

.ficha-actions {
    padding: 0 20px 20px 20px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.admin-actions {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
}

.btn-sm {
    padding: 8px 12px;
    font-size: 13px;
}

@media (max-width: 768px) {
    .fichas-grid {
        grid-template-columns: 1fr;
    }
    
    .admin-actions {
        grid-template-columns: 1fr;
    }
    
    .page-actions {
        flex-direction: column;
    }
}
</style>

<?php include_once 'includes/footer.php'; ?>

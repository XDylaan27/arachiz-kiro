<?php
/**
 * Verificación completa del Sistema V2
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación Sistema V2</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 30px auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #39A900; text-align: center; }
        h2 { color: #2d7a00; border-bottom: 2px solid #39A900; padding-bottom: 10px; margin-top: 30px; }
        .check-item { padding: 10px; margin: 5px 0; border-left: 4px solid #39A900; background: #f8f9fa; }
        .success { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .warning { color: #ffc107; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #39A900; color: white; }
        .btn { background: #39A900; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px 5px; }
        .btn:hover { background: #2d7a00; }
        .section { margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Verificación del Sistema de Asistencia SENA V2</h1>
        
        <?php
        $errores = [];
        $advertencias = [];
        $exitos = [];
        
        // 1. Verificar archivos principales V2
        echo "<h2>📁 Archivos Principales V2</h2>";
        $archivosV2 = [
            'index_v2.php' => 'Login/Registro',
            'dashboard_aprendiz_v2.php' => 'Dashboard Aprendiz',
            'dashboard_instructor_v2.php' => 'Dashboard Instructor',
            'gestionar_ficha.php' => 'Gestión de Fichas',
            'ver_ficha.php' => 'Ver Detalles de Ficha',
            'agregar_materia.php' => 'Agregar Materias',
            'mis_materias.php' => 'Materias del Aprendiz',
            'mis_materias_instructor.php' => 'Materias del Instructor',
            'materia_detalle.php' => 'Detalles de Materia',
            'iniciar_sesion_asistencia.php' => 'Sesión de Asistencia (Instructor)',
            'registrar_asistencia_aprendiz.php' => 'Registro de Asistencia (Aprendiz)',
            'enviar_excusa.php' => 'Enviar Excusa',
            'mis_excusas.php' => 'Ver Excusas (Aprendiz)',
            'ver_excusas_materia.php' => 'Revisar Excusas (Instructor)',
            'gestionar_horario.php' => 'Gestionar Horario',
            'horario_aprendiz.php' => 'Horario del Aprendiz',
            'horario_instructor.php' => 'Horario del Instructor',
            'eliminar_aprendiz.php' => 'Eliminar Aprendiz',
            'eliminar_materia.php' => 'Eliminar Materia',
            'regenerar_codigo.php' => 'Regenerar Códigos'
        ];
        
        echo "<table>";
        echo "<tr><th>Archivo</th><th>Descripción</th><th>Estado</th></tr>";
        foreach ($archivosV2 as $archivo => $descripcion) {
            $existe = file_exists(__DIR__ . '/' . $archivo);
            $estado = $existe ? '<span class="success">✅ Existe</span>' : '<span class="error">❌ Falta</span>';
            echo "<tr><td><code>$archivo</code></td><td>$descripcion</td><td>$estado</td></tr>";
            if (!$existe) {
                $errores[] = "Falta archivo: $archivo";
            } else {
                $exitos[] = "Archivo $archivo existe";
            }
        }
        echo "</table>";
        
        // 2. Verificar archivos includes
        echo "<h2>📚 Archivos de Funciones (includes/)</h2>";
        $archivosIncludes = [
            'includes/sesiones_v2.php' => 'Gestión de Sesiones V2',
            'includes/datos_nuevo.php' => 'Sistema de Datos JSON',
            'includes/funciones_fichas.php' => 'Funciones de Fichas',
            'includes/funciones_asistencia.php' => 'Funciones de Asistencia',
            'includes/funciones_excusas.php' => 'Funciones de Excusas',
            'includes/funciones_horarios.php' => 'Funciones de Horarios',
            'includes/header.php' => 'Header Común',
            'includes/footer.php' => 'Footer Común'
        ];
        
        echo "<table>";
        echo "<tr><th>Archivo</th><th>Descripción</th><th>Estado</th></tr>";
        foreach ($archivosIncludes as $archivo => $descripcion) {
            $existe = file_exists(__DIR__ . '/' . $archivo);
            $estado = $existe ? '<span class="success">✅ Existe</span>' : '<span class="error">❌ Falta</span>';
            echo "<tr><td><code>$archivo</code></td><td>$descripcion</td><td>$estado</td></tr>";
            if (!$existe) {
                $errores[] = "Falta archivo: $archivo";
            }
        }
        echo "</table>";
        
        // 3. Verificar archivos JSON
        echo "<h2>💾 Archivos de Datos (data/)</h2>";
        $archivosJSON = [
            'data/usuarios.json',
            'data/fichas.json',
            'data/materias.json',
            'data/asistencias.json',
            'data/excusas.json',
            'data/horarios.json',
            'data/codigos_invitacion.json',
            'data/sesiones_asistencia.json'
        ];
        
        echo "<table>";
        echo "<tr><th>Archivo</th><th>Estado</th><th>Tamaño</th></tr>";
        foreach ($archivosJSON as $archivo) {
            $ruta = __DIR__ . '/' . $archivo;
            $existe = file_exists($ruta);
            if ($existe) {
                $tamano = filesize($ruta);
                $contenido = json_decode(file_get_contents($ruta), true);
                $items = is_array($contenido) ? count($contenido) : 0;
                $estado = '<span class="success">✅ Existe</span>';
                $info = "$tamano bytes ($items items)";
            } else {
                $estado = '<span class="error">❌ Falta</span>';
                $info = '-';
                $errores[] = "Falta archivo JSON: $archivo";
            }
            echo "<tr><td><code>$archivo</code></td><td>$estado</td><td>$info</td></tr>";
        }
        echo "</table>";
        
        // 4. Verificar directorios
        echo "<h2>📂 Directorios</h2>";
        $directorios = [
            'data/' => 'Datos del sistema',
            'uploads/' => 'Archivos subidos',
            'uploads/excusas/' => 'Archivos de excusas',
            'assets/' => 'Recursos estáticos',
            'assets/css/' => 'Estilos',
            'assets/js/' => 'JavaScript',
            'includes/' => 'Archivos PHP incluidos'
        ];
        
        echo "<table>";
        echo "<tr><th>Directorio</th><th>Descripción</th><th>Estado</th><th>Permisos</th></tr>";
        foreach ($directorios as $dir => $descripcion) {
            $ruta = __DIR__ . '/' . $dir;
            $existe = is_dir($ruta);
            $escribible = $existe ? is_writable($ruta) : false;
            
            $estado = $existe ? '<span class="success">✅ Existe</span>' : '<span class="error">❌ Falta</span>';
            $permisos = $existe ? ($escribible ? '<span class="success">✅ Escribible</span>' : '<span class="warning">⚠️ Solo lectura</span>') : '-';
            
            echo "<tr><td><code>$dir</code></td><td>$descripcion</td><td>$estado</td><td>$permisos</td></tr>";
            
            if (!$existe) {
                $errores[] = "Falta directorio: $dir";
            } elseif (!$escribible && ($dir === 'data/' || $dir === 'uploads/' || $dir === 'uploads/excusas/')) {
                $advertencias[] = "Directorio $dir no tiene permisos de escritura";
            }
        }
        echo "</table>";
        
        // 5. Verificar redirecciones
        echo "<h2>🔄 Archivos de Redirección</h2>";
        $redirecciones = [
            'index.php' => 'index_v2.php',
            'dashboard_aprendiz.php' => 'dashboard_aprendiz_v2.php',
            'dashboard_instructor.php' => 'dashboard_instructor_v2.php'
        ];
        
        echo "<table>";
        echo "<tr><th>Archivo</th><th>Redirige a</th><th>Estado</th></tr>";
        foreach ($redirecciones as $archivo => $destino) {
            $existe = file_exists(__DIR__ . '/' . $archivo);
            if ($existe) {
                $contenido = file_get_contents(__DIR__ . '/' . $archivo);
                $tieneRedirect = strpos($contenido, "Location: $destino") !== false;
                $estado = $tieneRedirect ? '<span class="success">✅ Correcto</span>' : '<span class="error">❌ No redirige</span>';
            } else {
                $estado = '<span class="error">❌ No existe</span>';
            }
            echo "<tr><td><code>$archivo</code></td><td><code>$destino</code></td><td>$estado</td></tr>";
        }
        echo "</table>";
        
        // 6. Resumen
        echo "<h2>📊 Resumen de Verificación</h2>";
        echo "<div class='section'>";
        echo "<p><strong>Total de verificaciones exitosas:</strong> <span class='success'>" . count($exitos) . "</span></p>";
        echo "<p><strong>Total de errores:</strong> <span class='error'>" . count($errores) . "</span></p>";
        echo "<p><strong>Total de advertencias:</strong> <span class='warning'>" . count($advertencias) . "</span></p>";
        echo "</div>";
        
        if (!empty($errores)) {
            echo "<div class='section'>";
            echo "<h3 class='error'>❌ Errores Encontrados:</h3>";
            echo "<ul>";
            foreach ($errores as $error) {
                echo "<li class='error'>$error</li>";
            }
            echo "</ul>";
            echo "</div>";
        }
        
        if (!empty($advertencias)) {
            echo "<div class='section'>";
            echo "<h3 class='warning'>⚠️ Advertencias:</h3>";
            echo "<ul>";
            foreach ($advertencias as $advertencia) {
                echo "<li class='warning'>$advertencia</li>";
            }
            echo "</ul>";
            echo "</div>";
        }
        
        // 7. Acciones recomendadas
        echo "<h2>🎯 Acciones Recomendadas</h2>";
        echo "<div class='section'>";
        
        if (count($errores) > 0) {
            echo "<p class='error'><strong>⚠️ Hay errores que deben corregirse antes de usar el sistema.</strong></p>";
            echo "<p>Ejecuta el instalador para crear los archivos faltantes:</p>";
            echo "<a href='install.php' class='btn'>🔧 Ejecutar Instalador</a>";
        } else {
            echo "<p class='success'><strong>✅ El sistema está completo y listo para usar!</strong></p>";
            echo "<p>Puedes acceder al sistema:</p>";
            echo "<a href='index_v2.php' class='btn'>🚀 Ir al Sistema</a>";
            echo "<a href='test_simple.php' class='btn'>🧪 Probar Sistema</a>";
        }
        
        echo "</div>";
        
        // 8. Flujo de uso
        echo "<h2>📖 Flujo de Uso del Sistema V2</h2>";
        echo "<div class='section'>";
        echo "<h3>Para Instructores:</h3>";
        echo "<ol>";
        echo "<li>Registrarse en el sistema</li>";
        echo "<li>Crear una ficha (se convierte en administrador) o unirse con código</li>";
        echo "<li>Agregar materias a la ficha</li>";
        echo "<li>Crear horario (solo administrador)</li>";
        echo "<li>Iniciar sesión de asistencia cuando comienza la clase</li>";
        echo "<li>Registrar aprendices o esperar que se registren</li>";
        echo "<li>Cerrar sesión cuando termina la clase</li>";
        echo "<li>Revisar excusas de sus materias</li>";
        echo "</ol>";
        
        echo "<h3>Para Aprendices:</h3>";
        echo "<ol>";
        echo "<li>Registrarse en el sistema</li>";
        echo "<li>Unirse a una ficha con código de invitación</li>";
        echo "<li>Ver materias y horario</li>";
        echo "<li>Registrar asistencia cuando el instructor inicia sesión (QR/código/manual)</li>";
        echo "<li>Enviar excusas por materia cuando sea necesario</li>";
        echo "<li>Ver historial de asistencias y excusas</li>";
        echo "</ol>";
        echo "</div>";
        ?>
        
        <div style="text-align: center; margin-top: 30px; padding: 20px; background: #e9ecef; border-radius: 5px;">
            <p><strong>Sistema de Asistencia SENA V2</strong></p>
            <p>Desarrollado con PHP, HTML, CSS y JavaScript</p>
        </div>
    </div>
</body>
</html>

<?php
/**
 * Prueba simple del sistema V2
 */
include_once 'includes/datos_nuevo.php';

echo "<!DOCTYPE html>";
echo "<html lang='es'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<title>Test Sistema V2</title>";
echo "<style>
body { font-family: Arial, sans-serif; max-width: 900px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
.container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
h2 { color: #39A900; }
h3 { color: #2d7a00; border-bottom: 2px solid #39A900; padding-bottom: 10px; }
ul { list-style: none; padding: 0; }
li { padding: 8px; margin: 5px 0; background: #f8f9fa; border-left: 3px solid #39A900; }
.success { color: #28a745; }
.error { color: #dc3545; }
.btn { background: #39A900; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px 5px; }
.btn:hover { background: #2d7a00; }
</style>";
echo "</head>";
echo "<body>";
echo "<div class='container'>";

echo "<h2>🔧 Prueba del Sistema de Asistencia SENA V2</h2>";

// Verificar archivos JSON
echo "<h3>📄 Estado de archivos JSON:</h3>";
$archivos = [
    'usuarios.json',
    'fichas.json',
    'materias.json',
    'asistencias.json',
    'excusas.json',
    'horarios.json',
    'codigos_invitacion.json',
    'sesiones_asistencia.json'
];

echo "<ul>";
foreach ($archivos as $archivo) {
    $ruta = __DIR__ . '/data/' . $archivo;
    $existe = file_exists($ruta);
    $clase = $existe ? 'success' : 'error';
    $icono = $existe ? '✅' : '❌';
    echo "<li class='$clase'>$icono <strong>$archivo:</strong> " . ($existe ? "Existe" : "No existe") . "</li>";
}
echo "</ul>";

// Verificar usuarios
$usuarios = obtenerDatos(__DIR__ . '/data/usuarios.json');
echo "<h3>👥 Usuarios en el sistema:</h3>";
if (empty($usuarios)) {
    echo "<p class='error'>❌ No hay usuarios. Ejecuta <a href='install.php'>install.php</a> para crear usuarios de ejemplo.</p>";
} else {
    echo "<p class='success'>✅ Total de usuarios: " . count($usuarios) . "</p>";
    echo "<h4>👨‍🎓 Aprendices:</h4>";
    echo "<ul>";
    foreach ($usuarios as $usuario) {
        if ($usuario['tipo'] === 'aprendiz') {
            echo "<li><strong>{$usuario['nombre']}</strong> - Doc: {$usuario['documento']} - Pass: {$usuario['password']}</li>";
        }
    }
    echo "</ul>";
    
    echo "<h4>👨‍🏫 Instructores:</h4>";
    echo "<ul>";
    foreach ($usuarios as $usuario) {
        if ($usuario['tipo'] === 'instructor') {
            echo "<li><strong>{$usuario['nombre']}</strong> - Doc: {$usuario['documento']} - Pass: {$usuario['password']}</li>";
        }
    }
    echo "</ul>";
}

// Verificar fichas
$fichas = obtenerDatos(__DIR__ . '/data/fichas.json');
echo "<h3>📚 Fichas en el sistema:</h3>";
if (empty($fichas)) {
    echo "<p>ℹ️ No hay fichas creadas aún. Los instructores deben crear fichas desde el sistema.</p>";
} else {
    echo "<p class='success'>✅ Total de fichas: " . count($fichas) . "</p>";
    echo "<ul>";
    foreach ($fichas as $ficha) {
        echo "<li><strong>{$ficha['numero_ficha']}</strong> - {$ficha['regional']} - Administrador: {$ficha['administrador']}</li>";
    }
    echo "</ul>";
}

// Verificar permisos
echo "<h3>🔐 Permisos de carpetas:</h3>";
echo "<ul>";
$dataWritable = is_writable(__DIR__ . '/data/');
$uploadsWritable = is_writable(__DIR__ . '/uploads/');
echo "<li class='" . ($dataWritable ? 'success' : 'error') . "'>" . ($dataWritable ? '✅' : '❌') . " <strong>data/:</strong> " . ($dataWritable ? "Escribible" : "No escribible") . "</li>";
echo "<li class='" . ($uploadsWritable ? 'success' : 'error') . "'>" . ($uploadsWritable ? '✅' : '❌') . " <strong>uploads/:</strong> " . ($uploadsWritable ? "Escribible" : "No escribible") . "</li>";
echo "</ul>";

// Verificar PHP
echo "<h3>⚙️ Configuración PHP:</h3>";
echo "<ul>";
echo "<li class='success'>✅ <strong>Versión PHP:</strong> " . PHP_VERSION . "</li>";
echo "<li class='success'>✅ <strong>JSON:</strong> " . (extension_loaded('json') ? 'Habilitado' : 'Deshabilitado') . "</li>";
echo "<li class='success'>✅ <strong>Sesiones:</strong> " . (extension_loaded('session') ? 'Habilitado' : 'Deshabilitado') . "</li>";
echo "</ul>";

echo "<hr>";
echo "<h3>🚀 Para usar el sistema:</h3>";
echo "<ol>";
echo "<li>Si no hay usuarios, ejecuta primero <a href='install.php' class='btn'>🔧 Instalador</a></li>";
echo "<li>Ve al login: <a href='index_v2.php' class='btn'>🚀 Ir al Sistema</a></li>";
echo "<li>Usa las credenciales mostradas arriba</li>";
echo "<li><strong>Flujo recomendado:</strong>";
echo "<ul>";
echo "<li>Instructor: Crear ficha → Agregar materias → Iniciar sesión de asistencia</li>";
echo "<li>Aprendiz: Unirse a ficha → Ver materias → Registrar asistencia</li>";
echo "</ul>";
echo "</li>";
echo "</ol>";

echo "</div>";
echo "</body>";
echo "</html>";
?>
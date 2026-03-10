<?php
/**
 * Test Rápido del Sistema V2
 * Verifica que todas las funciones principales estén disponibles
 */

echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <title>Test Sistema V2</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .success { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .test-item { padding: 10px; margin: 5px 0; border-left: 4px solid #39A900; background: #f8f9fa; }
        h1 { color: #39A900; }
        h2 { color: #2d7a00; margin-top: 30px; }
    </style>
</head>
<body>
    <h1>🧪 Test del Sistema V2</h1>";

$errores = [];
$exitos = [];

// Test 1: Incluir sesiones_v2.php
echo "<h2>Test 1: Sistema de Sesiones</h2>";
try {
    include_once 'includes/sesiones_v2.php';
    echo "<div class='test-item'><span class='success'>✅</span> sesiones_v2.php cargado correctamente</div>";
    $exitos[] = "Sesiones V2";
} catch (Exception $e) {
    echo "<div class='test-item'><span class='error'>❌</span> Error: " . $e->getMessage() . "</div>";
    $errores[] = "Sesiones V2: " . $e->getMessage();
}

// Test 2: Verificar funciones de sesión
echo "<h2>Test 2: Funciones de Sesión</h2>";
$funcionesSesion = ['estaLogueado', 'esAprendiz', 'esInstructor', 'obtenerUsuarioActual', 'iniciarSesionV2', 'registrarUsuario'];
foreach ($funcionesSesion as $funcion) {
    if (function_exists($funcion)) {
        echo "<div class='test-item'><span class='success'>✅</span> Función $funcion() existe</div>";
        $exitos[] = "Función $funcion";
    } else {
        echo "<div class='test-item'><span class='error'>❌</span> Función $funcion() NO existe</div>";
        $errores[] = "Función $funcion no encontrada";
    }
}

// Test 3: Incluir funciones_fichas.php
echo "<h2>Test 3: Funciones de Fichas</h2>";
try {
    include_once 'includes/funciones_fichas.php';
    echo "<div class='test-item'><span class='success'>✅</span> funciones_fichas.php cargado correctamente</div>";
    $exitos[] = "Funciones Fichas";
} catch (Exception $e) {
    echo "<div class='test-item'><span class='error'>❌</span> Error: " . $e->getMessage() . "</div>";
    $errores[] = "Funciones Fichas: " . $e->getMessage();
}

// Test 4: Verificar funciones de fichas
echo "<h2>Test 4: Funciones de Gestión de Fichas</h2>";
$funcionesFichas = ['crearFicha', 'unirAprendizAFicha', 'unirInstructorAFicha', 'obtenerFichaPorCodigo', 'obtenerAprendicesDeFicha', 'obtenerMateriasDeFicha', 'obtenerFichasDeInstructor'];
foreach ($funcionesFichas as $funcion) {
    if (function_exists($funcion)) {
        echo "<div class='test-item'><span class='success'>✅</span> Función $funcion() existe</div>";
        $exitos[] = "Función $funcion";
    } else {
        echo "<div class='test-item'><span class='error'>❌</span> Función $funcion() NO existe</div>";
        $errores[] = "Función $funcion no encontrada";
    }
}

// Test 5: Verificar archivos JSON
echo "<h2>Test 5: Archivos de Datos</h2>";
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

foreach ($archivosJSON as $archivo) {
    if (file_exists($archivo)) {
        $contenido = file_get_contents($archivo);
        $json = json_decode($contenido);
        if ($json !== null) {
            echo "<div class='test-item'><span class='success'>✅</span> $archivo existe y es JSON válido</div>";
            $exitos[] = "Archivo $archivo";
        } else {
            echo "<div class='test-item'><span class='error'>❌</span> $archivo existe pero NO es JSON válido</div>";
            $errores[] = "JSON inválido en $archivo";
        }
    } else {
        echo "<div class='test-item'><span class='error'>❌</span> $archivo NO existe</div>";
        $errores[] = "Archivo $archivo no encontrado";
    }
}

// Test 6: Verificar archivos principales V2
echo "<h2>Test 6: Archivos Principales V2</h2>";
$archivosV2 = [
    'index_v2.php',
    'dashboard_aprendiz_v2.php',
    'dashboard_instructor_v2.php',
    'gestionar_ficha.php',
    'agregar_materia.php',
    'mis_materias.php',
    'mis_materias_instructor.php',
    'iniciar_sesion_asistencia.php',
    'registrar_asistencia_aprendiz.php',
    'enviar_excusa.php',
    'mis_excusas.php',
    'gestionar_horario.php',
    'horario_aprendiz.php',
    'horario_instructor.php'
];

foreach ($archivosV2 as $archivo) {
    if (file_exists($archivo)) {
        echo "<div class='test-item'><span class='success'>✅</span> $archivo existe</div>";
        $exitos[] = "Archivo $archivo";
    } else {
        echo "<div class='test-item'><span class='error'>❌</span> $archivo NO existe</div>";
        $errores[] = "Archivo $archivo no encontrado";
    }
}

// Resumen
echo "<h2>📊 Resumen</h2>";
echo "<div style='padding: 20px; background: #f8f9fa; border-radius: 5px;'>";
echo "<p><strong>Tests exitosos:</strong> <span class='success'>" . count($exitos) . "</span></p>";
echo "<p><strong>Tests fallidos:</strong> <span class='error'>" . count($errores) . "</span></p>";

if (count($errores) === 0) {
    echo "<p style='font-size: 20px; color: #28a745;'><strong>✅ ¡Todos los tests pasaron! El sistema está listo.</strong></p>";
    echo "<p><a href='index_v2.php' style='display: inline-block; padding: 10px 20px; background: #39A900; color: white; text-decoration: none; border-radius: 5px; margin-top: 10px;'>🚀 Ir al Sistema</a></p>";
} else {
    echo "<p style='font-size: 20px; color: #dc3545;'><strong>❌ Hay errores que deben corregirse</strong></p>";
    echo "<ul>";
    foreach ($errores as $error) {
        echo "<li style='color: #dc3545;'>$error</li>";
    }
    echo "</ul>";
}
echo "</div>";

echo "</body></html>";
?>

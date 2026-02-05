<?php
/**
 * Archivo de prueba para verificar el login
 */
include_once 'includes/datos.php';

echo "<h2>Datos de prueba cargados:</h2>";

echo "<h3>Aprendices:</h3>";
foreach ($aprendices as $id => $aprendiz) {
    echo "ID: $id - Documento: {$aprendiz['documento']} - Password: {$aprendiz['password']} - Nombre: {$aprendiz['nombre']}<br>";
}

echo "<h3>Instructores:</h3>";
foreach ($instructores as $id => $instructor) {
    echo "ID: $id - Documento: {$instructor['documento']} - Password: {$instructor['password']} - Nombre: {$instructor['nombre']}<br>";
}

// Probar función de login
echo "<h3>Prueba de login:</h3>";
include_once 'includes/sesiones.php';

// Probar con aprendiz
$resultado1 = iniciarSesion('1001234567', 'aprendiz123', 'aprendiz');
echo "Login aprendiz (1001234567, aprendiz123): " . ($resultado1 ? 'ÉXITO' : 'FALLO') . "<br>";

// Probar con instructor
$resultado2 = iniciarSesion('12345678', 'instructor123', 'instructor');
echo "Login instructor (12345678, instructor123): " . ($resultado2 ? 'ÉXITO' : 'FALLO') . "<br>";
?>
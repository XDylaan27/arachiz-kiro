<?php
/**
 * Instalador del Sistema de Asistencia SENA
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalador - Sistema de Asistencia SENA</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            color: #39A900;
            margin-bottom: 30px;
        }
        .step {
            margin: 20px 0;
            padding: 15px;
            border-left: 4px solid #39A900;
            background: #f8f9fa;
        }
        .success {
            color: #28a745;
            font-weight: bold;
        }
        .error {
            color: #dc3545;
            font-weight: bold;
        }
        .btn {
            background: #39A900;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 10px 5px;
        }
        .btn:hover {
            background: #2d7a00;
        }
        .credentials {
            background: #e9ecef;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚀 Instalador del Sistema de Asistencia SENA</h1>
            <p>Configuración automática del sistema</p>
        </div>

        <?php
        $errores = [];
        $exitos = [];

        // Verificar PHP
        if (version_compare(PHP_VERSION, '7.0.0') >= 0) {
            $exitos[] = "✅ PHP " . PHP_VERSION . " (Compatible)";
        } else {
            $errores[] = "❌ PHP " . PHP_VERSION . " (Se requiere 7.0+)";
        }

        // Verificar extensiones
        $extensiones = ['json', 'session'];
        foreach ($extensiones as $ext) {
            if (extension_loaded($ext)) {
                $exitos[] = "✅ Extensión $ext cargada";
            } else {
                $errores[] = "❌ Extensión $ext no encontrada";
            }
        }

        // Crear directorios
        $directorios = [
            __DIR__ . '/data/',
            __DIR__ . '/uploads/',
            __DIR__ . '/uploads/excusas/'
        ];

        foreach ($directorios as $dir) {
            if (!is_dir($dir)) {
                if (mkdir($dir, 0777, true)) {
                    $exitos[] = "✅ Directorio creado: " . basename($dir);
                } else {
                    $errores[] = "❌ No se pudo crear: " . basename($dir);
                }
            } else {
                $exitos[] = "✅ Directorio existe: " . basename($dir);
            }
        }

        // Verificar permisos
        foreach ($directorios as $dir) {
            if (is_writable($dir)) {
                $exitos[] = "✅ Permisos de escritura: " . basename($dir);
            } else {
                $errores[] = "❌ Sin permisos de escritura: " . basename($dir);
            }
        }

        // Crear archivos JSON para el sistema V2
        $archivos_json = [
            __DIR__ . '/data/usuarios.json' => [],
            __DIR__ . '/data/fichas.json' => [],
            __DIR__ . '/data/materias.json' => [],
            __DIR__ . '/data/asistencias.json' => [],
            __DIR__ . '/data/excusas.json' => [],
            __DIR__ . '/data/horarios.json' => [],
            __DIR__ . '/data/codigos_invitacion.json' => [],
            __DIR__ . '/data/sesiones_asistencia.json' => []
        ];

        foreach ($archivos_json as $archivo => $contenido) {
            if (!file_exists($archivo)) {
                if (file_put_contents($archivo, json_encode($contenido, JSON_PRETTY_PRINT))) {
                    $exitos[] = "✅ Archivo creado: " . basename($archivo);
                } else {
                    $errores[] = "❌ No se pudo crear: " . basename($archivo);
                }
            } else {
                $exitos[] = "✅ Archivo existe: " . basename($archivo);
            }
        }
        
        // Crear usuarios de ejemplo si no existen
        $usuariosFile = __DIR__ . '/data/usuarios.json';
        $usuarios = json_decode(file_get_contents($usuariosFile), true);
        
        if (empty($usuarios)) {
            $usuariosEjemplo = [
                [
                    'id' => 'user_' . uniqid(),
                    'documento' => '12345678',
                    'password' => 'instructor123',
                    'nombre' => 'Carlos Rodríguez',
                    'tipo' => 'instructor',
                    'email' => 'carlos.rodriguez@sena.edu.co',
                    'fecha_registro' => date('Y-m-d H:i:s')
                ],
                [
                    'id' => 'user_' . uniqid(),
                    'documento' => '87654321',
                    'password' => 'instructor456',
                    'nombre' => 'María García',
                    'tipo' => 'instructor',
                    'email' => 'maria.garcia@sena.edu.co',
                    'fecha_registro' => date('Y-m-d H:i:s')
                ],
                [
                    'id' => 'user_' . uniqid(),
                    'documento' => '1001234567',
                    'password' => 'aprendiz123',
                    'nombre' => 'Juan Pérez',
                    'tipo' => 'aprendiz',
                    'email' => 'juan.perez@sena.edu.co',
                    'ficha' => null,
                    'fecha_registro' => date('Y-m-d H:i:s')
                ],
                [
                    'id' => 'user_' . uniqid(),
                    'documento' => '1001234568',
                    'password' => 'aprendiz456',
                    'nombre' => 'Ana López',
                    'tipo' => 'aprendiz',
                    'email' => 'ana.lopez@sena.edu.co',
                    'ficha' => null,
                    'fecha_registro' => date('Y-m-d H:i:s')
                ]
            ];
            
            file_put_contents($usuariosFile, json_encode($usuariosEjemplo, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $exitos[] = "✅ Usuarios de ejemplo creados";
        }

        // Mostrar resultados
        if (!empty($exitos)) {
            echo "<div class='step'>";
            echo "<h3>✅ Configuración Exitosa</h3>";
            foreach ($exitos as $exito) {
                echo "<p class='success'>$exito</p>";
            }
            echo "</div>";
        }

        if (!empty($errores)) {
            echo "<div class='step'>";
            echo "<h3>❌ Errores Encontrados</h3>";
            foreach ($errores as $error) {
                echo "<p class='error'>$error</p>";
            }
            echo "</div>";
        }

        if (empty($errores)) {
            echo "<div class='step'>";
            echo "<h3>🎉 ¡Instalación Completada!</h3>";
            echo "<p>El sistema está listo para usar.</p>";
            
            echo "<div class='credentials'>";
            echo "<h4>🔐 Credenciales de Prueba:</h4>";
            echo "<p><strong>Aprendices:</strong></p>";
            echo "<ul>";
            echo "<li>Juan Pérez - Doc: 1001234567 - Pass: aprendiz123</li>";
            echo "<li>Ana López - Doc: 1001234568 - Pass: aprendiz456</li>";
            echo "</ul>";
            echo "<p><strong>Instructores:</strong></p>";
            echo "<ul>";
            echo "<li>Carlos Rodríguez - Doc: 12345678 - Pass: instructor123</li>";
            echo "<li>María García - Doc: 87654321 - Pass: instructor456</li>";
            echo "</ul>";
            echo "</div>";
            
            echo "<a href='index_v2.php' class='btn'>🚀 Ir al Sistema</a>";
            echo "<a href='test_simple.php' class='btn'>🔧 Probar Sistema</a>";
            echo "</div>";
        } else {
            echo "<div class='step'>";
            echo "<h3>⚠️ Acción Requerida</h3>";
            echo "<p>Por favor, corrija los errores antes de continuar.</p>";
            echo "<a href='install.php' class='btn'>🔄 Reintentar</a>";
            echo "</div>";
        }
        ?>

        <div class="step">
            <h3>📋 Próximos Pasos</h3>
            <ol>
                <li>Verificar que el servidor web esté ejecutándose</li>
                <li>Acceder al sistema desde <code>http://localhost/asistencia-sena/</code></li>
                <li>Usar las credenciales de prueba para iniciar sesión</li>
                <li>Explorar las funcionalidades del sistema</li>
            </ol>
        </div>

        <div class="step">
            <h3>🛠️ Soporte</h3>
            <p>Si encuentras problemas:</p>
            <ul>
                <li>Verifica que XAMPP/WAMP esté ejecutándose</li>
                <li>Asegúrate de que PHP esté habilitado</li>
                <li>Revisa los permisos de las carpetas</li>
                <li>Consulta el archivo <code>error.log</code> si se genera</li>
            </ul>
        </div>
    </div>
</body>
</html>
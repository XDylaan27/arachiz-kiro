<?php
/**
 * Datos del sistema - Simulación de base de datos
 * Contiene toda la información de usuarios, fichas, programas, etc.
 */

// Programas de formación
$programas = [
    'ADSI' => [
        'nombre' => 'Análisis y Desarrollo de Sistemas de Información',
        'duracion' => '24 meses',
        'materias' => ['Programación Web', 'Base de Datos', 'Análisis de Sistemas', 'Redes']
    ],
    'MULTIMEDIA' => [
        'nombre' => 'Producción Multimedia',
        'duracion' => '18 meses', 
        'materias' => ['Diseño Gráfico', 'Video Digital', 'Animación', 'Web Design']
    ],
    'REDES' => [
        'nombre' => 'Mantenimiento de Equipos de Cómputo',
        'duracion' => '12 meses',
        'materias' => ['Hardware', 'Redes', 'Sistemas Operativos', 'Soporte Técnico']
    ]
];

// Fichas
$fichas = [
    '2693093' => [
        'codigo' => '2693093',
        'programa' => 'ADSI',
        'jornada' => 'Diurna',
        'instructor' => 'carlos.rodriguez'
    ],
    '2693094' => [
        'codigo' => '2693094', 
        'programa' => 'MULTIMEDIA',
        'jornada' => 'Nocturna',
        'instructor' => 'maria.garcia'
    ],
    '2693095' => [
        'codigo' => '2693095',
        'programa' => 'REDES', 
        'jornada' => 'Diurna',
        'instructor' => 'carlos.rodriguez'
    ]
];

// Instructores
$instructores = [
    'carlos.rodriguez' => [
        'nombre' => 'Carlos Rodríguez',
        'documento' => '12345678',
        'password' => 'instructor123',
        'materias' => ['Programación Web', 'Base de Datos', 'Hardware', 'Redes'],
        'fichas' => ['2693093', '2693095']
    ],
    'maria.garcia' => [
        'nombre' => 'María García',
        'documento' => '87654321', 
        'password' => 'instructor456',
        'materias' => ['Diseño Gráfico', 'Video Digital', 'Animación'],
        'fichas' => ['2693094']
    ]
];

// Aprendices
$aprendices = [
    '1001234567' => [
        'nombre' => 'Juan Pérez',
        'documento' => '1001234567',
        'password' => 'aprendiz123',
        'ficha' => '2693093',
        'programa' => 'ADSI'
    ],
    '1001234568' => [
        'nombre' => 'Ana López',
        'documento' => '1001234568', 
        'password' => 'aprendiz456',
        'ficha' => '2693093',
        'programa' => 'ADSI'
    ],
    '1001234569' => [
        'nombre' => 'Pedro Martínez',
        'documento' => '1001234569',
        'password' => 'aprendiz789',
        'ficha' => '2693094',
        'programa' => 'MULTIMEDIA'
    ],
    '1001234570' => [
        'nombre' => 'Laura Sánchez',
        'documento' => '1001234570',
        'password' => 'aprendiz101',
        'ficha' => '2693095', 
        'programa' => 'REDES'
    ]
];

// Horarios por ficha
$horarios = [
    '2693093' => [
        'lunes' => [
            ['hora' => '07:00-09:00', 'materia' => 'Programación Web'],
            ['hora' => '09:00-11:00', 'materia' => 'Base de Datos'],
            ['hora' => '11:00-13:00', 'materia' => 'Análisis de Sistemas']
        ],
        'martes' => [
            ['hora' => '07:00-09:00', 'materia' => 'Base de Datos'],
            ['hora' => '09:00-11:00', 'materia' => 'Programación Web'],
            ['hora' => '11:00-13:00', 'materia' => 'Redes']
        ],
        'miercoles' => [
            ['hora' => '07:00-09:00', 'materia' => 'Análisis de Sistemas'],
            ['hora' => '09:00-11:00', 'materia' => 'Programación Web'],
            ['hora' => '11:00-13:00', 'materia' => 'Base de Datos']
        ],
        'jueves' => [
            ['hora' => '07:00-09:00', 'materia' => 'Redes'],
            ['hora' => '09:00-11:00', 'materia' => 'Análisis de Sistemas'],
            ['hora' => '11:00-13:00', 'materia' => 'Programación Web']
        ],
        'viernes' => [
            ['hora' => '07:00-09:00', 'materia' => 'Base de Datos'],
            ['hora' => '09:00-11:00', 'materia' => 'Redes'],
            ['hora' => '11:00-13:00', 'materia' => 'Análisis de Sistemas']
        ]
    ]
];

// Función para obtener datos de archivo
function obtenerDatos($archivo) {
    if (file_exists($archivo)) {
        return json_decode(file_get_contents($archivo), true);
    }
    return [];
}

// Función para guardar datos en archivo
function guardarDatos($archivo, $datos) {
    return file_put_contents($archivo, json_encode($datos, JSON_PRETTY_PRINT));
}

// Función para inicializar archivos de datos si no existen
function inicializarDatos() {
    $dataDir = __DIR__ . '/../data/';
    if (!is_dir($dataDir)) {
        mkdir($dataDir, 0777, true);
    }
    
    // Inicializar archivo de asistencias si no existe
    $asistenciasFile = $dataDir . 'asistencias.json';
    if (!file_exists($asistenciasFile)) {
        guardarDatos($asistenciasFile, []);
    }
    
    // Inicializar archivo de excusas si no existe  
    $excusasFile = $dataDir . 'excusas.json';
    if (!file_exists($excusasFile)) {
        guardarDatos($excusasFile, []);
    }
}

// Inicializar datos al cargar el archivo
inicializarDatos();
?>
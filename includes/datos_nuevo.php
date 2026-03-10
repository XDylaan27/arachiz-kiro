<?php
/**
 * Nueva estructura de datos del sistema
 * Sistema mejorado con fichas, materias y códigos de invitación
 */

// Prevenir inclusión múltiple
if (defined('DATOS_CARGADOS')) {
    return;
}
define('DATOS_CARGADOS', true);

/**
 * ESTRUCTURA DE FICHAS
 * Cada ficha tiene:
 * - Administrador (instructor creador)
 * - Código de invitación para aprendices
 * - Información básica
 * - Materias con instructores asignados
 */

/**
 * ESTRUCTURA DE MATERIAS
 * Cada materia tiene:
 * - Nombre
 * - Instructor asignado
 * - Tipo (técnica/transversal)
 * - Ficha a la que pertenece
 */

/**
 * ESTRUCTURA DE USUARIOS
 * - Aprendices: pueden estar en UNA ficha
 * - Instructores: pueden dictar en MÚLTIPLES fichas
 * - Administrador de ficha: instructor que creó la ficha
 */

// Función para obtener datos de archivo JSON
function obtenerDatos($archivo) {
    if (file_exists($archivo)) {
        $contenido = file_get_contents($archivo);
        $datos = json_decode($contenido, true);
        return $datos ? $datos : [];
    }
    return [];
}

// Función para guardar datos en archivo JSON
function guardarDatos($archivo, $datos) {
    $json = json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents($archivo, $json);
}

// Función para generar código único
function generarCodigo($longitud = 8) {
    return strtoupper(substr(md5(uniqid(rand(), true)), 0, $longitud));
}

// Función para inicializar archivos de datos
function inicializarDatos() {
    $dataDir = __DIR__ . '/../data/';
    if (!is_dir($dataDir)) {
        mkdir($dataDir, 0777, true);
    }
    
    $archivos = [
        'usuarios.json' => [],
        'fichas.json' => [],
        'materias.json' => [],
        'asistencias.json' => [],
        'excusas.json' => [],
        'horarios.json' => [],
        'codigos_invitacion.json' => []
    ];
    
    foreach ($archivos as $archivo => $contenidoInicial) {
        $ruta = $dataDir . $archivo;
        if (!file_exists($ruta)) {
            guardarDatos($ruta, $contenidoInicial);
        }
    }
}

// Función para obtener usuario por documento
function obtenerUsuarioPorDocumento($documento) {
    $usuarios = obtenerDatos(__DIR__ . '/../data/usuarios.json');
    foreach ($usuarios as $usuario) {
        if ($usuario['documento'] === $documento) {
            return $usuario;
        }
    }
    return null;
}

// Función para obtener ficha por código
function obtenerFichaPorCodigo($codigo) {
    $fichas = obtenerDatos(__DIR__ . '/../data/fichas.json');
    foreach ($fichas as $ficha) {
        if ($ficha['codigo'] === $codigo) {
            return $ficha;
        }
    }
    return null;
}

// Función para obtener materias de una ficha
function obtenerMateriasDeFicha($codigoFicha) {
    $materias = obtenerDatos(__DIR__ . '/../data/materias.json');
    $materiasFicha = [];
    foreach ($materias as $materia) {
        // Soportar ambos nombres de campo por compatibilidad
        $materiaCodigoFicha = $materia['codigo_ficha'] ?? $materia['ficha'] ?? '';
        if ($materiaCodigoFicha === $codigoFicha) {
            $materiasFicha[] = $materia;
        }
    }
    return $materiasFicha;
}

// Función para verificar si un usuario es administrador de una ficha
function esAdministradorDeFicha($documentoUsuario, $codigoFicha) {
    $ficha = obtenerFichaPorCodigo($codigoFicha);
    if ($ficha) {
        return $ficha['administrador'] === $documentoUsuario;
    }
    return false;
}

// Función para obtener fichas donde un instructor dicta
function obtenerFichasDeInstructor($documentoInstructor) {
    $materias = obtenerDatos(__DIR__ . '/../data/materias.json');
    $fichas = obtenerDatos(__DIR__ . '/../data/fichas.json');
    $codigosFichas = [];
    
    // Buscar materias del instructor
    foreach ($materias as $materia) {
        $materiaInstructor = $materia['documento_instructor'] ?? $materia['instructor'] ?? '';
        $materiaCodigoFicha = $materia['codigo_ficha'] ?? $materia['ficha'] ?? '';
        
        if ($materiaInstructor === $documentoInstructor) {
            if (!in_array($materiaCodigoFicha, $codigosFichas)) {
                $codigosFichas[] = $materiaCodigoFicha;
            }
        }
    }
    
    // Agregar fichas donde es administrador
    foreach ($fichas as $ficha) {
        if ($ficha['administrador'] === $documentoInstructor) {
            if (!in_array($ficha['codigo'], $codigosFichas)) {
                $codigosFichas[] = $ficha['codigo'];
            }
        }
    }
    
    return $codigosFichas;
}

// Función para crear datos de ejemplo (solo para desarrollo)
function crearDatosEjemplo() {
    $dataDir = __DIR__ . '/../data/';
    
    // Crear usuarios de ejemplo
    $usuarios = [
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
            'documento' => '1001234567',
            'password' => 'aprendiz123',
            'nombre' => 'Juan Pérez',
            'tipo' => 'aprendiz',
            'email' => 'juan.perez@sena.edu.co',
            'ficha' => null,
            'fecha_registro' => date('Y-m-d H:i:s')
        ]
    ];
    
    guardarDatos($dataDir . 'usuarios.json', $usuarios);
    
    return true;
}

// Inicializar datos al cargar el archivo
inicializarDatos();

// Verificar si existen usuarios, si no, crear datos de ejemplo
$usuarios = obtenerDatos(__DIR__ . '/../data/usuarios.json');
if (empty($usuarios)) {
    crearDatosEjemplo();
}
?>
<?php
/**
 * Funciones para gestión de asistencia
 */

include_once __DIR__ . '/datos_nuevo.php';

/**
 * Crear sesión de asistencia
 */
function crearSesionAsistencia($datos) {
    $sesiones = obtenerDatos(__DIR__ . '/../data/sesiones_asistencia.json');
    
    $nuevaSesion = [
        'id' => 'sesion_' . uniqid(),
        'materia_id' => $datos['materia_id'],
        'materia_nombre' => $datos['materia_nombre'],
        'instructor' => $datos['instructor'],
        'ficha' => $datos['ficha'],
        'fecha' => date('Y-m-d'),
        'hora_inicio' => date('H:i:s'),
        'hora_fin' => null,
        'codigo_qr' => generarCodigo(8),
        'codigo_manual' => generarCodigoNumerico(6),
        'estado' => 'activa', // activa, cerrada
        'registros' => []
    ];
    
    $sesiones[] = $nuevaSesion;
    guardarDatos(__DIR__ . '/../data/sesiones_asistencia.json', $sesiones);
    
    return $nuevaSesion;
}

/**
 * Generar código numérico
 */
function generarCodigoNumerico($longitud = 6) {
    $codigo = '';
    for ($i = 0; $i < $longitud; $i++) {
        $codigo .= rand(0, 9);
    }
    return $codigo;
}

/**
 * Obtener sesión activa de una materia
 */
function obtenerSesionActiva($materiaId) {
    $sesiones = obtenerDatos(__DIR__ . '/../data/sesiones_asistencia.json');
    
    foreach ($sesiones as $sesion) {
        if ($sesion['materia_id'] === $materiaId && 
            $sesion['estado'] === 'activa' && 
            $sesion['fecha'] === date('Y-m-d')) {
            return $sesion;
        }
    }
    
    return null;
}

/**
 * Registrar asistencia en sesión
 */
function registrarAsistenciaEnSesion($sesionId, $documentoAprendiz, $metodo, $datosAdicionales = []) {
    $sesiones = obtenerDatos(__DIR__ . '/../data/sesiones_asistencia.json');
    $asistencias = obtenerDatos(__DIR__ . '/../data/asistencias.json');
    
    $sesionEncontrada = null;
    $indice = -1;
    
    foreach ($sesiones as $i => $sesion) {
        if ($sesion['id'] === $sesionId) {
            $sesionEncontrada = $sesion;
            $indice = $i;
            break;
        }
    }
    
    if (!$sesionEncontrada) {
        return ['exito' => false, 'mensaje' => 'Sesión no encontrada'];
    }
    
    if ($sesionEncontrada['estado'] !== 'activa') {
        return ['exito' => false, 'mensaje' => 'La sesión ya está cerrada'];
    }
    
    // Verificar si ya está registrado
    foreach ($sesionEncontrada['registros'] as $registro) {
        if ($registro['documento'] === $documentoAprendiz) {
            return ['exito' => false, 'mensaje' => 'Ya registraste tu asistencia en esta sesión'];
        }
    }
    
    // Obtener datos del aprendiz
    $aprendiz = obtenerUsuarioPorDocumento($documentoAprendiz);
    if (!$aprendiz) {
        return ['exito' => false, 'mensaje' => 'Aprendiz no encontrado'];
    }
    
    // Crear registro
    $registro = [
        'documento' => $documentoAprendiz,
        'nombre' => $aprendiz['nombre'],
        'hora_registro' => date('H:i:s'),
        'metodo' => $metodo
    ];
    
    // Agregar a la sesión
    $sesiones[$indice]['registros'][] = $registro;
    guardarDatos(__DIR__ . '/../data/sesiones_asistencia.json', $sesiones);
    
    // Guardar en asistencias generales
    $nuevaAsistencia = [
        'id' => 'asist_' . uniqid(),
        'sesion_id' => $sesionId,
        'documento' => $documentoAprendiz,
        'nombre' => $aprendiz['nombre'],
        'ficha' => $sesionEncontrada['ficha'],
        'materia_id' => $sesionEncontrada['materia_id'],
        'materia_nombre' => $sesionEncontrada['materia_nombre'],
        'instructor' => $sesionEncontrada['instructor'],
        'fecha' => $sesionEncontrada['fecha'],
        'hora' => date('H:i:s'),
        'metodo' => $metodo,
        'estado' => 'presente'
    ];
    
    $asistencias[] = $nuevaAsistencia;
    guardarDatos(__DIR__ . '/../data/asistencias.json', $asistencias);
    
    return ['exito' => true, 'mensaje' => 'Asistencia registrada exitosamente', 'registro' => $registro];
}

/**
 * Cerrar sesión de asistencia
 */
function cerrarSesionAsistencia($sesionId, $documentoInstructor) {
    $sesiones = obtenerDatos(__DIR__ . '/../data/sesiones_asistencia.json');
    
    foreach ($sesiones as &$sesion) {
        if ($sesion['id'] === $sesionId && $sesion['instructor'] === $documentoInstructor) {
            if ($sesion['estado'] === 'cerrada') {
                return ['exito' => false, 'mensaje' => 'La sesión ya está cerrada'];
            }
            
            $sesion['estado'] = 'cerrada';
            $sesion['hora_fin'] = date('H:i:s');
            
            guardarDatos(__DIR__ . '/../data/sesiones_asistencia.json', $sesiones);
            
            return ['exito' => true, 'mensaje' => 'Sesión cerrada exitosamente', 'sesion' => $sesion];
        }
    }
    
    return ['exito' => false, 'mensaje' => 'Sesión no encontrada o no tienes permisos'];
}

/**
 * Verificar código de sesión
 */
function verificarCodigoSesion($codigo, $tipo = 'manual') {
    $sesiones = obtenerDatos(__DIR__ . '/../data/sesiones_asistencia.json');
    
    foreach ($sesiones as $sesion) {
        if ($sesion['estado'] === 'activa' && $sesion['fecha'] === date('Y-m-d')) {
            if ($tipo === 'manual' && $sesion['codigo_manual'] === $codigo) {
                return ['exito' => true, 'sesion' => $sesion];
            } else if ($tipo === 'qr' && $sesion['codigo_qr'] === $codigo) {
                return ['exito' => true, 'sesion' => $sesion];
            }
        }
    }
    
    return ['exito' => false, 'mensaje' => 'Código inválido o sesión no activa'];
}

/**
 * Obtener asistencias de una materia
 */
function obtenerAsistenciasDeMateria($materiaId) {
    $asistencias = obtenerDatos(__DIR__ . '/../data/asistencias.json');
    
    return array_filter($asistencias, function($asistencia) use ($materiaId) {
        return $asistencia['materia_id'] === $materiaId;
    });
}

/**
 * Obtener asistencias de un aprendiz en una materia
 */
function obtenerAsistenciasAprendizMateria($documentoAprendiz, $materiaId) {
    $asistencias = obtenerDatos(__DIR__ . '/../data/asistencias.json');
    
    return array_filter($asistencias, function($asistencia) use ($documentoAprendiz, $materiaId) {
        return $asistencia['documento'] === $documentoAprendiz && 
               $asistencia['materia_id'] === $materiaId;
    });
}

/**
 * Inicializar archivo de sesiones
 */
function inicializarSesionesAsistencia() {
    $archivo = __DIR__ . '/../data/sesiones_asistencia.json';
    if (!file_exists($archivo)) {
        guardarDatos($archivo, []);
    }
}

// Inicializar al cargar
inicializarSesionesAsistencia();
?>
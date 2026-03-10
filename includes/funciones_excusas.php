<?php
/**
 * Funciones para gestión de excusas
 */

include_once __DIR__ . '/datos_nuevo.php';

/**
 * Enviar excusa
 */
function enviarExcusa($datos) {
    $excusas = obtenerDatos(__DIR__ . '/../data/excusas.json');
    
    // Manejar archivo adjunto
    $archivoNombre = '';
    if (isset($datos['archivo']) && $datos['archivo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../uploads/excusas/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $extension = pathinfo($datos['archivo']['name'], PATHINFO_EXTENSION);
        $archivoNombre = uniqid() . '_' . time() . '.' . $extension;
        $rutaArchivo = $uploadDir . $archivoNombre;
        
        if (!move_uploaded_file($datos['archivo']['tmp_name'], $rutaArchivo)) {
            $archivoNombre = '';
        }
    }
    
    $nuevaExcusa = [
        'id' => 'excusa_' . uniqid(),
        'materia_id' => $datos['materia_id'],
        'materia_nombre' => $datos['materia_nombre'],
        'instructor' => $datos['instructor'],
        'documento_aprendiz' => $datos['documento_aprendiz'],
        'nombre_aprendiz' => $datos['nombre_aprendiz'],
        'ficha' => $datos['ficha'],
        'fechas_falta' => $datos['fechas_falta'], // Array de fechas
        'motivo' => $datos['motivo'],
        'archivo' => $archivoNombre,
        'fecha_envio' => date('Y-m-d H:i:s'),
        'estado' => 'pendiente', // pendiente, aprobada, rechazada
        'respuesta_instructor' => '',
        'fecha_respuesta' => null
    ];
    
    $excusas[] = $nuevaExcusa;
    guardarDatos(__DIR__ . '/../data/excusas.json', $excusas);
    
    return ['exito' => true, 'mensaje' => 'Excusa enviada exitosamente', 'excusa' => $nuevaExcusa];
}

/**
 * Responder excusa (instructor)
 */
function responderExcusa($excusaId, $estado, $respuesta, $documentoInstructor) {
    $excusas = obtenerDatos(__DIR__ . '/../data/excusas.json');
    
    foreach ($excusas as &$excusa) {
        if ($excusa['id'] === $excusaId && $excusa['instructor'] === $documentoInstructor) {
            if ($excusa['estado'] !== 'pendiente') {
                return ['exito' => false, 'mensaje' => 'Esta excusa ya fue respondida'];
            }
            
            $excusa['estado'] = $estado;
            $excusa['respuesta_instructor'] = $respuesta;
            $excusa['fecha_respuesta'] = date('Y-m-d H:i:s');
            
            guardarDatos(__DIR__ . '/../data/excusas.json', $excusas);
            
            return ['exito' => true, 'mensaje' => 'Respuesta enviada exitosamente', 'excusa' => $excusa];
        }
    }
    
    return ['exito' => false, 'mensaje' => 'Excusa no encontrada o no tienes permisos'];
}

/**
 * Obtener excusas de un aprendiz
 */
function obtenerExcusasAprendiz($documentoAprendiz, $materiaId = null) {
    $excusas = obtenerDatos(__DIR__ . '/../data/excusas.json');
    
    return array_filter($excusas, function($excusa) use ($documentoAprendiz, $materiaId) {
        $coincide = $excusa['documento_aprendiz'] === $documentoAprendiz;
        if ($materiaId) {
            $coincide = $coincide && $excusa['materia_id'] === $materiaId;
        }
        return $coincide;
    });
}

/**
 * Obtener excusas de una materia (instructor)
 */
function obtenerExcusasMateria($materiaId) {
    $excusas = obtenerDatos(__DIR__ . '/../data/excusas.json');
    
    return array_filter($excusas, function($excusa) use ($materiaId) {
        return $excusa['materia_id'] === $materiaId;
    });
}

/**
 * Obtener excusas pendientes de un instructor
 */
function obtenerExcusasPendientesInstructor($documentoInstructor) {
    $excusas = obtenerDatos(__DIR__ . '/../data/excusas.json');
    
    return array_filter($excusas, function($excusa) use ($documentoInstructor) {
        return $excusa['instructor'] === $documentoInstructor && 
               $excusa['estado'] === 'pendiente';
    });
}
?>
<?php
/**
 * Funciones para gestión de fichas
 */

include_once __DIR__ . '/datos_nuevo.php';

/**
 * Crear una nueva ficha
 */
function crearFicha($datos) {
    $fichas = obtenerDatos(__DIR__ . '/../data/fichas.json');
    
    $nuevaFicha = [
        'id' => 'ficha_' . uniqid(),
        'codigo' => $datos['codigo'],
        'numero_ficha' => $datos['numero_ficha'],
        'lugar' => $datos['lugar'],
        'regional' => $datos['regional'],
        'centro' => $datos['centro'],
        'nivel' => $datos['nivel'], // tecnico o tecnologo
        'duracion' => $datos['duracion'],
        'jornada' => $datos['jornada'], // diurna o tarde
        'administrador' => $datos['administrador'], // documento del instructor creador
        'codigo_invitacion_aprendiz' => generarCodigo(8),
        'codigo_invitacion_instructor' => generarCodigo(8),
        'fecha_creacion' => date('Y-m-d H:i:s'),
        'estado' => 'activa'
    ];
    
    $fichas[] = $nuevaFicha;
    guardarDatos(__DIR__ . '/../data/fichas.json', $fichas);
    
    return $nuevaFicha;
}

/**
 * Unir aprendiz a una ficha
 */
function unirAprendizAFicha($documentoAprendiz, $codigoInvitacion) {
    $fichas = obtenerDatos(__DIR__ . '/../data/fichas.json');
    $usuarios = obtenerDatos(__DIR__ . '/../data/usuarios.json');
    
    // Buscar ficha con el código de invitación
    $fichaEncontrada = null;
    foreach ($fichas as $ficha) {
        if ($ficha['codigo_invitacion_aprendiz'] === $codigoInvitacion) {
            $fichaEncontrada = $ficha;
            break;
        }
    }
    
    if (!$fichaEncontrada) {
        return ['exito' => false, 'mensaje' => 'Código de invitación inválido'];
    }
    
    // Actualizar usuario
    foreach ($usuarios as &$usuario) {
        if ($usuario['documento'] === $documentoAprendiz) {
            if ($usuario['ficha'] !== null) {
                return ['exito' => false, 'mensaje' => 'Ya estás en una ficha'];
            }
            $usuario['ficha'] = $fichaEncontrada['codigo'];
            break;
        }
    }
    
    guardarDatos(__DIR__ . '/../data/usuarios.json', $usuarios);
    
    return ['exito' => true, 'mensaje' => 'Te has unido a la ficha exitosamente', 'ficha' => $fichaEncontrada];
}

/**
 * Unir instructor a una ficha
 */
function unirInstructorAFicha($documentoInstructor, $codigoInvitacion) {
    $fichas = obtenerDatos(__DIR__ . '/../data/fichas.json');
    
    // Buscar ficha con el código de invitación
    $fichaEncontrada = null;
    foreach ($fichas as $ficha) {
        if ($ficha['codigo_invitacion_instructor'] === $codigoInvitacion) {
            $fichaEncontrada = $ficha;
            break;
        }
    }
    
    if (!$fichaEncontrada) {
        return ['exito' => false, 'mensaje' => 'Código de invitación inválido'];
    }
    
    return ['exito' => true, 'mensaje' => 'Código válido. Ahora puedes agregar materias a esta ficha', 'ficha' => $fichaEncontrada];
}

/**
 * Agregar materia a una ficha
 */
function agregarMateria($datos) {
    $materias = obtenerDatos(__DIR__ . '/../data/materias.json');
    
    // Normalizar nombres de campos (aceptar ambos formatos)
    $codigoFicha = $datos['codigo_ficha'] ?? $datos['ficha'] ?? '';
    $documentoInstructor = $datos['documento_instructor'] ?? $datos['instructor'] ?? '';
    
    // Verificar que no exista la misma materia con el mismo instructor en la misma ficha
    foreach ($materias as $materia) {
        $materiaCodigoFicha = $materia['codigo_ficha'] ?? $materia['ficha'] ?? '';
        $materiaDocInstructor = $materia['documento_instructor'] ?? $materia['instructor'] ?? '';
        
        if ($materiaCodigoFicha === $codigoFicha && 
            $materia['nombre'] === $datos['nombre'] && 
            $materiaDocInstructor === $documentoInstructor) {
            return ['exito' => false, 'mensaje' => 'Esta materia ya existe en la ficha'];
        }
    }
    
    $nuevaMateria = [
        'id' => 'materia_' . uniqid(),
        'nombre' => $datos['nombre'],
        'documento_instructor' => $documentoInstructor,
        'instructor' => $documentoInstructor, // Mantener ambos por compatibilidad
        'nombre_instructor' => $datos['nombre_instructor'],
        'tipo' => $datos['tipo'], // tecnica o transversal
        'codigo_ficha' => $codigoFicha,
        'ficha' => $codigoFicha, // Mantener ambos por compatibilidad
        'fecha_creacion' => date('Y-m-d H:i:s'),
        'estado' => 'activa'
    ];
    
    $materias[] = $nuevaMateria;
    guardarDatos(__DIR__ . '/../data/materias.json', $materias);
    
    return ['exito' => true, 'mensaje' => 'Materia agregada exitosamente', 'materia' => $nuevaMateria];
}

/**
 * Obtener aprendices de una ficha
 */
function obtenerAprendicesDeFicha($codigoFicha) {
    $usuarios = obtenerDatos(__DIR__ . '/../data/usuarios.json');
    $aprendices = [];
    
    foreach ($usuarios as $usuario) {
        if ($usuario['tipo'] === 'aprendiz' && isset($usuario['ficha']) && $usuario['ficha'] === $codigoFicha) {
            $aprendices[] = $usuario;
        }
    }
    
    return $aprendices;
}

/**
 * Obtener instructores de una ficha
 */
function obtenerInstructoresDeFicha($codigoFicha) {
    $materias = obtenerMateriasDeFicha($codigoFicha);
    $instructores = [];
    $documentosUnicos = [];
    
    foreach ($materias as $materia) {
        $docInstructor = $materia['documento_instructor'] ?? $materia['instructor'] ?? '';
        if ($docInstructor && !in_array($docInstructor, $documentosUnicos)) {
            $documentosUnicos[] = $docInstructor;
            $usuario = obtenerUsuarioPorDocumento($docInstructor);
            if ($usuario) {
                $instructores[] = $usuario;
            }
        }
    }
    
    return $instructores;
}

/**
 * Eliminar aprendiz de una ficha (solo administrador)
 */
function eliminarAprendizDeFicha($documentoAprendiz, $codigoFicha, $documentoAdmin) {
    if (!esAdministradorDeFicha($documentoAdmin, $codigoFicha)) {
        return ['exito' => false, 'mensaje' => 'No tienes permisos para realizar esta acción'];
    }
    
    $usuarios = obtenerDatos(__DIR__ . '/../data/usuarios.json');
    
    foreach ($usuarios as &$usuario) {
        if ($usuario['documento'] === $documentoAprendiz && $usuario['ficha'] === $codigoFicha) {
            $usuario['ficha'] = null;
            guardarDatos(__DIR__ . '/../data/usuarios.json', $usuarios);
            return ['exito' => true, 'mensaje' => 'Aprendiz eliminado de la ficha'];
        }
    }
    
    return ['exito' => false, 'mensaje' => 'Aprendiz no encontrado'];
}

/**
 * Eliminar materia de una ficha (solo administrador)
 */
function eliminarMateria($idMateria, $codigoFicha, $documentoAdmin) {
    if (!esAdministradorDeFicha($documentoAdmin, $codigoFicha)) {
        return ['exito' => false, 'mensaje' => 'No tienes permisos para realizar esta acción'];
    }
    
    $materias = obtenerDatos(__DIR__ . '/../data/materias.json');
    $nuevasMaterias = [];
    
    foreach ($materias as $materia) {
        if ($materia['id'] !== $idMateria) {
            $nuevasMaterias[] = $materia;
        }
    }
    
    guardarDatos(__DIR__ . '/../data/materias.json', $nuevasMaterias);
    
    return ['exito' => true, 'mensaje' => 'Materia eliminada exitosamente'];
}

/**
 * Regenerar código de invitación
 */
function regenerarCodigoInvitacion($codigoFicha, $tipo, $documentoAdmin) {
    if (!esAdministradorDeFicha($documentoAdmin, $codigoFicha)) {
        return ['exito' => false, 'mensaje' => 'No tienes permisos para realizar esta acción'];
    }
    
    $fichas = obtenerDatos(__DIR__ . '/../data/fichas.json');
    
    foreach ($fichas as &$ficha) {
        if ($ficha['codigo'] === $codigoFicha) {
            if ($tipo === 'aprendiz') {
                $ficha['codigo_invitacion_aprendiz'] = generarCodigo(8);
            } else {
                $ficha['codigo_invitacion_instructor'] = generarCodigo(8);
            }
            guardarDatos(__DIR__ . '/../data/fichas.json', $fichas);
            return ['exito' => true, 'mensaje' => 'Código regenerado exitosamente', 'ficha' => $ficha];
        }
    }
    
    return ['exito' => false, 'mensaje' => 'Ficha no encontrada'];
}

/**
 * Editar información de una ficha (solo administrador)
 */
function editarFicha($codigoFicha, $datos, $documentoAdmin) {
    if (!esAdministradorDeFicha($documentoAdmin, $codigoFicha)) {
        return ['exito' => false, 'mensaje' => 'No tienes permisos para editar esta ficha'];
    }
    
    $fichas = obtenerDatos(__DIR__ . '/../data/fichas.json');
    
    foreach ($fichas as &$ficha) {
        if ($ficha['codigo'] === $codigoFicha) {
            // Actualizar solo los campos permitidos
            $ficha['numero_ficha'] = $datos['numero_ficha'];
            $ficha['regional'] = $datos['regional'];
            $ficha['centro'] = $datos['centro'];
            $ficha['nivel'] = $datos['nivel'];
            $ficha['jornada'] = $datos['jornada'];
            $ficha['duracion'] = $datos['duracion'] ?? '';
            
            guardarDatos(__DIR__ . '/../data/fichas.json', $fichas);
            return ['exito' => true, 'mensaje' => 'Ficha actualizada exitosamente', 'ficha' => $ficha];
        }
    }
    
    return ['exito' => false, 'mensaje' => 'Ficha no encontrada'];
}
?>

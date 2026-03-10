<?php
/**
 * Funciones para gestión de horarios
 */

include_once __DIR__ . '/datos_nuevo.php';

/**
 * Guardar horario de una ficha
 */
function guardarHorario($codigoFicha, $horario, $documentoAdmin) {
    if (!esAdministradorDeFicha($documentoAdmin, $codigoFicha)) {
        return ['exito' => false, 'mensaje' => 'No tienes permisos para editar el horario'];
    }
    
    // Validar que el horario sea un array válido
    if (!is_array($horario) || empty($horario)) {
        return ['exito' => false, 'mensaje' => 'El horario no es válido'];
    }
    
    // Validar que no haya más de 2 clases por día
    $clasesPorDia = [];
    foreach ($horario as $clase) {
        // Verificar que la clase tenga los campos necesarios
        if (!isset($clase['dia']) || !isset($clase['hora_inicio'])) {
            continue; // Saltar clases inválidas
        }
        
        $dia = $clase['dia'];
        if (!isset($clasesPorDia[$dia])) {
            $clasesPorDia[$dia] = 0;
        }
        $clasesPorDia[$dia]++;
        
        if ($clasesPorDia[$dia] > 2) {
            return ['exito' => false, 'mensaje' => 'No puedes agregar más de 2 clases en el mismo día (' . ucfirst($dia) . ')'];
        }
    }
    
    // Validar que no haya conflictos de horario (misma hora en el mismo día)
    foreach ($horario as $i => $clase1) {
        if (!isset($clase1['dia']) || !isset($clase1['hora_inicio'])) {
            continue;
        }
        
        foreach ($horario as $j => $clase2) {
            if (!isset($clase2['dia']) || !isset($clase2['hora_inicio'])) {
                continue;
            }
            
            if ($i !== $j && $clase1['dia'] === $clase2['dia']) {
                if ($clase1['hora_inicio'] === $clase2['hora_inicio']) {
                    return ['exito' => false, 'mensaje' => 'Hay un conflicto de horario: dos clases a la misma hora el ' . ucfirst($clase1['dia'])];
                }
            }
        }
    }
    
    $horarios = obtenerDatos(__DIR__ . '/../data/horarios.json');
    
    // Buscar si ya existe horario para esta ficha
    $encontrado = false;
    foreach ($horarios as &$h) {
        if ($h['ficha'] === $codigoFicha) {
            $h['horario'] = $horario;
            $h['fecha_actualizacion'] = date('Y-m-d H:i:s');
            $encontrado = true;
            break;
        }
    }
    
    if (!$encontrado) {
        $horarios[] = [
            'ficha' => $codigoFicha,
            'horario' => $horario,
            'fecha_creacion' => date('Y-m-d H:i:s'),
            'fecha_actualizacion' => date('Y-m-d H:i:s')
        ];
    }
    
    guardarDatos(__DIR__ . '/../data/horarios.json', $horarios);
    
    return ['exito' => true, 'mensaje' => 'Horario guardado exitosamente'];
}

/**
 * Obtener horario de una ficha
 */
function obtenerHorarioFicha($codigoFicha) {
    $horarios = obtenerDatos(__DIR__ . '/../data/horarios.json');
    
    foreach ($horarios as $h) {
        if ($h['ficha'] === $codigoFicha) {
            return $h['horario'];
        }
    }
    
    return [];
}

/**
 * Obtener horario del instructor (sus materias)
 */
function obtenerHorarioInstructor($documentoInstructor) {
    $horarios = obtenerDatos(__DIR__ . '/../data/horarios.json');
    $materias = obtenerDatos(__DIR__ . '/../data/materias.json');
    
    // Obtener materias del instructor (compatible con ambos nombres de campo)
    $materiasInstructor = array_filter($materias, function($m) use ($documentoInstructor) {
        $docInstructor = $m['documento_instructor'] ?? $m['instructor'] ?? '';
        return $docInstructor === $documentoInstructor;
    });
    
    $horarioInstructor = [];
    
    foreach ($materiasInstructor as $materia) {
        $codigoFicha = $materia['codigo_ficha'] ?? $materia['ficha'] ?? '';
        $horarioFicha = obtenerHorarioFicha($codigoFicha);
        
        if (!empty($horarioFicha)) {
            foreach ($horarioFicha as $dia => $clases) {
                foreach ($clases as $clase) {
                    if ($clase['materia_id'] === $materia['id']) {
                        if (!isset($horarioInstructor[$dia])) {
                            $horarioInstructor[$dia] = [];
                        }
                        $horarioInstructor[$dia][] = [
                            'hora' => $clase['hora'],
                            'materia' => $materia['nombre'],
                            'materia_id' => $materia['id'],
                            'ficha' => $materia['ficha']
                        ];
                    }
                }
            }
        }
    }
    
    return $horarioInstructor;
}

/**
 * Días de la semana
 */
function obtenerDiasSemana() {
    return [
        'lunes' => 'Lunes',
        'martes' => 'Martes',
        'miercoles' => 'Miércoles',
        'jueves' => 'Jueves',
        'viernes' => 'Viernes'
    ];
}

/**
 * Franjas horarias según jornada
 */
function obtenerFranjasHorarias($jornada) {
    if ($jornada === 'diurna') {
        return [
            '06:00-08:45',
            '09:15-12:00'
        ];
    } else { // tarde
        return [
            '12:00-14:45',
            '15:15-18:00'
        ];
    }
}
?>
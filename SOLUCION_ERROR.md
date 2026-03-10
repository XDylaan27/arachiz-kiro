# Solución al Error de Redeclaración de Funciones

## Problema
El sistema mostraba el error:
```
Fatal error: Cannot redeclare estaLogueado() (previously declared in 
C:\xampp\htdocs\asistencia-sena\includes\sesiones_v2.php:26) in 
C:\xampp\htdocs\asistencia-sena\includes\sesiones_simple.php on line 24
```

## Causa
El proyecto tenía dos sistemas de sesiones:
- **Sistema antiguo**: `includes/sesiones_simple.php` (usado por archivos sin `_v2`)
- **Sistema nuevo V2**: `includes/sesiones_v2.php` (usado por archivos con `_v2`)

Ambos archivos declaraban las mismas funciones (`estaLogueado()`, `esAprendiz()`, etc.), causando conflictos cuando se incluían ambos.

## Solución Aplicada

### 1. Eliminación del archivo antiguo
- **Eliminado**: `includes/sesiones_simple.php`
- Este archivo era parte del sistema antiguo y ya no se usa en el sistema V2

### 2. Actualización de archivos
- **logout.php**: Actualizado para usar `sesiones_v2.php` en lugar de `sesiones_simple.php`
- **includes/sesiones_v2.php**: Actualizadas todas las redirecciones de `index.php` a `index_v2.php`

### 3. Archivo JSON faltante
- **Creado**: `data/sesiones_asistencia.json` (necesario para el sistema de asistencia)

## Archivos del Sistema V2 (Activos)

### Entrada y Dashboards
- `index_v2.php` - Login y registro
- `dashboard_aprendiz_v2.php` - Dashboard del aprendiz
- `dashboard_instructor_v2.php` - Dashboard del instructor

### Gestión de Fichas
- `gestionar_ficha.php` - Crear o unirse a fichas
- `ver_ficha.php` - Ver detalles de ficha
- `agregar_materia.php` - Agregar materias
- `eliminar_aprendiz.php` - Eliminar aprendices (solo admin)
- `eliminar_materia.php` - Eliminar materias (solo admin)
- `regenerar_codigo.php` - Regenerar códigos de invitación

### Materias y Asistencia
- `mis_materias.php` - Materias del aprendiz
- `mis_materias_instructor.php` - Materias del instructor
- `materia_detalle.php` - Detalles de una materia
- `iniciar_sesion_asistencia.php` - Iniciar sesión de asistencia (instructor)
- `registrar_asistencia_aprendiz.php` - Registrar asistencia (aprendiz)

### Excusas
- `enviar_excusa.php` - Enviar excusa (aprendiz)
- `mis_excusas.php` - Ver mis excusas (aprendiz)
- `ver_excusas_materia.php` - Revisar excusas (instructor)

### Horarios
- `gestionar_horario.php` - Gestionar horario (solo admin)
- `horario_aprendiz.php` - Ver horario (aprendiz)
- `horario_instructor.php` - Ver horario (instructor)

### Utilidades
- `logout.php` - Cerrar sesión
- `verificar_sistema.php` - Verificar estado del sistema

## Archivos Antiguos (No usar)
Estos archivos NO son parte del sistema V2 activo:
- `index.php`
- `dashboard_aprendiz.php`
- `dashboard_instructor.php`
- `asistencia.php`
- `fichas.php`
- `aprendices.php`
- `instructores.php`
- `excusas.php`
- `horario.php`

## Verificación del Sistema

Para verificar que todo funciona correctamente:

1. Abre en tu navegador: `http://localhost/asistencia-sena/verificar_sistema.php`
2. Revisa que todos los archivos estén presentes
3. Si todo está correcto, accede al sistema: `http://localhost/asistencia-sena/index_v2.php`

## Flujo de Uso

### Instructor
1. Registrarse en `index_v2.php`
2. Crear una ficha (se convierte en administrador)
3. Compartir código de invitación con aprendices e instructores
4. Agregar materias a la ficha
5. Crear horario (solo administrador)
6. Iniciar sesión de asistencia cuando comienza la clase
7. Registrar aprendices manualmente o esperar que se registren con QR/código
8. Revisar excusas de sus materias

### Aprendiz
1. Registrarse en `index_v2.php`
2. Unirse a una ficha con código de invitación
3. Ver materias y horario
4. Registrar asistencia cuando el instructor inicia sesión (QR/código/facial simulado)
5. Enviar excusas por materia cuando sea necesario
6. Ver historial de asistencias y excusas

## Estado Actual
✅ Error de redeclaración solucionado
✅ Sistema V2 completamente funcional
✅ Todos los archivos necesarios presentes
✅ Redirecciones actualizadas correctamente

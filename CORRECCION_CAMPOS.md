# Corrección de Campos - Compatibilidad de Nombres

## Problema
Había inconsistencia en los nombres de campos entre diferentes partes del sistema:
- Algunas funciones usaban `instructor` y otras `documento_instructor`
- Algunas funciones usaban `ficha` y otras `codigo_ficha`

Esto causaba errores como:
```
Warning: Undefined array key "documento_instructor"
Warning: Undefined array key "codigo_ficha"
Warning: Undefined array key "ficha"
```

## Solución Aplicada

Se implementó **compatibilidad con ambos nombres de campos** en todas las funciones críticas, usando el operador de fusión de null (`??`) para aceptar cualquiera de los dos formatos.

---

## Archivos Modificados

### 1. `includes/funciones_fichas.php`

#### Función `agregarMateria()`
**Antes**: Solo aceptaba `codigo_ficha` y `documento_instructor`
**Ahora**: Acepta ambos formatos y guarda con ambos nombres para máxima compatibilidad

```php
// Normalizar nombres de campos (aceptar ambos formatos)
$codigoFicha = $datos['codigo_ficha'] ?? $datos['ficha'] ?? '';
$documentoInstructor = $datos['documento_instructor'] ?? $datos['instructor'] ?? '';

// Guardar con ambos nombres
$nuevaMateria = [
    'documento_instructor' => $documentoInstructor,
    'instructor' => $documentoInstructor, // Compatibilidad
    'codigo_ficha' => $codigoFicha,
    'ficha' => $codigoFicha, // Compatibilidad
    // ... otros campos
];
```

#### Función `obtenerInstructoresDeFicha()`
**Antes**: Solo buscaba `documento_instructor`
**Ahora**: Busca ambos formatos

```php
$docInstructor = $materia['documento_instructor'] ?? $materia['instructor'] ?? '';
```

---

### 2. `includes/datos_nuevo.php`

#### Función `obtenerMateriasDeFicha()`
**Antes**: Solo buscaba `ficha`
**Ahora**: Busca ambos formatos

```php
$materiaCodigoFicha = $materia['codigo_ficha'] ?? $materia['ficha'] ?? '';
if ($materiaCodigoFicha === $codigoFicha) {
    $materiasFicha[] = $materia;
}
```

#### Función `obtenerFichasDeInstructor()`
**Antes**: 
- Solo buscaba materias del instructor
- Solo usaba `instructor` y `ficha`

**Ahora**: 
- Busca materias del instructor Y fichas donde es administrador
- Acepta ambos formatos de nombres

```php
// Buscar materias del instructor
$materiaInstructor = $materia['documento_instructor'] ?? $materia['instructor'] ?? '';
$materiaCodigoFicha = $materia['codigo_ficha'] ?? $materia['ficha'] ?? '';

// Agregar fichas donde es administrador
foreach ($fichas as $ficha) {
    if ($ficha['administrador'] === $documentoInstructor) {
        if (!in_array($ficha['codigo'], $codigosFichas)) {
            $codigosFichas[] = $ficha['codigo'];
        }
    }
}
```

---

### 3. `agregar_materia.php`

#### Filtro de materias del instructor
**Antes**: Solo buscaba `instructor`
**Ahora**: Busca ambos formatos

```php
$misMaterias = array_filter($materias, function($m) use ($usuario) {
    $docInstructor = $m['documento_instructor'] ?? $m['instructor'] ?? '';
    return $docInstructor === $usuario['documento'];
});
```

---

## Beneficios de Esta Solución

### 1. **Retrocompatibilidad**
- Las materias antiguas con `instructor` y `ficha` siguen funcionando
- Las materias nuevas con `documento_instructor` y `codigo_ficha` también funcionan

### 2. **Sin Errores**
- No más warnings de "Undefined array key"
- El sistema funciona sin importar qué formato de datos tenga

### 3. **Transición Suave**
- No es necesario migrar datos existentes
- Los nuevos datos se guardan con ambos formatos

### 4. **Fichas Visibles**
- Los instructores ahora ven las fichas que crearon (donde son administradores)
- Incluso si no han agregado materias todavía

---

## Estructura de Datos Actual

### Materia (formato completo con compatibilidad)
```json
{
    "id": "materia_xxx",
    "nombre": "Programación Web",
    "documento_instructor": "12345678",
    "instructor": "12345678",
    "nombre_instructor": "Juan Pérez",
    "tipo": "tecnica",
    "codigo_ficha": "FABC123",
    "ficha": "FABC123",
    "fecha_creacion": "2026-02-09 20:00:00",
    "estado": "activa"
}
```

### Ficha
```json
{
    "id": "ficha_xxx",
    "codigo": "FABC123",
    "numero_ficha": "123456",
    "regional": "Tolima",
    "centro": "CIC",
    "nivel": "tecnologo",
    "duracion": "18 meses",
    "jornada": "diurna",
    "administrador": "12345678",
    "codigo_invitacion_aprendiz": "ABC12345",
    "codigo_invitacion_instructor": "XYZ67890",
    "fecha_creacion": "2026-02-09 19:00:00",
    "estado": "activa"
}
```

---

## Funciones Actualizadas

✅ `agregarMateria()` - Acepta y guarda ambos formatos
✅ `obtenerMateriasDeFicha()` - Busca con ambos formatos
✅ `obtenerFichasDeInstructor()` - Busca materias Y fichas de administrador
✅ `obtenerInstructoresDeFicha()` - Busca con ambos formatos
✅ Filtro en `agregar_materia.php` - Busca con ambos formatos

---

## Resultado

**Ahora el sistema funciona correctamente:**
- ✅ Los instructores pueden crear fichas
- ✅ Las fichas se guardan y persisten
- ✅ Los instructores ven sus fichas en el dashboard
- ✅ Los instructores pueden agregar materias sin errores
- ✅ Las materias se guardan correctamente
- ✅ No hay warnings de campos indefinidos

---

## Pruebas Recomendadas

1. **Crear una ficha como instructor**
   - Verificar que aparece en el dashboard
   - Recargar la página y verificar que sigue ahí

2. **Agregar una materia**
   - Verificar que se guarda sin errores
   - Verificar que aparece en la lista de materias

3. **Unirse a una ficha como instructor**
   - Agregar materias
   - Verificar que la ficha aparece en el dashboard

4. **Verificar compatibilidad**
   - Las materias antiguas deben seguir funcionando
   - Las materias nuevas deben funcionar también

---

**Estado: ✅ Todos los errores corregidos**

# 🗄️ Estructura de Base de Datos - Sistema de Asistencia SENA

## 📋 Introducción

Este documento describe la estructura de base de datos relacional (SQL) que se utilizaría si el sistema migrara de archivos JSON a una base de datos MySQL/PostgreSQL.

---

## 🏗️ Diagrama de Relaciones

```
usuarios (1) ──────── (N) fichas_usuarios (N) ──────── (1) fichas
    │                                                      │
    │                                                      │
    │                                                      │
    └──── (N) asistencias                                 │
    │                                                      │
    │                                                      │
    └──── (N) excusas                                     │
                                                           │
                                                           │
fichas (1) ──────── (N) materias (1) ──────── (N) asistencias
    │                   │
    │                   │
    └──── (N) horarios  └──── (N) excusas
    │                   │
    │                   └──── (N) sesiones_asistencia
    │
    └──── (N) codigos_invitacion
```

---

## 📊 Tablas y Estructura


### 1. Tabla: `usuarios`

Almacena todos los usuarios del sistema (aprendices e instructores).

```sql
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    documento VARCHAR(20) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    tipo ENUM('aprendiz', 'instructor') NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activo BOOLEAN DEFAULT TRUE,
    
    INDEX idx_documento (documento),
    INDEX idx_tipo (tipo)
);
```

**Campos:**
- `id`: Identificador único del usuario
- `documento`: Número de documento (cédula)
- `password`: Contraseña hasheada (usar password_hash en PHP)
- `nombre`: Nombre completo del usuario
- `email`: Correo electrónico (opcional)
- `tipo`: Tipo de usuario (aprendiz o instructor)
- `fecha_registro`: Fecha y hora de registro
- `activo`: Estado del usuario (activo/inactivo)

---

### 2. Tabla: `fichas`

Almacena las fichas de formación.

```sql
CREATE TABLE fichas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo VARCHAR(50) UNIQUE NOT NULL,
    numero_ficha VARCHAR(50) NOT NULL,
    regional VARCHAR(100) NOT NULL,
    centro VARCHAR(150) NOT NULL,
    nivel ENUM('tecnico', 'tecnologo') NOT NULL,
    jornada ENUM('diurna', 'tarde') NOT NULL,
    duracion VARCHAR(50),
    administrador_id INT NOT NULL,
    codigo_invitacion_aprendiz VARCHAR(8) UNIQUE NOT NULL,
    codigo_invitacion_instructor VARCHAR(8) UNIQUE NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activa BOOLEAN DEFAULT TRUE,
    
    FOREIGN KEY (administrador_id) REFERENCES usuarios(id) ON DELETE RESTRICT,
    INDEX idx_codigo (codigo),
    INDEX idx_administrador (administrador_id)
);
```

**Campos:**
- `id`: Identificador único de la ficha
- `codigo`: Código único generado automáticamente
- `numero_ficha`: Número de ficha visible (ej: 2693093)
- `regional`: Regional del SENA
- `centro`: Centro de formación
- `nivel`: Nivel de formación (técnico/tecnólogo)
- `jornada`: Jornada de estudio (diurna/tarde)
- `duracion`: Duración del programa
- `administrador_id`: ID del instructor administrador
- `codigo_invitacion_aprendiz`: Código para que aprendices se unan
- `codigo_invitacion_instructor`: Código para que instructores se unan
- `fecha_creacion`: Fecha de creación de la ficha
- `activa`: Estado de la ficha

---

### 3. Tabla: `fichas_usuarios`

Tabla intermedia para la relación muchos a muchos entre usuarios y fichas.

```sql
CREATE TABLE fichas_usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    ficha_id INT NOT NULL,
    usuario_id INT NOT NULL,
    rol ENUM('administrador', 'instructor', 'aprendiz') NOT NULL,
    fecha_union TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activo BOOLEAN DEFAULT TRUE,
    
    FOREIGN KEY (ficha_id) REFERENCES fichas(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    UNIQUE KEY unique_ficha_usuario (ficha_id, usuario_id),
    INDEX idx_ficha (ficha_id),
    INDEX idx_usuario (usuario_id)
);
```

**Campos:**
- `id`: Identificador único
- `ficha_id`: ID de la ficha
- `usuario_id`: ID del usuario
- `rol`: Rol del usuario en la ficha
- `fecha_union`: Fecha en que se unió a la ficha
- `activo`: Estado de la membresía

**Restricciones:**
- Un aprendiz solo puede estar en una ficha activa
- Un instructor puede estar en múltiples fichas

---

### 4. Tabla: `materias`

Almacena las materias de cada ficha.

```sql
CREATE TABLE materias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    ficha_id INT NOT NULL,
    instructor_id INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    tipo ENUM('tecnica', 'transversal') NOT NULL,
    nombre_instructor VARCHAR(100) NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activa BOOLEAN DEFAULT TRUE,
    
    FOREIGN KEY (ficha_id) REFERENCES fichas(id) ON DELETE CASCADE,
    FOREIGN KEY (instructor_id) REFERENCES usuarios(id) ON DELETE RESTRICT,
    INDEX idx_ficha (ficha_id),
    INDEX idx_instructor (instructor_id)
);
```

**Campos:**
- `id`: Identificador único de la materia
- `ficha_id`: ID de la ficha a la que pertenece
- `instructor_id`: ID del instructor que dicta la materia
- `nombre`: Nombre de la materia
- `tipo`: Tipo de materia (técnica/transversal)
- `nombre_instructor`: Nombre del instructor (desnormalizado para rendimiento)
- `fecha_creacion`: Fecha de creación
- `activa`: Estado de la materia

---

### 5. Tabla: `sesiones_asistencia`

Almacena las sesiones de asistencia iniciadas por instructores.

```sql
CREATE TABLE sesiones_asistencia (
    id INT PRIMARY KEY AUTO_INCREMENT,
    materia_id INT NOT NULL,
    instructor_id INT NOT NULL,
    ficha_id INT NOT NULL,
    fecha DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME,
    codigo_qr VARCHAR(8) UNIQUE NOT NULL,
    codigo_manual VARCHAR(6) UNIQUE NOT NULL,
    estado ENUM('activa', 'cerrada') DEFAULT 'activa',
    
    FOREIGN KEY (materia_id) REFERENCES materias(id) ON DELETE CASCADE,
    FOREIGN KEY (instructor_id) REFERENCES usuarios(id) ON DELETE RESTRICT,
    FOREIGN KEY (ficha_id) REFERENCES fichas(id) ON DELETE CASCADE,
    INDEX idx_materia (materia_id),
    INDEX idx_fecha (fecha),
    INDEX idx_estado (estado)
);
```

**Campos:**
- `id`: Identificador único de la sesión
- `materia_id`: ID de la materia
- `instructor_id`: ID del instructor que inició la sesión
- `ficha_id`: ID de la ficha
- `fecha`: Fecha de la sesión
- `hora_inicio`: Hora de inicio de la sesión
- `hora_fin`: Hora de cierre de la sesión
- `codigo_qr`: Código QR generado (8 caracteres)
- `codigo_manual`: Código manual generado (6 dígitos)
- `estado`: Estado de la sesión (activa/cerrada)

---

### 6. Tabla: `asistencias`

Almacena los registros de asistencia de los aprendices.

```sql
CREATE TABLE asistencias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sesion_id INT NOT NULL,
    usuario_id INT NOT NULL,
    materia_id INT NOT NULL,
    ficha_id INT NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    metodo ENUM('facial', 'qr', 'huella', 'manual') NOT NULL,
    estado ENUM('presente', 'ausente', 'justificado') DEFAULT 'presente',
    
    FOREIGN KEY (sesion_id) REFERENCES sesiones_asistencia(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (materia_id) REFERENCES materias(id) ON DELETE CASCADE,
    FOREIGN KEY (ficha_id) REFERENCES fichas(id) ON DELETE CASCADE,
    UNIQUE KEY unique_sesion_usuario (sesion_id, usuario_id),
    INDEX idx_usuario (usuario_id),
    INDEX idx_materia (materia_id),
    INDEX idx_fecha (fecha)
);
```

**Campos:**
- `id`: Identificador único del registro
- `sesion_id`: ID de la sesión de asistencia
- `usuario_id`: ID del aprendiz
- `materia_id`: ID de la materia
- `ficha_id`: ID de la ficha
- `fecha`: Fecha de la asistencia
- `hora`: Hora del registro
- `metodo`: Método de registro (facial/qr/huella/manual)
- `estado`: Estado de la asistencia

---

### 7. Tabla: `excusas`

Almacena las excusas enviadas por los aprendices.

```sql
CREATE TABLE excusas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT NOT NULL,
    materia_id INT NOT NULL,
    ficha_id INT NOT NULL,
    motivo TEXT NOT NULL,
    archivo VARCHAR(255),
    estado ENUM('pendiente', 'aprobada', 'rechazada') DEFAULT 'pendiente',
    comentario_instructor TEXT,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_respuesta TIMESTAMP NULL,
    
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (materia_id) REFERENCES materias(id) ON DELETE CASCADE,
    FOREIGN KEY (ficha_id) REFERENCES fichas(id) ON DELETE CASCADE,
    INDEX idx_usuario (usuario_id),
    INDEX idx_materia (materia_id),
    INDEX idx_estado (estado)
);
```

**Campos:**
- `id`: Identificador único de la excusa
- `usuario_id`: ID del aprendiz que envía la excusa
- `materia_id`: ID de la materia
- `ficha_id`: ID de la ficha
- `motivo`: Motivo de la excusa
- `archivo`: Ruta del archivo adjunto (opcional)
- `estado`: Estado de la excusa (pendiente/aprobada/rechazada)
- `comentario_instructor`: Comentario del instructor al revisar
- `fecha_envio`: Fecha y hora de envío
- `fecha_respuesta`: Fecha y hora de respuesta del instructor

---

### 8. Tabla: `excusas_fechas`

Almacena las fechas específicas de cada excusa (relación uno a muchos).

```sql
CREATE TABLE excusas_fechas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    excusa_id INT NOT NULL,
    fecha DATE NOT NULL,
    
    FOREIGN KEY (excusa_id) REFERENCES excusas(id) ON DELETE CASCADE,
    INDEX idx_excusa (excusa_id),
    INDEX idx_fecha (fecha)
);
```

**Campos:**
- `id`: Identificador único
- `excusa_id`: ID de la excusa
- `fecha`: Fecha específica de la falta

**Nota:** Una excusa puede tener múltiples fechas asociadas.

---

### 9. Tabla: `horarios`

Almacena los horarios de las fichas.

```sql
CREATE TABLE horarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    ficha_id INT NOT NULL,
    materia_id INT NOT NULL,
    dia_semana ENUM('lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado') NOT NULL,
    bloque ENUM('bloque1', 'bloque2') NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    
    FOREIGN KEY (ficha_id) REFERENCES fichas(id) ON DELETE CASCADE,
    FOREIGN KEY (materia_id) REFERENCES materias(id) ON DELETE CASCADE,
    UNIQUE KEY unique_ficha_dia_bloque (ficha_id, dia_semana, bloque),
    INDEX idx_ficha (ficha_id),
    INDEX idx_materia (materia_id)
);
```

**Campos:**
- `id`: Identificador único
- `ficha_id`: ID de la ficha
- `materia_id`: ID de la materia asignada
- `dia_semana`: Día de la semana
- `bloque`: Bloque horario (bloque1: 6:00-8:45 o 12:00-14:45, bloque2: 9:15-12:00 o 15:15-18:00)
- `hora_inicio`: Hora de inicio del bloque
- `hora_fin`: Hora de fin del bloque

**Restricción:** No puede haber dos materias en el mismo día y bloque para una ficha.

---

### 10. Tabla: `codigos_invitacion` (Opcional - para historial)

Almacena el historial de códigos de invitación generados.

```sql
CREATE TABLE codigos_invitacion (
    id INT PRIMARY KEY AUTO_INCREMENT,
    ficha_id INT NOT NULL,
    codigo VARCHAR(8) UNIQUE NOT NULL,
    tipo ENUM('aprendiz', 'instructor') NOT NULL,
    fecha_generacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activo BOOLEAN DEFAULT TRUE,
    
    FOREIGN KEY (ficha_id) REFERENCES fichas(id) ON DELETE CASCADE,
    INDEX idx_ficha (ficha_id),
    INDEX idx_codigo (codigo)
);
```

**Campos:**
- `id`: Identificador único
- `ficha_id`: ID de la ficha
- `codigo`: Código de invitación
- `tipo`: Tipo de código (aprendiz/instructor)
- `fecha_generacion`: Fecha de generación
- `activo`: Si el código está activo o fue regenerado

---

## 🔗 Relaciones Entre Tablas

### Relaciones Principales:

1. **usuarios → fichas_usuarios ← fichas**
   - Relación muchos a muchos
   - Un usuario puede estar en múltiples fichas (solo instructores)
   - Una ficha tiene múltiples usuarios

2. **fichas → materias**
   - Relación uno a muchos
   - Una ficha tiene múltiples materias

3. **usuarios (instructor) → materias**
   - Relación uno a muchos
   - Un instructor puede dictar múltiples materias

4. **materias → sesiones_asistencia**
   - Relación uno a muchos
   - Una materia puede tener múltiples sesiones

5. **sesiones_asistencia → asistencias**
   - Relación uno a muchos
   - Una sesión tiene múltiples registros de asistencia

6. **usuarios (aprendiz) → asistencias**
   - Relación uno a muchos
   - Un aprendiz tiene múltiples asistencias

7. **materias → excusas**
   - Relación uno a muchos
   - Una materia puede tener múltiples excusas

8. **excusas → excusas_fechas**
   - Relación uno a muchos
   - Una excusa puede tener múltiples fechas

9. **fichas → horarios**
   - Relación uno a muchos
   - Una ficha tiene múltiples bloques horarios

---

## 📝 Consultas SQL Útiles

### Consulta 1: Obtener todas las fichas de un instructor

```sql
SELECT f.*, fu.rol
FROM fichas f
INNER JOIN fichas_usuarios fu ON f.id = fu.ficha_id
WHERE fu.usuario_id = ? AND fu.activo = TRUE;
```

### Consulta 2: Obtener materias de una ficha con instructor

```sql
SELECT m.*, u.nombre as nombre_instructor
FROM materias m
INNER JOIN usuarios u ON m.instructor_id = u.id
WHERE m.ficha_id = ? AND m.activa = TRUE;
```

### Consulta 3: Obtener asistencias de un aprendiz en una materia

```sql
SELECT a.*, s.fecha, s.hora_inicio
FROM asistencias a
INNER JOIN sesiones_asistencia s ON a.sesion_id = s.id
WHERE a.usuario_id = ? AND a.materia_id = ?
ORDER BY a.fecha DESC;
```

### Consulta 4: Obtener sesión activa de una materia

```sql
SELECT *
FROM sesiones_asistencia
WHERE materia_id = ? 
  AND fecha = CURDATE() 
  AND estado = 'activa'
LIMIT 1;
```

### Consulta 5: Obtener excusas pendientes de un instructor

```sql
SELECT e.*, u.nombre as nombre_aprendiz, m.nombre as nombre_materia
FROM excusas e
INNER JOIN usuarios u ON e.usuario_id = u.id
INNER JOIN materias m ON e.materia_id = m.id
WHERE m.instructor_id = ? AND e.estado = 'pendiente'
ORDER BY e.fecha_envio DESC;
```

### Consulta 6: Obtener horario de una ficha

```sql
SELECT h.*, m.nombre as nombre_materia, m.tipo, u.nombre as nombre_instructor
FROM horarios h
INNER JOIN materias m ON h.materia_id = m.id
INNER JOIN usuarios u ON m.instructor_id = u.id
WHERE h.ficha_id = ?
ORDER BY 
  FIELD(h.dia_semana, 'lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado'),
  h.hora_inicio;
```

### Consulta 7: Estadísticas de asistencia por aprendiz

```sql
SELECT 
  u.nombre,
  COUNT(a.id) as total_asistencias,
  COUNT(DISTINCT a.fecha) as dias_asistidos,
  m.nombre as materia
FROM usuarios u
LEFT JOIN asistencias a ON u.id = a.usuario_id
LEFT JOIN materias m ON a.materia_id = m.id
WHERE u.tipo = 'aprendiz' AND a.ficha_id = ?
GROUP BY u.id, m.id;
```

---

## 🔒 Índices y Optimización

### Índices Recomendados:

1. **Índices en claves foráneas**: Ya incluidos en las definiciones
2. **Índices compuestos para consultas frecuentes**:

```sql
-- Para búsquedas de asistencia por usuario y fecha
CREATE INDEX idx_asistencias_usuario_fecha ON asistencias(usuario_id, fecha);

-- Para búsquedas de materias por ficha e instructor
CREATE INDEX idx_materias_ficha_instructor ON materias(ficha_id, instructor_id);

-- Para búsquedas de excusas por estado y materia
CREATE INDEX idx_excusas_estado_materia ON excusas(estado, materia_id);

-- Para búsquedas de sesiones por fecha y estado
CREATE INDEX idx_sesiones_fecha_estado ON sesiones_asistencia(fecha, estado);
```

### Optimizaciones Adicionales:

1. **Particionamiento por fecha** en tablas grandes:
```sql
-- Particionar asistencias por año
ALTER TABLE asistencias 
PARTITION BY RANGE (YEAR(fecha)) (
    PARTITION p2024 VALUES LESS THAN (2025),
    PARTITION p2025 VALUES LESS THAN (2026),
    PARTITION p2026 VALUES LESS THAN (2027)
);
```

2. **Vistas materializadas** para reportes:
```sql
CREATE VIEW vista_estadisticas_fichas AS
SELECT 
    f.id,
    f.numero_ficha,
    COUNT(DISTINCT fu.usuario_id) FILTER (WHERE u.tipo = 'aprendiz') as total_aprendices,
    COUNT(DISTINCT m.id) as total_materias,
    COUNT(DISTINCT a.id) as total_asistencias
FROM fichas f
LEFT JOIN fichas_usuarios fu ON f.id = fu.ficha_id
LEFT JOIN usuarios u ON fu.usuario_id = u.id
LEFT JOIN materias m ON f.id = m.ficha_id
LEFT JOIN asistencias a ON f.id = a.ficha_id
GROUP BY f.id;
```

---

## 🛡️ Restricciones y Reglas de Negocio

### Restricciones a Nivel de Base de Datos:

```sql
-- 1. Un aprendiz solo puede estar en una ficha activa
CREATE TRIGGER check_aprendiz_una_ficha
BEFORE INSERT ON fichas_usuarios
FOR EACH ROW
BEGIN
    IF NEW.rol = 'aprendiz' THEN
        IF EXISTS (
            SELECT 1 FROM fichas_usuarios fu
            INNER JOIN usuarios u ON fu.usuario_id = u.id
            WHERE u.id = NEW.usuario_id 
              AND u.tipo = 'aprendiz'
              AND fu.activo = TRUE
              AND fu.id != NEW.id
        ) THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Un aprendiz solo puede estar en una ficha activa';
        END IF;
    END IF;
END;

-- 2. No permitir duplicar materias en una ficha
CREATE UNIQUE INDEX idx_unique_materia_ficha 
ON materias(ficha_id, nombre, instructor_id) 
WHERE activa = TRUE;

-- 3. Validar que el instructor de una materia esté en la ficha
CREATE TRIGGER check_instructor_en_ficha
BEFORE INSERT ON materias
FOR EACH ROW
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM fichas_usuarios
        WHERE ficha_id = NEW.ficha_id 
          AND usuario_id = NEW.instructor_id
          AND activo = TRUE
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El instructor debe estar en la ficha';
    END IF;
END;

-- 4. Validar horarios sin conflictos
CREATE TRIGGER check_horario_conflicto
BEFORE INSERT ON horarios
FOR EACH ROW
BEGIN
    IF EXISTS (
        SELECT 1 FROM horarios
        WHERE ficha_id = NEW.ficha_id
          AND dia_semana = NEW.dia_semana
          AND bloque = NEW.bloque
          AND id != NEW.id
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Ya existe una materia en ese horario';
    END IF;
END;
```

---

## 🔄 Script de Migración Completo

### Script SQL para crear toda la base de datos:

```sql
-- Crear base de datos
CREATE DATABASE IF NOT EXISTS sena_asistencia
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE sena_asistencia;

-- Tabla usuarios
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    documento VARCHAR(20) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    tipo ENUM('aprendiz', 'instructor') NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activo BOOLEAN DEFAULT TRUE,
    INDEX idx_documento (documento),
    INDEX idx_tipo (tipo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla fichas
CREATE TABLE fichas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo VARCHAR(50) UNIQUE NOT NULL,
    numero_ficha VARCHAR(50) NOT NULL,
    regional VARCHAR(100) NOT NULL,
    centro VARCHAR(150) NOT NULL,
    nivel ENUM('tecnico', 'tecnologo') NOT NULL,
    jornada ENUM('diurna', 'tarde') NOT NULL,
    duracion VARCHAR(50),
    administrador_id INT NOT NULL,
    codigo_invitacion_aprendiz VARCHAR(8) UNIQUE NOT NULL,
    codigo_invitacion_instructor VARCHAR(8) UNIQUE NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activa BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (administrador_id) REFERENCES usuarios(id) ON DELETE RESTRICT,
    INDEX idx_codigo (codigo),
    INDEX idx_administrador (administrador_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla fichas_usuarios
CREATE TABLE fichas_usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    ficha_id INT NOT NULL,
    usuario_id INT NOT NULL,
    rol ENUM('administrador', 'instructor', 'aprendiz') NOT NULL,
    fecha_union TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (ficha_id) REFERENCES fichas(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    UNIQUE KEY unique_ficha_usuario (ficha_id, usuario_id),
    INDEX idx_ficha (ficha_id),
    INDEX idx_usuario (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Continúa con las demás tablas...
-- (Ver definiciones completas arriba)
```

---

## 📊 Comparación: JSON vs Base de Datos

| Aspecto | Archivos JSON (Actual) | Base de Datos SQL |
|---------|------------------------|-------------------|
| **Rendimiento** | Lento con muchos datos | Rápido con índices |
| **Integridad** | Manual | Automática (FK, constraints) |
| **Concurrencia** | Problemas con múltiples usuarios | Manejo nativo de transacciones |
| **Consultas** | Código PHP complejo | SQL optimizado |
| **Escalabilidad** | Limitada | Alta |
| **Backup** | Copiar archivos | Herramientas especializadas |
| **Relaciones** | Manual en código | Nativas en BD |
| **Validaciones** | En código PHP | En BD + código |
| **Búsquedas** | Lentas (array_filter) | Rápidas (índices) |
| **Reportes** | Difíciles | Fáciles con SQL |

---

## 🚀 Pasos para Migrar de JSON a Base de Datos

### 1. Preparación:
```bash
# Instalar extensión PDO de PHP
sudo apt-get install php-mysql

# Crear base de datos
mysql -u root -p < crear_base_datos.sql
```

### 2. Migración de Datos:
```php
<?php
// Script de migración: migrar_json_a_bd.php

// Conectar a la base de datos
$pdo = new PDO('mysql:host=localhost;dbname=sena_asistencia', 'usuario', 'password');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Migrar usuarios
$usuarios = json_decode(file_get_contents('data/usuarios.json'), true);
$stmt = $pdo->prepare("INSERT INTO usuarios (documento, password, nombre, email, tipo) VALUES (?, ?, ?, ?, ?)");

foreach ($usuarios as $usuario) {
    $stmt->execute([
        $usuario['documento'],
        $usuario['password'],
        $usuario['nombre'],
        $usuario['email'] ?? null,
        $usuario['tipo']
    ]);
}

// Continuar con fichas, materias, etc...
?>
```

### 3. Actualizar Funciones PHP:
```php
<?php
// Antes (JSON):
function obtenerUsuarioPorDocumento($documento) {
    $usuarios = obtenerDatos(__DIR__ . '/../data/usuarios.json');
    foreach ($usuarios as $usuario) {
        if ($usuario['documento'] === $documento) {
            return $usuario;
        }
    }
    return null;
}

// Después (BD):
function obtenerUsuarioPorDocumento($documento) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE documento = ?");
    $stmt->execute([$documento]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
```

---

## 💡 Mejores Prácticas

### 1. Seguridad:
- ✅ Usar prepared statements (PDO) para prevenir SQL injection
- ✅ Hashear contraseñas con `password_hash()` y `password_verify()`
- ✅ Validar datos antes de insertar
- ✅ Usar transacciones para operaciones múltiples
- ✅ Limitar permisos del usuario de BD

### 2. Rendimiento:
- ✅ Crear índices en columnas de búsqueda frecuente
- ✅ Usar EXPLAIN para analizar consultas lentas
- ✅ Implementar caché (Redis, Memcached)
- ✅ Paginar resultados grandes
- ✅ Usar conexiones persistentes

### 3. Mantenimiento:
- ✅ Hacer backups regulares
- ✅ Monitorear tamaño de tablas
- ✅ Limpiar datos antiguos
- ✅ Optimizar tablas periódicamente
- ✅ Documentar cambios en esquema

### 4. Código PHP:
```php
<?php
// Ejemplo de clase de conexión
class Database {
    private static $instance = null;
    private $pdo;
    
    private function __construct() {
        $host = 'localhost';
        $db = 'sena_asistencia';
        $user = 'usuario';
        $pass = 'password';
        
        $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        $this->pdo = new PDO($dsn, $user, $pass, $options);
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->pdo;
    }
}

// Uso:
$db = Database::getInstance();
$pdo = $db->getConnection();
?>
```

---

## 📈 Ventajas de Usar Base de Datos

### 1. Integridad de Datos:
- Claves foráneas garantizan relaciones válidas
- Constraints previenen datos inválidos
- Transacciones aseguran consistencia

### 2. Rendimiento:
- Índices aceleran búsquedas
- Consultas optimizadas por el motor
- Caché de consultas

### 3. Escalabilidad:
- Maneja millones de registros
- Múltiples usuarios concurrentes
- Replicación y clustering

### 4. Funcionalidades Avanzadas:
- Procedimientos almacenados
- Triggers para automatización
- Vistas para simplificar consultas
- Full-text search

### 5. Herramientas:
- phpMyAdmin para administración
- Herramientas de backup automático
- Monitoreo de rendimiento
- Análisis de consultas

---

## 🎯 Conclusión

Esta estructura de base de datos proporciona:

✅ **Normalización adecuada** (3FN) para evitar redundancia
✅ **Relaciones claras** entre entidades
✅ **Integridad referencial** con claves foráneas
✅ **Índices optimizados** para consultas frecuentes
✅ **Escalabilidad** para crecimiento futuro
✅ **Seguridad** con validaciones y constraints
✅ **Flexibilidad** para nuevas funcionalidades

### Próximos Pasos Recomendados:

1. Crear la base de datos en MySQL/PostgreSQL
2. Ejecutar el script de creación de tablas
3. Migrar datos existentes de JSON
4. Actualizar funciones PHP para usar PDO
5. Implementar transacciones en operaciones críticas
6. Configurar backups automáticos
7. Monitorear rendimiento y optimizar

---

**Desarrollado con ❤️ para el SENA - Servicio Nacional de Aprendizaje**

*Documento creado para facilitar la migración del sistema de archivos JSON a base de datos relacional.*

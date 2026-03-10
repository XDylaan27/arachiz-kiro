# Sistema de Asistencia SENA V2

Aplicación web completa para control de asistencia del SENA desarrollada con PHP puro, HTML, CSS y JavaScript.

## 🚀 Características Principales V2

### Sistema de Fichas
- 👑 **Administrador de Ficha**: El instructor que crea la ficha tiene permisos especiales
- 🔗 **Códigos de Invitación**: Sistema de códigos únicos para aprendices e instructores
- 📚 **Gestión de Materias**: Agregar materias técnicas y transversales con instructores asignados
- 👥 **Gestión de Miembros**: Agregar/eliminar aprendices e instructores
- 📅 **Horarios Personalizados**: Sistema de horarios por jornada (diurna/tarde)

### Para Aprendices
- ✅ **Registro de Asistencia por Sesión**:
  - El instructor inicia la sesión
  - Escaneo de código QR con cámara real
  - Ingreso de código manual de 6 dígitos
  - Registro biométrico por el instructor (facial/huella)
- 📅 **Horario Semanal** con todas las materias
- 📊 **Historial de asistencias** por materia
- 📝 **Excusas por Materia** con múltiples fechas y archivos adjuntos
- 👥 **Vista de compañeros** y materias de la ficha
- 📈 **Estadísticas personales** de asistencia

### Para Instructores
- 🏫 **Crear Fichas** con información completa (regional, centro, nivel, duración)
- 🔗 **Unirse a Fichas** con código de invitación
- 📖 **Agregar Materias** (técnicas/transversales) a las fichas
- 🎯 **Iniciar Sesiones de Asistencia**:
  - Generación automática de código QR (8 caracteres)
  - Código manual de 6 dígitos
  - Registro manual de aprendices (facial/huella/manual)
  - Visualización en tiempo real de registros
- 📝 **Revisar Excusas** de sus materias (aprobar/rechazar)
- 📅 **Horario Personal** con todas sus materias en diferentes fichas
- 👑 **Permisos de Administrador** (solo creador de ficha):
  - Crear/editar horarios
  - Eliminar aprendices
  - Regenerar códigos de invitación
- 📊 **Estadísticas** por ficha y materia

## 🛠️ Tecnologías Utilizadas

- **Backend:** PHP 7.4+ (sin frameworks)
- **Frontend:** HTML5, CSS3, JavaScript ES6
- **Almacenamiento:** Archivos JSON (sin base de datos)
- **Sesiones:** PHP Sessions
- **Estilos:** CSS Grid, Flexbox, Variables CSS
- **Responsive:** Mobile-first design

## 📁 Estructura del Proyecto

```
asistencia-sena/
│
├── index.php                          # Redirige a index_v2.php
├── index_v2.php                       # Página de login/registro con tabs
├── dashboard_aprendiz.php             # Redirige a dashboard_aprendiz_v2.php
├── dashboard_aprendiz_v2.php          # Dashboard del aprendiz V2
├── dashboard_instructor.php           # Redirige a dashboard_instructor_v2.php
├── dashboard_instructor_v2.php        # Dashboard del instructor V2
├── gestionar_ficha.php                # Crear/unirse a fichas
├── ver_ficha.php                      # Ver detalles completos de ficha
├── agregar_materia.php                # Agregar materias a ficha
├── eliminar_aprendiz.php              # Eliminar aprendiz (admin)
├── eliminar_materia.php               # Eliminar materia (admin)
├── regenerar_codigo.php               # Regenerar códigos de invitación
├── mis_materias.php                   # Lista de materias del aprendiz
├── mis_materias_instructor.php        # Lista de materias del instructor
├── materia_detalle.php                # Detalles de una materia
├── iniciar_sesion_asistencia.php      # Panel de sesión de asistencia (instructor)
├── registrar_asistencia_aprendiz.php  # Registro de asistencia (aprendiz)
├── enviar_excusa.php                  # Enviar excusa por materia
├── mis_excusas.php                    # Ver excusas del aprendiz
├── ver_excusas_materia.php            # Revisar excusas (instructor)
├── gestionar_horario.php              # Crear/editar horario (admin)
├── horario_aprendiz.php               # Ver horario semanal (aprendiz)
├── horario_instructor.php             # Ver horario personal (instructor)
├── logout.php                         # Cerrar sesión
├── install.php                        # Instalador del sistema
│
├── includes/
│   ├── header.php                     # Header común con navegación
│   ├── footer.php                     # Footer común
│   ├── sesiones_v2.php                # Manejo de sesiones V2
│   ├── datos_nuevo.php                # Sistema de datos con JSON
│   ├── funciones_fichas.php           # Funciones de gestión de fichas
│   ├── funciones_asistencia.php       # Funciones de asistencia
│   ├── funciones_excusas.php          # Funciones de excusas
│   └── funciones_horarios.php         # Funciones de horarios
│
├── assets/
│   ├── css/
│   │   └── style.css                  # Estilos principales
│   ├── js/
│   │   └── script.js                  # JavaScript principal
│   └── media/                         # Imágenes y recursos
│
├── data/                              # Archivos JSON (creados automáticamente)
│   ├── usuarios.json                  # Usuarios del sistema
│   ├── fichas.json                    # Fichas creadas
│   ├── materias.json                  # Materias por ficha
│   ├── asistencias.json               # Registros de asistencia
│   ├── excusas.json                   # Excusas enviadas
│   ├── horarios.json                  # Horarios de fichas
│   ├── codigos_invitacion.json        # Códigos de invitación
│   └── sesiones_asistencia.json       # Sesiones activas de asistencia
│
├── uploads/                           # Archivos subidos
│   └── excusas/                       # Archivos adjuntos de excusas
│
└── README.md                          # Este archivo
```

## 🔧 Instalación y Configuración

### Requisitos
- PHP 7.0 o superior
- Servidor web (Apache/Nginx) o XAMPP/WAMP/LAMP
- Navegador web moderno

### Instalación Rápida
1. **Descargar** el proyecto en tu servidor web
2. **Ejecutar** el instalador: `http://localhost/asistencia-sena/install.php`
3. **Seguir** las instrucciones del instalador (crea usuarios de ejemplo automáticamente)
4. **Acceder** al sistema: `http://localhost/asistencia-sena/`

### Instalación Manual
1. **Clonar o descargar** el proyecto en tu servidor web
2. **Configurar el servidor** para que apunte a la carpeta del proyecto
3. **Crear directorios** necesarios:
   ```bash
   mkdir data uploads uploads/excusas
   ```
4. **Asegurar permisos** de escritura en las carpetas `data/` y `uploads/`
5. **Ejecutar install.php** para inicializar los archivos JSON
6. **Acceder** a `http://localhost/asistencia-sena/`

### Configuración de Permisos (Linux/Mac)
```bash
chmod 755 asistencia-sena/
chmod 777 asistencia-sena/data/
chmod 777 asistencia-sena/uploads/
```

### Verificación del Sistema
- Ejecutar `test_simple.php` para verificar la configuración
- Revisar que todos los archivos JSON se hayan creado
- Comprobar permisos de escritura en directorios

## 👤 Credenciales de Prueba (Sistema V2)

El instalador crea automáticamente estos usuarios de prueba:

### Aprendices
| Nombre | Documento | Contraseña |
|--------|-----------|------------|
| Juan Pérez | 1001234567 | aprendiz123 |
| Ana López | 1001234568 | aprendiz456 |

### Instructores
| Nombre | Documento | Contraseña |
|--------|-----------|------------|
| Carlos Rodríguez | 12345678 | instructor123 |
| María García | 87654321 | instructor456 |

**Nota:** Los usuarios inician sin fichas. Los instructores deben crear o unirse a fichas, y los aprendices deben unirse con un código de invitación.

## 🎨 Diseño y UX

### Colores Institucionales
- **Verde SENA:** #39A900
- **Verde Oscuro:** #2d7a00
- **Verde Claro:** #4bc20a
- **Blanco:** #ffffff
- **Gris Claro:** #f8f9fa
- **Gris Oscuro:** #343a40

### Características de Diseño
- ✨ **Diseño responsivo** para móviles y escritorio
- 🎯 **Interfaz intuitiva** con iconos descriptivos
- 🌊 **Animaciones suaves** en hover y transiciones
- 📱 **Mobile-first** approach
- ♿ **Accesibilidad** considerada en contraste y navegación

## 🔒 Seguridad

- ✅ **Validación de sesiones** en todas las páginas
- ✅ **Sanitización de datos** de entrada
- ✅ **Protección XSS** con htmlspecialchars()
- ✅ **Validación de archivos** subidos
- ✅ **Control de acceso** por roles
- ✅ **Timeouts de sesión** automáticos

## 📊 Funcionalidades Detalladas V2

### Sistema de Fichas
- **Creación de Fichas**: Instructor crea ficha y se convierte en administrador
- **Códigos de Invitación**: Códigos únicos para aprendices (8 caracteres) e instructores (8 caracteres)
- **Gestión de Materias**: Agregar materias técnicas o transversales con instructor asignado
- **Restricciones**: Un aprendiz solo puede estar en una ficha, instructores en múltiples
- **Permisos de Administrador**: Solo el creador puede eliminar miembros y editar horarios

### Sistema de Asistencia por Sesión
- **Inicio de Sesión**: El instructor inicia la sesión para una materia específica
- **Códigos Generados**:
  - Código QR de 8 caracteres alfanuméricos
  - Código manual de 6 dígitos numéricos
- **Métodos de Registro del Aprendiz**:
  - Escanear QR con cámara (activación real de cámara)
  - Ingresar código manual
  - Esperar registro manual del instructor
- **Registro Manual del Instructor**:
  - Reconocimiento facial (simulado con cámara)
  - Huella dactilar (simulado)
  - Registro manual directo
- **Visualización en Tiempo Real**: Lista de aprendices con estado (presente/pendiente)
- **Auto-refresh**: Actualización automática cada 30 segundos
- **Cierre de Sesión**: El instructor cierra la sesión cuando termina la clase

### Gestión de Excusas por Materia
- **Envío por Materia**: Cada excusa es específica para una materia
- **Múltiples Fechas**: Seleccionar varios días en una sola excusa
- **Archivos Adjuntos**: Subir documentos de soporte (PDF, imágenes)
- **Revisión del Instructor**: Solo el instructor de la materia puede aprobar/rechazar
- **Estados**: Pendiente, Aprobada, Rechazada
- **Comentarios**: El instructor puede agregar comentarios al aprobar/rechazar

### Sistema de Horarios
- **Creación por Administrador**: Solo el administrador de la ficha puede crear/editar
- **Jornadas Fijas**:
  - Diurna: 6:00-8:45 (descanso 30min) 9:15-12:00
  - Tarde: 12:00-14:45 (descanso 30min) 15:15-18:00
- **Asignación de Materias**: Asignar materias a bloques horarios por día
- **Vista del Aprendiz**: Horario semanal completo con todas las materias
- **Vista del Instructor**: Horario personal con sus materias en todas las fichas

## 🚀 Características Técnicas

### PHP
- **Programación orientada a funciones** bien estructurada
- **Separación de responsabilidades** (MVC básico)
- **Manejo de errores** robusto
- **Código limpio** y comentado
- **Reutilización** de componentes

### JavaScript
- **ES6+ features** utilizadas
- **Programación modular** con funciones específicas
- **Validaciones en tiempo real**
- **Animaciones y efectos** suaves
- **Responsive interactions**

### CSS
- **Variables CSS** para consistencia
- **Grid y Flexbox** para layouts
- **Animaciones CSS** fluidas
- **Media queries** para responsividad
- **Metodología BEM** parcial

## 🔧 Personalización

### Flujo de Uso del Sistema V2

#### Para Instructores:
1. **Registrarse** en el sistema
2. **Crear una ficha** (se convierte en administrador) o **unirse** con código
3. **Agregar materias** a la ficha (nombre, tipo técnica/transversal)
4. **Crear horario** (solo si es administrador)
5. **Iniciar sesión de asistencia** cuando comienza la clase
6. **Registrar aprendices** manualmente o esperar que se registren
7. **Cerrar sesión** cuando termina la clase
8. **Revisar excusas** de sus materias

#### Para Aprendices:
1. **Registrarse** en el sistema
2. **Unirse a una ficha** con código de invitación del instructor
3. **Ver materias** y horario de la ficha
4. **Registrar asistencia** cuando el instructor inicia sesión:
   - Escanear QR con cámara
   - Ingresar código manual
   - Esperar registro del instructor
5. **Enviar excusas** por materia cuando sea necesario
6. **Ver historial** de asistencias y excusas

### Modificar Jornadas y Horarios
Editar `includes/funciones_horarios.php` para cambiar los bloques horarios predefinidos.

### Cambiar Colores
Modificar las variables CSS en `assets/css/style.css`:
```css
:root {
    --color-sena-verde: #39A900;
    /* Otros colores... */
}
```

## 🐛 Solución de Problemas

### Problema de Login
- Verifica que ejecutaste `install.php` para crear los usuarios de ejemplo
- Revisa que el archivo `data/usuarios.json` existe y tiene contenido

### No puedo crear/unirse a fichas
- Asegúrate de estar logueado como instructor para crear fichas
- Verifica que el código de invitación sea correcto (8 caracteres)

### La cámara no se activa
- Verifica que tu navegador tenga permisos para acceder a la cámara
- Usa HTTPS o localhost (los navegadores modernos requieren conexión segura)
- Prueba con el método de código manual como alternativa

### Permisos de Archivos
Asegúrate de que las carpetas `data/` y `uploads/` tengan permisos de escritura:
```bash
chmod 777 data/
chmod 777 uploads/
```

### Errores de PHP
Habilita la visualización de errores en desarrollo:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

## 📈 Futuras Mejoras

- [ ] **Base de datos real** (MySQL/PostgreSQL)
- [ ] **Generación real de códigos QR** (librería QR)
- [ ] **Reconocimiento facial real** (integración con APIs)
- [ ] **Notificaciones push** para sesiones de asistencia
- [ ] **Reportes en PDF** exportables
- [ ] **Gráficos de estadísticas** interactivos
- [ ] **Sistema de backup** automático
- [ ] **Logs de auditoría** completos
- [ ] **Dashboard administrativo** global
- [ ] **API REST** para aplicación móvil
- [ ] **Integración con calendario** (Google Calendar, Outlook)
- [ ] **Sistema de mensajería** entre instructores y aprendices

## 👥 Contribución

Este es un proyecto académico desarrollado para demostrar habilidades en desarrollo web full-stack con tecnologías básicas.

## 📄 Licencia

Proyecto desarrollado con fines educativos para el SENA.

---

**Desarrollado con ❤️ para el SENA - Servicio Nacional de Aprendizaje**
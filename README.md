# Sistema de Asistencia SENA

Aplicación web completa para control de asistencia del SENA desarrollada con PHP puro, HTML, CSS y JavaScript.

## 🚀 Características Principales

### Para Aprendices
- ✅ **Registro de Asistencia** mediante múltiples métodos simulados:
  - Reconocimiento facial
  - Lectura de huella dactilar
  - Escaneo de código QR
  - Código manual proporcionado por el instructor
- 📅 **Visualización de horario** personal por días
- 📊 **Historial de asistencias** con filtros
- 📝 **Envío de excusas** con archivos adjuntos
- 👥 **Vista de compañeros** de ficha
- 📈 **Estadísticas personales** de asistencia

### Para Instructores
- 👥 **Gestión de fichas** asignadas
- 🎓 **Control de aprendices** por ficha
- 📊 **Reportes de asistencia** con filtros avanzados
- 📝 **Revisión y respuesta** de excusas
- 🔢 **Generación de códigos** de asistencia diarios
- 📅 **Visualización de horarios** de todas sus fichas
- 📈 **Estadísticas completas** por ficha y aprendiz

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
├── index.php                 # Página de login
├── dashboard_aprendiz.php     # Dashboard del aprendiz
├── dashboard_instructor.php   # Dashboard del instructor
├── asistencia.php            # Sistema de registro de asistencia
├── horario.php               # Visualización de horarios
├── excusas.php               # Gestión de excusas
├── fichas.php                # Gestión de fichas (instructor)
├── aprendices.php            # Gestión de aprendices
├── instructores.php          # Información de instructores
├── logout.php                # Cerrar sesión
├── test_login.php            # Archivo de prueba del login
│
├── includes/
│   ├── header.php            # Header común con navegación
│   ├── footer.php            # Footer común
│   ├── sesiones.php          # Manejo de sesiones y autenticación
│   └── datos.php             # Datos del sistema (simulación BD)
│
├── assets/
│   ├── css/
│   │   └── style.css         # Estilos principales
│   ├── js/
│   │   └── script.js         # JavaScript principal
│   └── media/                # Imágenes y recursos
│
├── data/                     # Archivos JSON (creados automáticamente)
│   ├── asistencias.json      # Registros de asistencia
│   └── excusas.json          # Excusas enviadas
│
├── uploads/                  # Archivos subidos
│   └── excusas/              # Archivos adjuntos de excusas
│
└── README.md                 # Este archivo
```

## 🔧 Instalación y Configuración

### Requisitos
- PHP 7.4 o superior
- Servidor web (Apache/Nginx) o XAMPP/WAMP/LAMP
- Navegador web moderno

### Instalación
1. **Clonar o descargar** el proyecto en tu servidor web
2. **Configurar el servidor** para que apunte a la carpeta del proyecto
3. **Asegurar permisos** de escritura en las carpetas `data/` y `uploads/`
4. **Acceder** a `http://localhost/asistencia-sena/`

### Configuración de Permisos (Linux/Mac)
```bash
chmod 755 asistencia-sena/
chmod 777 asistencia-sena/data/
chmod 777 asistencia-sena/uploads/
```

## 👤 Credenciales de Prueba

### Aprendices
| Nombre | Documento | Contraseña | Ficha |
|--------|-----------|------------|-------|
| Juan Pérez | 1001234567 | aprendiz123 | 2693093 |
| Ana López | 1001234568 | aprendiz456 | 2693093 |
| Pedro Martínez | 1001234569 | aprendiz789 | 2693094 |
| Laura Sánchez | 1001234570 | aprendiz101 | 2693095 |

### Instructores
| Nombre | Documento | Contraseña | Fichas Asignadas |
|--------|-----------|------------|------------------|
| Carlos Rodríguez | 12345678 | instructor123 | 2693093, 2693095 |
| María García | 87654321 | instructor456 | 2693094 |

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

## 📊 Funcionalidades Detalladas

### Sistema de Asistencia
- **Métodos biométricos simulados** con animaciones realistas
- **Códigos QR virtuales** con validación
- **Códigos manuales** generados por el instructor
- **Registro temporal** con fecha y hora exacta
- **Filtros avanzados** por fecha, método, ficha

### Gestión de Excusas
- **Formulario completo** con validaciones
- **Subida de archivos** (PDF, imágenes, documentos)
- **Sistema de estados** (pendiente, aprobada, rechazada)
- **Respuestas del instructor** con comentarios
- **Historial completo** con filtros

### Reportes y Estadísticas
- **Porcentajes de asistencia** calculados en tiempo real
- **Gráficos visuales** con estadísticas
- **Filtros por fecha** y otros criterios
- **Exportación** de datos (preparado para implementar)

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

### Agregar Nuevos Usuarios
Editar el archivo `includes/datos.php` y agregar entradas en los arrays `$aprendices` o `$instructores`.

### Modificar Programas
Actualizar el array `$programas` en `includes/datos.php` con nuevos programas de formación.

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
Si no puedes iniciar sesión, ejecuta `test_login.php` para verificar que los datos se cargan correctamente.

### Permisos de Archivos
Asegúrate de que las carpetas `data/` y `uploads/` tengan permisos de escritura.

### Errores de PHP
Habilita la visualización de errores en desarrollo:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

## 📈 Futuras Mejoras

- [ ] **Base de datos real** (MySQL/PostgreSQL)
- [ ] **API REST** para móviles
- [ ] **Notificaciones push**
- [ ] **Reportes en PDF**
- [ ] **Integración con hardware** real
- [ ] **Sistema de backup** automático
- [ ] **Logs de auditoría**
- [ ] **Dashboard administrativo**

## 👥 Contribución

Este es un proyecto académico desarrollado para demostrar habilidades en desarrollo web full-stack con tecnologías básicas.

## 📄 Licencia

Proyecto desarrollado con fines educativos para el SENA.

---

**Desarrollado con ❤️ para el SENA - Servicio Nacional de Aprendizaje**
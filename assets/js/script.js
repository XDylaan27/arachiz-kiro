/**
 * Sistema de Asistencia SENA - JavaScript Principal
 * Funcionalidades interactivas y validaciones
 */

// Esperar a que el DOM esté cargado
document.addEventListener('DOMContentLoaded', function() {
    
    // ===== FUNCIONES GENERALES =====
    
    /**
     * Mostrar notificación temporal
     */
    window.mostrarNotificacion = function(mensaje, tipo = 'info') {
        const notificacion = document.createElement('div');
        notificacion.className = `notificacion notificacion-${tipo}`;
        notificacion.innerHTML = `
            <span class="notificacion-icon">${getIconoTipo(tipo)}</span>
            <span class="notificacion-mensaje">${mensaje}</span>
            <button class="notificacion-cerrar" onclick="this.parentElement.remove()">×</button>
        `;
        
        document.body.appendChild(notificacion);
        
        // Auto-remover después de 5 segundos
        setTimeout(() => {
            if (notificacion.parentElement) {
                notificacion.remove();
            }
        }, 5000);
    };
    
    /**
     * Obtener icono según tipo de notificación
     */
    function getIconoTipo(tipo) {
        const iconos = {
            'success': '✅',
            'error': '❌',
            'warning': '⚠️',
            'info': 'ℹ️'
        };
        return iconos[tipo] || iconos['info'];
    }
    
    /**
     * Formatear fecha para mostrar
     */
    function formatearFecha(fecha) {
        const opciones = { 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric',
            weekday: 'long'
        };
        return new Date(fecha).toLocaleDateString('es-ES', opciones);
    }
    
    /**
     * Formatear hora para mostrar
     */
    function formatearHora(hora) {
        return new Date(`2000-01-01 ${hora}`).toLocaleTimeString('es-ES', {
            hour: '2-digit',
            minute: '2-digit'
        });
    }
    
    // ===== VALIDACIONES DE FORMULARIOS =====
    
    /**
     * Validar formulario de login
     */
    const formLogin = document.querySelector('.login-form');
    if (formLogin) {
        formLogin.addEventListener('submit', function(e) {
            const documento = document.getElementById('documento').value.trim();
            const password = document.getElementById('password').value.trim();
            const tipoUsuario = document.getElementById('tipo_usuario').value;
            
            if (!documento || !password || !tipoUsuario) {
                e.preventDefault();
                mostrarNotificacion('Por favor complete todos los campos', 'error');
                return false;
            }
            
            if (documento.length < 6) {
                e.preventDefault();
                mostrarNotificacion('El número de documento debe tener al menos 6 dígitos', 'error');
                return false;
            }
            
            // Mostrar indicador de carga
            const btnSubmit = formLogin.querySelector('button[type="submit"]');
            const textoOriginal = btnSubmit.innerHTML;
            btnSubmit.innerHTML = '<span class="btn-icon">⏳</span> Iniciando sesión...';
            btnSubmit.disabled = true;
            
            // Restaurar botón si hay error (se ejecuta después del submit)
            setTimeout(() => {
                if (btnSubmit) {
                    btnSubmit.innerHTML = textoOriginal;
                    btnSubmit.disabled = false;
                }
            }, 2000);
        });
    }
    
    // ===== FUNCIONALIDADES DE ASISTENCIA =====
    
    /**
     * Simular reconocimiento facial
     */
    window.simularReconocimientoFacial = function() {
        mostrarNotificacion('Iniciando reconocimiento facial...', 'info');
        
        setTimeout(() => {
            const exito = Math.random() > 0.2; // 80% de éxito
            if (exito) {
                mostrarNotificacion('Reconocimiento facial exitoso', 'success');
                registrarAsistencia('facial');
            } else {
                mostrarNotificacion('No se pudo reconocer el rostro. Intente de nuevo.', 'error');
            }
        }, 2000);
    };
    
    /**
     * Simular escaneo de código QR
     */
    window.simularEscaneoQR = function() {
        mostrarNotificacion('Escaneando código QR...', 'info');
        
        setTimeout(() => {
            const exito = Math.random() > 0.1; // 90% de éxito
            if (exito) {
                mostrarNotificacion('Código QR escaneado correctamente', 'success');
                registrarAsistencia('qr');
            } else {
                mostrarNotificacion('Código QR no válido o dañado', 'error');
            }
        }, 1500);
    };
    
    /**
     * Simular lectura de huella
     */
    window.simularLecturaHuella = function() {
        mostrarNotificacion('Coloque su dedo en el lector...', 'info');
        
        setTimeout(() => {
            const exito = Math.random() > 0.15; // 85% de éxito
            if (exito) {
                mostrarNotificacion('Huella dactilar reconocida', 'success');
                registrarAsistencia('huella');
            } else {
                mostrarNotificacion('Huella no reconocida. Limpie el sensor e intente de nuevo.', 'error');
            }
        }, 2500);
    };
    
    /**
     * Registrar asistencia con código
     */
    window.registrarConCodigo = function() {
        const codigo = prompt('Ingrese el código de asistencia proporcionado por el instructor:');
        if (codigo) {
            mostrarNotificacion('Verificando código...', 'info');
            
            setTimeout(() => {
                // Simular validación de código
                const codigoValido = codigo.length === 8 && /^[A-Z0-9]+$/.test(codigo);
                if (codigoValido) {
                    mostrarNotificacion('Código válido. Asistencia registrada.', 'success');
                    registrarAsistencia('codigo');
                } else {
                    mostrarNotificacion('Código inválido o expirado', 'error');
                }
            }, 1000);
        }
    };
    
    /**
     * Función común para registrar asistencia
     */
    function registrarAsistencia(metodo) {
        // Aquí se haría la petición al servidor
        console.log(`Asistencia registrada por ${metodo} a las ${new Date().toLocaleTimeString()}`);
        
        // Actualizar interfaz si existe
        const estadoAsistencia = document.getElementById('estado-asistencia');
        if (estadoAsistencia) {
            estadoAsistencia.innerHTML = `
                <div class="alert alert-success">
                    <span class="alert-icon">✅</span>
                    Asistencia registrada exitosamente por ${metodo}
                </div>
            `;
        }
    }
    
    // ===== FUNCIONALIDADES DE HORARIO =====
    
    /**
     * Resaltar clase actual en el horario
     */
    function resaltarClaseActual() {
        const horaActual = new Date();
        const horaString = horaActual.toTimeString().slice(0, 5);
        
        const clasesHoy = document.querySelectorAll('.clase-horario');
        clasesHoy.forEach(clase => {
            const horaInicio = clase.dataset.horaInicio;
            const horaFin = clase.dataset.horaFin;
            
            if (horaString >= horaInicio && horaString <= horaFin) {
                clase.classList.add('clase-actual');
            }
        });
    }
    
    // Ejecutar al cargar la página
    resaltarClaseActual();
    
    // ===== FUNCIONALIDADES DE EXCUSAS =====
    
    /**
     * Previsualizar archivo de excusa
     */
    const inputArchivo = document.getElementById('archivo_excusa');
    if (inputArchivo) {
        inputArchivo.addEventListener('change', function(e) {
            const archivo = e.target.files[0];
            const preview = document.getElementById('preview-archivo');
            
            if (archivo) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (archivo.type.startsWith('image/')) {
                        preview.innerHTML = `
                            <img src="${e.target.result}" alt="Preview" style="max-width: 200px; max-height: 200px;">
                        `;
                    } else {
                        preview.innerHTML = `
                            <p>Archivo seleccionado: ${archivo.name}</p>
                            <p>Tamaño: ${(archivo.size / 1024).toFixed(2)} KB</p>
                        `;
                    }
                };
                reader.readAsDataURL(archivo);
            } else {
                preview.innerHTML = '';
            }
        });
    }
    
    // ===== UTILIDADES DE INTERFAZ =====
    
    /**
     * Confirmar acciones importantes
     */
    window.confirmarAccion = function(mensaje, callback) {
        if (confirm(mensaje)) {
            callback();
        }
    };
    
    /**
     * Alternar visibilidad de elementos
     */
    window.toggleElemento = function(id) {
        const elemento = document.getElementById(id);
        if (elemento) {
            elemento.style.display = elemento.style.display === 'none' ? 'block' : 'none';
        }
    };
    
    /**
     * Actualizar reloj en tiempo real
     */
    function actualizarReloj() {
        const reloj = document.getElementById('reloj-tiempo');
        if (reloj) {
            const ahora = new Date();
            reloj.textContent = ahora.toLocaleTimeString('es-ES');
        }
    }
    
    // Actualizar reloj cada segundo
    setInterval(actualizarReloj, 1000);
    actualizarReloj(); // Ejecutar inmediatamente
    
    // ===== ANIMACIONES Y EFECTOS =====
    
    /**
     * Animar entrada de tarjetas
     */
    const tarjetas = document.querySelectorAll('.card, .stat-card');
    tarjetas.forEach((tarjeta, index) => {
        tarjeta.style.opacity = '0';
        tarjeta.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            tarjeta.style.transition = 'all 0.5s ease';
            tarjeta.style.opacity = '1';
            tarjeta.style.transform = 'translateY(0)';
        }, index * 100);
    });
    
    console.log('Sistema de Asistencia SENA - JavaScript cargado correctamente');
});
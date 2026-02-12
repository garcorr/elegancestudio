document.addEventListener('DOMContentLoaded', function() {
    
    // Este mensaje confirma que el script se ha cargado correctamente en el navegador
    console.log("Sistema de validación JS inicializado.");

    // ======================================================
    // 1. VALIDACIÓN DEL LOGIN
    // Objetivo: Comprobar email y contraseña antes de enviar al servidor
    // ======================================================
    const formLogin = document.getElementById('formLogin');
    
    if (formLogin) {
        formLogin.addEventListener('submit', function(evento) {
            console.log("Procesando envío de Login...");
            let hayErrores = false;
            
            // Validar Email (debe contener @)
            const email = formLogin.querySelector('input[name="email"]');
            if (!email.value.includes('@')) {
                marcarError(email, 'Falta la arroba (@) en el correo');
                hayErrores = true;
                console.log("Error de validación: Email inválido.");
            } else {
                limpiarError(email);
            }

            // Validar Contraseña (no puede estar vacía)
            const pass = formLogin.querySelector('input[name="password"]');
            if (pass.value.trim() === '') {
                marcarError(pass, 'La contraseña es obligatoria');
                hayErrores = true;
                console.log("Error de validación: Contraseña vacía.");
            } else {
                limpiarError(pass);
            }

            // Si detectamos errores, usamos preventDefault para cancelar el envío
            if (hayErrores) {
                evento.preventDefault(); 
                console.log("Envío de Login cancelado por errores de validación.");
            } else {
                console.log("Validación Login correcta. Enviando al servidor...");
            }
        });
    }

    // ======================================================
    // 2. VALIDACIÓN DEL REGISTRO (NUEVO)
    // Objetivo: Asegurar longitud mínima y formato correcto
    // ======================================================
    const formRegistro = document.getElementById('formRegistro');
    
    if (formRegistro) {
        formRegistro.addEventListener('submit', function(evento) {
            console.log("Procesando envío de Registro...");
            let hayErrores = false;

            // Validar Nombre (mínimo 3 caracteres)
            const nombre = formRegistro.querySelector('input[name="nombre"]');
            if (nombre && nombre.value.length < 3) {
                marcarError(nombre, 'El nombre debe tener al menos 3 caracteres');
                hayErrores = true;
                console.log("Error: Nombre demasiado corto.");
            } else {
                limpiarError(nombre);
            }

            // Validar Email
            const email = formRegistro.querySelector('input[name="email"]');
            if (!email.value.includes('@')) {
                marcarError(email, 'Formato de email incorrecto');
                hayErrores = true;
                console.log("Error: Email inválido.");
            } else {
                limpiarError(email);
            }

            // Validar Contraseña (mínimo 5 caracteres)
            const pass = formRegistro.querySelector('input[name="password"]');
            if (pass.value.length < 5) {
                marcarError(pass, 'La contraseña debe tener mínimo 5 caracteres');
                hayErrores = true;
                console.log("Error: Contraseña débil.");
            } else {
                limpiarError(pass);
            }

            // Validar Contraseña Iguales
            const passConfirm = formRegistro.querySelector('input[name="password_confirm"]');
            if (passConfirm) {
                if (passConfirm.value !== pass.value) {
                    marcarError(passConfirm, 'Las contraseñas no coinciden');
                    hayErrores = true;
                    console.log("Error: Las contraseñas no coinciden.");
                } else if (passConfirm.value !== "") {
                    limpiarError(passConfirm);
                }
            }

            if (hayErrores) {
                evento.preventDefault();
                console.log("Envío de Registro cancelado.");
            } else {
                console.log("Validación Registro correcta. Enviando...");
            }
        });
    }

    // ======================================================
    // 2.5 VALIDACIÓN EN TIEMPO REAL (MEJORA UX)
    // Objetivo: Limpiar errores o avisar mientras el usuario escribe
    // ======================================================

    function aplicarValidacionTiempoReal(selectorForm) {
        const formulario = document.getElementById(selectorForm);
        if (!formulario) return;

        const campos = formulario.querySelectorAll('input, textarea');

        campos.forEach(campo => {
            // EVENTO 1: Al escribir 
            // Usamos un pequeño "timeout" para que no valide en cada milisegundo
            let timeout = null;
            campo.addEventListener('input', function() {
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    // Solo limpiamos el error si detectamos que ya está bien escrito
                    validarCampoEspecifico(this, false); 
                }, 300); // Espera 300ms después de que dejes de teclear
            });

            // EVENTO 2: Al salir del campo (Este no da lentitud, es instantáneo)
            campo.addEventListener('blur', function() {
                validarCampoEspecifico(this, true); 
            });
        });
    }

    function validarCampoEspecifico(input, mostrarError) {
        const nombre = input.name;
        const valor = input.value.trim();

        // Si el campo está vacío y salimos, limpiamos errores para no agobiar
        if (valor === "" && !mostrarError) {
            limpiarError(input);
            return;
        }

        if (nombre === 'email') {
            if (valor.includes('@')) {
                limpiarError(input);
            } else if (mostrarError && valor !== "") {
                marcarError(input, 'Email inválido (falta @)');
            }
        } 
        
        if (nombre === 'password') {
            if (valor.length >= 5) {
                limpiarError(input);
            } else if (mostrarError && valor !== "") {
                marcarError(input, 'Mínimo 5 caracteres');
            }
        }

        if (nombre === 'nombre') {
            if (valor.length >= 3) {
                limpiarError(input);
            } else if (mostrarError && valor !== "") {
                marcarError(input, 'Nombre demasiado corto');
            }
        }
        
        // Validación para el mensaje de contacto
        if (nombre === 'mensaje') {
            if (valor.length > 5) {
                limpiarError(input);
            } else if (mostrarError && valor !== "") {
                marcarError(input, 'El mensaje es muy corto');
            }
        }

        if (nombre === 'password_confirm') {
        // Buscamos el valor del primer campo de password dentro del mismo formulario
        const originalPass = input.form.querySelector('input[name="password"]').value;
        
        if (valor === originalPass && valor !== "") {
            limpiarError(input);
            console.log("Las contraseñas coinciden.");
        } else if (mostrarError && valor !== "") {
            marcarError(input, 'Las contraseñas no coinciden');
            console.log("Error: Las contraseñas son distintas.");
        }
    }
    }

    aplicarValidacionTiempoReal('formLogin');
    aplicarValidacionTiempoReal('formRegistro');
    aplicarValidacionTiempoReal('formContacto');
    // ======================================================
    // 3. FUNCIONES VISUALES (DOM)
    // Objetivo: Mostrar/Ocultar mensajes de error en la interfaz
    // ======================================================
    function marcarError(input, texto) {
        // Manipulación de estilos CSS desde JS
        input.style.borderBottom = "2px solid red";
        
        // Comprobamos si ya existe el mensaje para no duplicarlo
        let mensaje = input.parentNode.querySelector('.error-msg-js');
        if (!mensaje) {
            // Creación dinámica de elementos DOM
            mensaje = document.createElement('div');
            mensaje.className = 'error-msg-js';
            mensaje.style.color = 'red';
            mensaje.style.fontSize = '12px';
            mensaje.style.marginTop = '5px';
            input.parentNode.appendChild(mensaje);
        }
        mensaje.innerText = texto;
    }

    function limpiarError(input) {
        // Restauramos el estilo original
        if(!input) return;
        input.style.borderBottom = "1px solid #ccc";
        let mensaje = input.parentNode.querySelector('.error-msg-js');
        if (mensaje) mensaje.remove();
    }

    // ======================================================
    // 4. LÓGICA AJAX PARA CONTACTO
    // Objetivo: Envío asíncrono sin recarga de página (Fetch API)
    // ======================================================
    const formContacto = document.getElementById('formContacto');

    if (formContacto) {
        formContacto.addEventListener('submit', function(e) {
            // Evitamos comportamiento por defecto (recarga)
            e.preventDefault(); 
            console.log("Iniciando petición AJAX para contacto...");

            const btn = document.getElementById('btnEnviarContacto');
            const mensajeDiv = document.getElementById('mensajeExito');
            
            // Feedback visual inmediato al usuario
            const textoOriginal = btn.innerText;
            btn.innerText = "ENVIANDO...";
            btn.disabled = true;
            btn.style.opacity = "0.7";

            // Recopilación de datos del formulario
            const formData = new FormData(formContacto);

            // Petición asíncrona al servidor
            fetch(formContacto.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest' // Identificador para CodeIgniter
                }
            })
            .then(response => response.json()) // Procesamos la respuesta como JSON
            .then(data => {
                console.log("Respuesta del servidor recibida:", data);
                
                if (data.status === 'success') {
                    // Actualización del DOM con el resultado
                    mensajeDiv.style.display = 'block';
                    mensajeDiv.innerText = "MENSAJE ENVIADO CORRECTAMENTE";
                    mensajeDiv.style.color = "#27ae60"; 
                    
                    formContacto.reset();
                }
            })
            .catch(error => {
                console.error('Error en la petición AJAX:', error);
                mensajeDiv.style.display = 'block';
                mensajeDiv.innerText = "Error al enviar. Inténtelo de nuevo.";
                mensajeDiv.style.color = "red";
            })
            .finally(() => {
                // Restauración del estado del botón (siempre se ejecuta)
                btn.innerText = textoOriginal;
                btn.disabled = false;
                btn.style.opacity = "1";
                
                // Ocultar mensaje tras 5 segundos
                setTimeout(() => {
                    mensajeDiv.style.display = 'none';
                }, 5000);
            });
        });
    }

    // ==========================================
    // 5. MAPA DE LEAFLET (API EXTERNA)
    // ==========================================
    const mapElement = document.getElementById('mapa');

    if (mapElement) {
        console.log("Cargando mapa interactivo...");

        // Coordenadas aproximadas de C/ Trafalgar, 12, Quart de Poblet
        const lat = 39.4828; 
        const lon = -0.4460;

        // 1. Inicializamos el mapa
        const map = L.map('mapa').setView([lat, lon], 16);

        // 2. Capa OpenStreetMap
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        // 3. Marcador con la NUEVA dirección
        L.marker([lat, lon]).addTo(map)
            .bindPopup(`
                <div style="text-align:center;">
                    <b style="font-size:14px;">ELEGANCE STUDIO</b><br>
                    C/ Trafalgar, 12<br>
                    Quart de Poblet (Valencia)<br>
                    <a href="https://www.google.com/maps/search/?api=1&query=Calle+Trafalgar+12+Quart+de+Poblet" target="_blank" style="color:#000; text-decoration:underline; font-size:12px;">
                        Cómo llegar
                    </a>
                </div>
            `)
            .openPopup();
            
        console.log("API de Mapa integrada correctamente.");
    }

    
    // ======================================================
    // 6. GESTIÓN DINÁMICA DE CITAS
    // Objetivo: Filtrado de servicios por categoría y calendario
    // ======================================================
    
    // 6.1 Inicialización de Flatpickr (Calendario Elegante)
    const fechaInput = document.getElementById('fecha_picker');
        if (fechaInput) {
            flatpickr("#fecha_picker", { 
                locale: "es", 
                minDate: "today", 
                maxDate: new Date().fp_incr(90), 
                dateFormat: "Y-m-d", 
                altInput: true, 
                altFormat: "d F, Y",
                disableMobile: "true",
                // NUEVO: Ejecutar la carga de horas al elegir fecha
                onChange: function(selectedDates, dateStr) {
                    cargarHorasDisponibles(dateStr);
                }
            });
            console.log("Calendario Flatpickr configurado.");
        }

    // 6.2 Filtrado de Servicios según Categoría seleccionada
    const filtroCat = document.getElementById('filtro_categoria');
    const selectServicio = document.getElementById('id_servicio');

    if (filtroCat && selectServicio) {
        filtroCat.addEventListener('change', function() {
            const catId = this.value;
            const opciones = selectServicio.querySelectorAll('option');

            console.log("Filtrando servicios para la categoría ID:", catId);

            // Resetear el selector de servicios y actualizar placeholder
            selectServicio.value = "";
            selectServicio.options[0].innerText = "-- Ahora elige un servicio --";

            // Recorremos opciones usando el data-attribute 'data-cat'
            opciones.forEach(opt => {
                if (opt.getAttribute('data-cat') === catId) {
                    opt.style.display = 'block'; // Mostrar si coincide
                } else if (opt.value !== "") {
                    opt.style.display = 'none';  // Ocultar si es de otra categoría
                }
            });
        });
    }

    // ======================================================
    // 7. DISPONIBILIDAD DE HORAS EN TIEMPO REAL
    // Objetivo: Cargar huecos libres mediante AJAX al elegir fecha
    // ======================================================
    function cargarHorasDisponibles(fechaSeleccionada) {
        const selectHora = document.getElementById('hora');
        if (!selectHora || !fechaSeleccionada) return;

        console.log("Comprobando disponibilidad para el día:", fechaSeleccionada);

        selectHora.disabled = true;
        selectHora.options[0].innerText = "Consultando disponibilidad...";

        fetch('citas/obtenerHorasDisponibles', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: 'fecha=' + fechaSeleccionada
        })
        .then(response => response.json())
        .then(horasLibres => {
            selectHora.disabled = false;
            selectHora.innerHTML = '<option value="" selected disabled>-- Selecciona una hora --</option>';

            if (horasLibres.length > 0) {
                horasLibres.forEach(hora => {
                    const horaLimpia = hora.substring(0, 5);
                    const option = document.createElement('option');
                    option.value = horaLimpia;
                    option.text = horaLimpia + " hs";
                    selectHora.appendChild(option);
                });
            } else {
                selectHora.innerHTML = '<option value="" disabled>-- No hay huecos para este día --</option>';
            }
        })
        .catch(error => {
            console.error('Error AJAX:', error);
            selectHora.disabled = false;
        });
    }
});


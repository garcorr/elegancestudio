document.addEventListener('DOMContentLoaded', function() {
    console.log("Sistema de validación JS inicializado.");
    const formLogin = document.getElementById('formLogin');
    
    if (formLogin) {
        formLogin.addEventListener('submit', function(evento) {
            console.log("Procesando envío de Login...");
            let hayErrores = false;
            const email = formLogin.querySelector('input[name="email"]');
            if (!email.value.includes('@')) {
                marcarError(email, 'Falta la arroba (@) en el correo');
                hayErrores = true;
                console.log("Error de validación: Email inválido.");
            } else {
                limpiarError(email);
            }

            const pass = formLogin.querySelector('input[name="password"]');
            if (pass.value.trim() === '') {
                marcarError(pass, 'La contraseña es obligatoria');
                hayErrores = true;
                console.log("Error de validación: Contraseña vacía.");
            } else {
                limpiarError(pass);
            }
            if (hayErrores) {
                evento.preventDefault(); 
                console.log("Envío de Login cancelado por errores de validación.");
            } else {
                console.log("Validación Login correcta. Enviando al servidor...");
            }
        });
    }

    const formRegistro = document.getElementById('formRegistro');
    
    if (formRegistro) {
        formRegistro.addEventListener('submit', function(evento) {
            console.log("Procesando envío de Registro...");
            let hayErrores = false;

            const nombre = formRegistro.querySelector('input[name="nombre"]');
            if (nombre && nombre.value.length < 3) {
                marcarError(nombre, 'El nombre debe tener al menos 3 caracteres');
                hayErrores = true;
                console.log("Error: Nombre demasiado corto.");
            } else {
                limpiarError(nombre);
            }

            const email = formRegistro.querySelector('input[name="email"]');
            if (!email.value.includes('@')) {
                marcarError(email, 'Formato de email incorrecto');
                hayErrores = true;
                console.log("Error: Email inválido.");
            } else {
                limpiarError(email);
            }

            const pass = formRegistro.querySelector('input[name="password"]');
            if (pass.value.length < 5) {
                marcarError(pass, 'La contraseña debe tener mínimo 5 caracteres');
                hayErrores = true;
                console.log("Error: Contraseña débil.");
            } else {
                limpiarError(pass);
            }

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

    function aplicarValidacionTiempoReal(selectorForm) {
        const formulario = document.getElementById(selectorForm);
        if (!formulario) return;

        const campos = formulario.querySelectorAll('input, textarea');

        campos.forEach(campo => {
            let timeout = null;
            campo.addEventListener('input', function() {
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    validarCampoEspecifico(this, false); 
                }, 300); 
            });

            campo.addEventListener('blur', function() {
                validarCampoEspecifico(this, true); 
            });
        });
    }

    function validarCampoEspecifico(input, mostrarError) {
        const nombre = input.name;
        const valor = input.value.trim();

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
        
        if (nombre === 'mensaje') {
            if (valor.length > 5) {
                limpiarError(input);
            } else if (mostrarError && valor !== "") {
                marcarError(input, 'El mensaje es muy corto');
            }
        }

        if (nombre === 'password_confirm') {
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
    function marcarError(input, texto) {
        input.style.borderBottom = "2px solid red";
        
        let mensaje = input.parentNode.querySelector('.error-msg-js');
        if (!mensaje) {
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
        if(!input) return;
        input.style.borderBottom = "1px solid #ccc";
        let mensaje = input.parentNode.querySelector('.error-msg-js');
        if (mensaje) mensaje.remove();
    }

    const formContacto = document.getElementById('formContacto');

    if (formContacto) {
        formContacto.addEventListener('submit', function(e) {
            e.preventDefault(); 
            console.log("Iniciando petición AJAX para contacto...");

            const btn = document.getElementById('btnEnviarContacto');
            const mensajeDiv = document.getElementById('mensajeExito');
            
            const textoOriginal = btn.innerText;
            btn.innerText = "ENVIANDO...";
            btn.disabled = true;
            btn.style.opacity = "0.7";

            const formData = new FormData(formContacto);

            fetch(formContacto.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest' 
                }
            })
            .then(response => response.json())
            .then(data => {
                console.log("Respuesta del servidor recibida:", data);
                
                if (data.status === 'success') {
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
                btn.innerText = textoOriginal;
                btn.disabled = false;
                btn.style.opacity = "1";
                
                setTimeout(() => {
                    mensajeDiv.style.display = 'none';
                }, 5000);
            });
        });
    }

    const mapElement = document.getElementById('mapa');

    if (mapElement) {
        console.log("Cargando mapa interactivo...");

        const lat = 39.4828; 
        const lon = -0.4460;
        const map = L.map('mapa').setView([lat, lon], 16);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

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
            onChange: function(selectedDates, dateStr) {
                const selectHoraCliente = document.getElementById('hora');
                if (selectHoraCliente) {
                    cargarHorasDisponibles(dateStr);
                }
            }
        });
        console.log("Calendario configurado: Máximo 3 meses.");
    }

    const filtroCat = document.getElementById('filtro_categoria');
    const selectServicio = document.getElementById('id_servicio');

    if (filtroCat && selectServicio) {
        filtroCat.addEventListener('change', function() {
            const catId = this.value;
            const opciones = selectServicio.querySelectorAll('option');

            console.log("Filtrando servicios para la categoría ID:", catId);

            selectServicio.value = "";
            selectServicio.options[0].innerText = "-- Ahora elige un servicio --";

            opciones.forEach(opt => {
                if (opt.getAttribute('data-cat') === catId) {
                    opt.style.display = 'block'; 
                } else if (opt.value !== "") {
                    opt.style.display = 'none'; 
                }
            });
        });
    }

    function cargarHorasDisponibles(fechaSeleccionada) {
        const selectHora = document.getElementById('hora');
        if (!selectHora || !fechaSeleccionada) return;

        selectHora.disabled = true;
        selectHora.options[0].innerText = "Consultando...";

        fetch(URL_OBTENER_HORAS, {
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
                selectHora.innerHTML = '<option value="" disabled>-- Sin huecos libres --</option>';
            }
        })
        .catch(error => console.error('Error:', error));
    }
    const mobileMenuBtn = document.getElementById('mobile-menu');
    const navMenuLinks = document.querySelector('.nav-menu');

    if (mobileMenuBtn && navMenuLinks) {
        mobileMenuBtn.addEventListener('click', function() {
            navMenuLinks.classList.toggle('open');
            const icon = this.querySelector('i');
            if (navMenuLinks.classList.contains('open')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    }

}); 



<section class="contacto-page">
    <div class="container">
        <div class="contacto-card-principal">
            
            <div class="contacto-header">
                <h2>Contacto</h2>
                <div class="linea-decorativa"></div>
            </div>

            <div class="contacto-flex">
                <div class="contacto-datos">
                    <h3 class="datos-title">Nuestra Info</h3>
                    
                    <div class="info-box">
                        <div class="icon-wrapper">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="text-wrapper">
                            <span class="label">Ubicación</span>
                            <p>C/ Trafalgar, 12, Quart de Poblet</p> 
                        </div>
                    </div>

                    <div class="info-box">
                        <div class="icon-wrapper">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="text-wrapper">
                            <span class="label">Llámanos</span>
                            <p>96 154 77 93</p>
                        </div>
                    </div>

                    <div class="info-box">
                        <div class="icon-wrapper">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="text-wrapper">
                            <span class="label">Escríbenos</span>
                            <p>info@elegancestudio.com</p>
                        </div>
                    </div>
                </div>
                <div class="contacto-form">
    
                    <h3 class="datos-title">Envíanos un mensaje</h3> 
                    
                   <form id="formContacto" action="<?= base_url('contacto/enviar') ?>" method="post">
                        
                        <input type="text" name="nombre" placeholder="Nombre completo" class="input-elegance" required>
                        <input type="email" name="email" placeholder="Correo electrónico" class="input-elegance" required>
                        <textarea name="mensaje" placeholder="¿En qué podemos ayudarte?" rows="3" class="input-elegance" required></textarea>
                        
                        <button type="submit" class="btn-negro" id="btnEnviarContacto">ENVIAR MENSAJE</button>

                        <div id="mensajeExito" style="display:none; margin-top:15px; font-weight: bold; text-align: center;"></div>
                    </form>
                </div>
            </div>

            <div class="contacto-mapa" style="padding-left: 50px; padding-right: 50px; padding-bottom: 40px; border-top: 1px solid #eee; margin-top: 20px;">
                <h3 class="datos-title" style="margin-left: 0;">Encuéntranos aquí</h3>
                <div id="mapa" style="height: 350px; width: 100%; border-radius: 8px; z-index: 1;"></div>
            </div>

            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        </div>
    </div>
</section>
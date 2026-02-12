<section class="auth-page">
    <div class="auth-container">
        <h2 class="title-elegance">Bienvenida de nuevo</h2>
        <p class="subtitle-auth">Introduce tus datos para acceder a tu perfil.</p>
        
        <?php 
            // Detectamos si es un error o un éxito para elegir el color
            $mensaje_exito = session()->getFlashdata('msg');
            $mensaje_error = session()->getFlashdata('error');
            
            // Si hay cualquiera de los dos, preparamos los colores
            if ($mensaje_exito || $mensaje_error): 
                $es_error = $mensaje_error ? true : false;
                $texto = $es_error ? $mensaje_error : $mensaje_exito;
                
                // Colores: Verde si es éxito, Rojo si es error
                $bgColor = $es_error ? '#fce8e8' : '#eafaf1';
                $txtColor = $es_error ? '#c0392b' : '#27ae60';
                $brdColor = $es_error ? '#fadbd8' : '#d4efdf';
                $icono = $es_error ? 'fa-exclamation-circle' : 'fa-check-circle';
        ?>
            <div style="background-color: <?= $bgColor ?>; color: <?= $txtColor ?>; border: 1px solid <?= $brdColor ?>; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; font-weight: bold; animation: slideInDown 0.4s ease-out; white-space: nowrap;">
                <i class="fas <?= $icono ?>" style="margin-right: 10px; flex-shrink: 0;"></i> 
                <span><?= $texto ?></span>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('iniciar_sesion') ?>" method="POST" class="auth-form" id="formLogin" novalidate>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="tu@email.com" value="<?= old('email') ?>">
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" name="password" id="password" placeholder="Tu contraseña">
            </div>
            <button type="submit" class="btn-primary-elegance">Entrar</button>
        </form>
        
        <p class="auth-footer">
            ¿Aún no tienes cuenta? <a href="<?= base_url('registro') ?>">Regístrate aquí</a>
        </p>
    </div>
</section>
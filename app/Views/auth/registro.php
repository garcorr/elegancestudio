<section class="auth-page">
    <div class="auth-container">
        <h2 class="title-elegance">Crear Cuenta</h2>
        <p class="subtitle-auth">Únete a Elegance Studio y gestiona tus citas.</p>

        <?php if(session()->getFlashdata('errors')): ?>
            <div class="alert-auth error-list">
                <ul style="list-style: none; padding: 0; margin: 0;">
                <?php foreach(session()->getFlashdata('errors') as $error): ?>
                    <li style="display: flex; align-items: center; gap: 8px; margin-bottom: 5px;">
                        <i class="fas fa-exclamation-circle"></i> <?= esc($error) ?>
                    </li>
                <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('registrar_usuario') ?>" method="POST" class="auth-form" id="formRegistro" novalidate>
            
            <div class="form-group">
                <label>Nombre Completo</label>
                <input type="text" name="nombre" placeholder="Tu nombre" value="<?= old('nombre') ?>">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="text" name="email" placeholder="tu@email.com" value="<?= old('email') ?>">
            </div>

            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" placeholder="Mínimo 5 caracteres">
            </div>

            <div class="form-group">
                <label>Repite la Contraseña</label>
                <input type="password" name="password_confirm" placeholder="Repite la contraseña">
            </div>

            <button type="submit" class="btn-primary-elegance">Registrarme</button>
        </form>
        
        <p class="auth-footer">
            ¿Ya tienes cuenta? <a href="<?= base_url('login') ?>">Inicia sesión aquí</a>
        </p>
    </div>
</section>
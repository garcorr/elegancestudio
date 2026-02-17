<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= (isset($title)) ? $title : 'Mi TFG'; ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>

    <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo.png') ?>">
</head>
<body>

   <nav class="navbar">
    <div class="nav-container">
        <a href="<?= base_url('/') ?>" class="nav-logo-custom">
            <img src="<?= base_url('assets/img/logo.png') ?>" alt="Elegance Studio Logo">
        </a>

        <?php
            $uri = service('uri'); 
            $active_page = $uri->getSegment(1) ?? ''; 
        ?>

        <div class="menu-toggle" id="mobile-menu">
            <i class="fas fa-bars"></i>
        </div>

        <ul class="nav-menu">
            <li><a href="<?= base_url('/') ?>" class="<?= ($active_page == '') ? 'active' : '' ?>">Inicio</a></li>
            <li><a href="<?= base_url('servicios') ?>" class="<?= ($active_page == 'servicios') ? 'active' : '' ?>">Servicios</a></li>
            <li><a href="<?= base_url('colores') ?>" class="<?= ($active_page == 'colores') ? 'active' : '' ?>">Colores</a></li>
            <li><a href="<?= base_url('sobre-nosotras') ?>" class="<?= ($active_page == 'sobre-nosotras') ? 'active' : '' ?>">Conócenos</a></li>
            <li><a href="<?= base_url('opiniones') ?>" class="<?= ($active_page == 'opiniones') ? 'active' : '' ?>">Opiniones</a></li>
            <li><a href="<?= base_url('contacto') ?>" class="<?= ($active_page == 'contacto') ? 'active' : '' ?>">Contacto</a></li>
            
            <hr class="only-mobile" style="border: 0; border-top: 1px solid #eee; margin: 10px 0; display: none;">
            
            <?php if(session()->get('isLoggedIn')): ?>
                <li class="only-mobile" style="display: none;"><a href="<?= base_url('perfil') ?>">Mi Perfil</a></li>
                <li class="only-mobile" style="display: none;"><a href="<?= base_url('reservas') ?>" style="color: #b38b59; font-weight: bold;">PEDIR CITA</a></li>
                <li class="only-mobile" style="display: none;"><a href="<?= base_url('logout') ?>" style="color: #e74c3c;">Salir</a></li>
            <?php else: ?>
                <li class="only-mobile" style="display: none;"><a href="<?= base_url('login') ?>">Iniciar Sesión</a></li>
                <li class="only-mobile" style="display: none;"><a href="<?= base_url('registro') ?>">Crear Cuenta</a></li>
            <?php endif; ?>
        </ul>

        <div class="nav-actions">
            <?php if(session()->get('isLoggedIn')): ?>
                <a href="<?= base_url('perfil') ?>" class="nav-link">
                    <i class="far fa-user-circle"></i> Mi Perfil
                </a>
                
                <?php if(session()->get('rol') == 'admin'): ?>
                    <a href="<?= base_url('admin/dashboard') ?>" class="nav-link admin-link">
                        <i class="fas fa-lock"></i> Admin
                    </a>
                <?php endif; ?>

                <a href="<?= base_url('logout') ?>" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Salir
                </a>

                <a class="btn btn-ancho" href="<?= base_url('reservas') ?>">PEDIR CITA</a>

            <?php else: ?>
                <a href="<?= base_url('login') ?>" class="btn-auth btn-login-nav">
                    <i class="fas fa-user"></i> Iniciar Sesión
                </a>
                <a href="<?= base_url('registro') ?>" class="btn-auth btn-register-nav">
                    Crear Cuenta
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>
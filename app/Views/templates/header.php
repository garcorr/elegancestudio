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
</head>
<body>

   <nav class="navbar">
        <div class="nav-container">
            <a href="<?= base_url('/') ?>" class="nav-logo-custom">
                <img src="<?= base_url('assets/img/logo.png') ?>" alt="Elegance Studio Logo">
            </a>

            <ul class="nav-menu">
                <li><a href="<?= base_url('/') ?>">Inicio</a></li>
                <li><a href="<?= base_url('servicios') ?>">Servicios</a></li>
                <li><a href="<?= base_url('colores') ?>">Colores</a></li>
                <li><a href="<?= base_url('sobre-nosotras') ?>">Sobre Nosotras</a></li>
                <li><a href="<?= base_url('contacto') ?>">Contacto</a></li>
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
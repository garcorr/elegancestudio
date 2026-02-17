<?= view('templates/header', ['title' => 'Elegance Studio']) ?>
<script src="<?= base_url('assets/js/animations.js') ?>"></script>
    <section class="main-hero">
    <div class="hero-content-wrapper">
        <div class="hero-text reveal">
            <span class="welcome-tag">Bienvenida a Elegance Studio</span>
            <h1>Realza tu belleza <br><span>natural y única</span></h1>
            <p>Un espacio donde la profesionalidad y la elegancia se unen para cuidar de ti en Quart de Poblet.</p>
            <div class="hero-btns">
                <a href="#beauty-services" class="btn-primary-elegance">Explorar Servicios</a>
                <?php if(session()->get('isLoggedIn')): ?>
                    <a href="<?= base_url('reservas') ?>" class="btn-secondary-elegance">PEDIR CITA</a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn-secondary-elegance">PEDIR CITA</a>
                <?php endif; ?>
            </div>
            </div>
            <div class="hero-visual reveal">
                <div class="image-frame">
                    <img src="<?= base_url('assets/img/salon.jpg') ?>" alt="Elegance Studio">
                </div>
            </div>
        </div>
    </section>

    <section class="hero-centered reveal">
        <div class="hero-overlay-content">
            <div class="elegant-card">
                <span class="tagline">Elegance Studio</span>
                <h1 class="main-title">Salón de Belleza</h1>
                <div class="divider"></div> <p class="main-description">
                    En Elegance Studio by Nuria Ros creemos que cada persona es única y merece un cuidado personalizado.
                    Fundado por Nuria Ros, nuestro Salón de Belleza en Quart de Poblet (Valencia) nace de una pasión profunda por la belleza y el bienestar. La profesionalidad, seriedad y elegancia se unen para realzar tu imagen.
                </p>
                <a href="sobre-nosotras" class="btn-nude">Saber Más</a>
            </div>
        </div>
    </section>

    <section class="beauty-services" id="beauty-services">
        <div class="section-header">
            <h3>Servicios de Belleza</h3>
            <p>Descubre nuestros servicios diseñados para tu cuidado personal.</p>
        </div>
        
        <div class="services-grid">
            <?php foreach ($categorias as $cat):
                $slug = strtolower(str_replace([' ', 'ñ', 'á', 'é', 'í', 'ó', 'ú'], ['', 'n', 'a', 'e', 'i', 'o', 'u'], $cat['nombre']));
                if ($cat['id_categoria'] == 5) $slug = 'depilacion';
                if ($cat['id_categoria'] == 6) $slug = 'limpieza';
                if ($cat['id_categoria'] == 3) $slug = 'pestanas';
                if ($cat['id_categoria'] == 7) $slug = 'extras';
            ?>
                <a href="<?= base_url('servicios?cat=' . $slug) ?>" class="service-item">
                    <img src="<?= base_url('assets/img/' . $cat['imagen_cat']) ?>" alt="<?= $cat['nombre'] ?>">
                    <div class="service-label"><?= strtoupper($cat['nombre']) ?></div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    </section>

<?= view('templates/footer') ?>
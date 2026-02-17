<section class="colores-page">
    <div class="container">
        <h2 class="title-elegance reveal">Nuestra Paleta de Colores</h2>
        <p class="subtitle-elegance reveal">Encuentra el tono perfecto para tu próxima cita y guárdalo en tus favoritos.</p>

        <?php if (session()->getFlashdata('msg')): ?>
            <div class="alert-elegance reveal">
                <?= session()->getFlashdata('msg') ?>
            </div>
        <?php endif; ?>

        <div class="colores-grid">
            <?php foreach ($colores as $c): ?>
                <div class="color-card reveal">
                    <div class="color-circle" style="background-color: <?= esc($c['codigo_hex']) ?>;">
                        <?php if(session()->get('isLoggedIn')): ?>
                            <a href="<?= base_url('favoritos/guardar/'.$c['id_color']) ?>" class="fav-btn">
                                <i class="fas fa-heart"></i> </a>
                        <?php else: ?>
                            <a href="<?= base_url('login') ?>" class="fav-btn">
                                <i class="far fa-heart"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="color-info">
                        <span class="color-name"><?= esc($c['nombre']) ?></span>
                        <span class="color-hex"><?= strtoupper(esc($c['codigo_hex'])) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
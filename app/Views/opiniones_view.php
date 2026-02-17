<section class="opiniones-page">
    <div class="container">
        <div class="perfil-header reveal">
            <h1>Experiencias Elegance</h1>
            <p>Lo que nuestras clientas opinan de nosotros</p>
        </div>

        <div class="opiniones-grid">
            <?php if (!empty($opiniones)): ?>
                <?php foreach ($opiniones as $op): ?>
                    <div class="opinion-card reveal">
                        <div class="stars">
                            <?= str_repeat('⭐', $op['puntuacion']) ?>
                        </div>
                        <p class="comentario">"<?= esc($op['comentario']) ?>"</p>
                        <div class="opinion-footer">
                            <span class="nombre"><?= esc($op['nombre_usuario']) ?></span>
                            <span class="servicio-tag"><?= esc($op['nombre_servicio']) ?></span>
                            <small class="fecha"><?= date('d/m/Y', strtotime($op['fecha'])) ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; grid-column: 1/-1; padding: 50px;">
                    <p class="empty-msg">Aún no hay opiniones. ¡Sé la primera en compartir la tuya desde tu perfil!</p>
                    <a href="<?= base_url('perfil') ?>" class="btn-inline">Ir a mi perfil</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
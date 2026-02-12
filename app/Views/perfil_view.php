<section class="perfil-page">
    <div class="container">
        <div class="perfil-header reveal">
            <h1>¡Hola, <?= esc($usuario['nombre']) ?>!</h1>
            <p>Bienvenida a tu espacio personal en Elegance Studio.</p>
        </div>
        
        <?php if (session()->getFlashdata('msg')): ?>
            <div id="mensaje-exito" class="alert-elegance reveal">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('msg') ?>
            </div>
        <?php endif; ?>

        <div class="perfil-grid">
            <div class="perfil-card reveal">
                <h3><i class="far fa-calendar-alt"></i> Mis Próximas Citas</h3>
                <div class="citas-list">
                    <?php if (!empty($citas)): ?>
                        <?php foreach ($citas as $cita): ?>
                            <div class="cita-item">
                                <div class="cita-info">
                                    <span class="cita-servicio"><?= esc($cita['servicio_nombre']) ?></span>
                                    <span class="cita-fecha">
                                        <i class="far fa-calendar"></i> <?= date('d/m/Y', strtotime($cita['fecha'])) ?> 
                                        <br>
                                        <i class="far fa-clock"></i> <?= date('H:i', strtotime($cita['hora'])) ?>
                                    </span>
                                </div>
                                <div class="cita-acciones">
                                    <span class="cita-status <?= $cita['estado'] ?>"><?= ucfirst($cita['estado']) ?></span>
                                    
                                    <?php if ($cita['estado'] !== 'cancelada'): ?>
                                        <form action="<?= base_url('cancelar_cita/' . $cita['id_reserva']) ?>" method="POST" id="form-cancelar-<?= $cita['id_reserva'] ?>">
                                            <button type="button" class="btn-cancelar" onclick="confirmarCancelacion(<?= $cita['id_reserva'] ?>)" id="btn-cancel-<?= $cita['id_reserva'] ?>">
                                                <i class="fas fa-times"></i> Cancelar
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="empty-msg">No tienes citas programadas.</p>
                        <a href="<?= base_url('servicios') ?>" class="btn-inline">Reservar ahora</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="perfil-card reveal">
                <h3><i class="far fa-heart"></i> Mis Colores Favoritos</h3>
                <div class="favs-grid">
                    <?php if (!empty($favoritos)): ?>
                        <?php foreach ($favoritos as $fav): ?>
                            <div class="fav-color-item">
                                <a href="<?= base_url('favoritos/eliminar/'.$fav['id_fav']) ?>" class="delete-fav">
                                    <i class="fas fa-times"></i>
                                </a>

                                <div class="color-sample" style="background-color: <?= $fav['codigo_hex'] ?>;"></div>
                                <span><?= esc($fav['nombre']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="empty-msg">Aún no has guardado colores.</p>
                        <a href="<?= base_url('colores') ?>" class="btn-inline">Ver catálogo</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
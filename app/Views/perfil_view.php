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
                            <div class="cita-item" style="display: block; padding: 20px;"> <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <div class="cita-info">
                                        <span class="cita-servicio"><?= esc($cita['servicio_nombre']) ?></span>
                                        <span class="cita-fecha">
                                            <i class="far fa-calendar"></i> <?= date('d/m/Y', strtotime($cita['fecha'])) ?> <br>
                                            <i class="far fa-clock"></i> <?= date('H:i', strtotime($cita['hora'])) ?>
                                        </span>
                                    </div>
                                    <div class="cita-acciones">
                                        <span class="cita-status <?= $cita['estado'] ?>"><?= ucfirst($cita['estado']) ?></span>
                                        <?php if ($cita['estado'] !== 'cancelada' && $cita['estado'] !== 'completada'): ?>
                                            <form id="form-cancelar-<?= $cita['id_reserva'] ?>" action="<?= base_url('cancelar_cita/' . $cita['id_reserva']) ?>" method="POST">
                                                <button type="button" 
                                                        id="btn-cancel-<?= $cita['id_reserva'] ?>" 
                                                        class="btn-cancelar" 
                                                        onclick="confirmarCancelacion(<?= $cita['id_reserva'] ?>)">
                                                    <i class="fas fa-times"></i> Cancelar
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <?php if (!empty($cita['notas_admin'])): ?>
                                    <div style="background: #fff9db; border-left: 5px solid #fcc419; padding: 12px; margin-top: 15px; border-radius: 10px; font-size: 0.85rem; color: #856404; display: flex; align-items: flex-start; gap: 10px; animation: pulse 2s infinite;">
                                        <i class="fas fa-bell" style="margin-top: 3px; color: #e67e22;"></i>
                                        <div>
                                            <strong style="text-transform: uppercase; font-size: 0.75rem;">Aviso de Elegance Studio:</strong><br>
                                            <?= esc($cita['notas_admin']) ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="empty-msg">No tienes citas programadas.</p>
                        <a href="<?= base_url('reservas') ?>" class="btn-inline">Reservar ahora</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="perfil-card reveal">
                <h3><i class="far fa-heart"></i> Mis Colores Favoritos</h3>
                <div class="favs-grid">
                    <?php if (!empty($favoritos)): ?>
                        <?php foreach ($favoritos as $fav): ?>
                            <div class="fav-color-item">
                                <a href="<?= base_url('favoritos/eliminar/'.$fav['id_fav']) ?>" class="delete-fav"><i class="fas fa-times"></i></a>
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

    <div class="perfil-grid" style="margin-top: 50px; margin-bottom: 50px;">
        <div class="perfil-card reveal full-width">
            <h3><i class="fas fa-comment-dots"></i> Cuéntanos tu experiencia</h3>
            
            <div class="comentario-container">
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="error-container-rosita reveal" style="background: #fef2f2; border: 1px solid #fecaca; padding: 15px; border-radius: 10px; border-left: 5px solid #dc2626; margin-bottom: 20px;">
                        <div class="error-header" style="color: #991b1b; font-weight: bold; margin-bottom: 10px;">
                            <i class="fas fa-exclamation-circle"></i> Ups, revisa lo siguiente:
                        </div>
                        <ul class="error-list" style="color: #b91c1c; padding-left: 20px; list-style: disc;">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('comentarios/guardar') ?>" method="POST" class="auth-form-style">
                    
                    <div class="form-group-elegance">
                        <label><i class="fas fa-magic"></i> ¿Sobre qué servicio quieres opinar?</label>
                        <select name="id_servicio" class="input-elegance">
                            <option value="">Selecciona un servicio realizado...</option>
                            <?php foreach ($citas as $cita): ?>
                                <?php if ($cita['estado'] === 'completada'): ?>
                                    <option value="<?= $cita['id_servicio'] ?>" <?= old('id_servicio') == $cita['id_servicio'] ? 'selected' : '' ?>>
                                        <?= esc($cita['servicio_nombre']) ?> (<?= date('d/m/Y', strtotime($cita['fecha'])) ?>)
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group-elegance">
                        <label><i class="fas fa-star"></i> Puntuación</label>
                        <select name="puntuacion" class="input-elegance" style="color: #f48fb1;">
                            <option value="" <?= old('puntuacion') == '' ? 'selected' : '' ?>>-- Selecciona estrellas --</option>
                            <option value="5" <?= old('puntuacion') == '5' ? 'selected' : '' ?>>⭐⭐⭐⭐⭐ (Excelente)</option>
                            <option value="4" <?= old('puntuacion') == '4' ? 'selected' : '' ?>>⭐⭐⭐⭐ (Muy bueno)</option>
                            <option value="3" <?= old('puntuacion') == '3' ? 'selected' : '' ?>>⭐⭐⭐ (Normal)</option>
                            <option value="2" <?= old('puntuacion') == '2' ? 'selected' : '' ?>>⭐⭐ (Regular)</option>
                            <option value="1" <?= old('puntuacion') == '1' ? 'selected' : '' ?>>⭐ (Malo)</option>
                        </select>
                    </div>

                    <div class="form-group-elegance">
                        <label><i class="fas fa-pen"></i> Tu comentario</label>
                        <textarea name="comentario" class="input-elegance" rows="3" placeholder="Escribe aquí tu opinión sobre el servicio..."><?= old('comentario') ?></textarea>
                    </div>

                    <div style="text-align: center;">
                        <button type="submit" class="btn-comentar">
                            <i class="fas fa-paper-plane"></i> Publicar Opinión
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<section class="auth-page">
    <div class="auth-container">
        <h2 class="title-elegance">Reserva tu Cita</h2>
        
        <form action="<?= base_url('guardar_cita') ?>" method="POST" class="auth-form" novalidate>
            
            <div class="form-group">
                <label for="filtro_categoria">Categoría</label>
                <select id="filtro_categoria">
                    <option value="" selected disabled>-- Selecciona una categoría --</option>
                    <?php foreach($categorias as $cat): ?>
                        <option value="<?= $cat['id_categoria'] ?>"><?= esc($cat['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="id_servicio">Servicio</label>
                <select name="id_servicio" id="id_servicio" required>
                    <option value="" selected disabled>-- Primero elige categoría --</option>
                    <?php foreach($servicios as $s): ?>
                        <option value="<?= $s['id_servicio'] ?>" data-cat="<?= $s['id_categoria'] ?>" style="display: none;">
                            <?= esc($s['nombre']) ?> (<?= esc($s['precio']) ?>€)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="fecha">Día de la cita</label>
                <input type="text" name="fecha" id="fecha_picker" placeholder="Selecciona una fecha" readonly>
            </div>

            <div class="form-group">
                <label for="hora">Hora de la cita</label>
                <select name="hora" id="hora" required>
                    <option value="" selected disabled>-- Selecciona una hora --</option>
                    <?php
                        $inicio = new DateTime('09:00'); $fin = new DateTime('20:00'); 
                        while($inicio <= $fin) {
                            $horaVal = $inicio->format('H:i');
                            echo "<option value=\"$horaVal\">$horaVal hs</option>";
                            $inicio->add(new DateInterval('PT30M'));
                        }
                    ?>
                </select>
            </div>

            <button type="submit" class="btn-primary-elegance">Confirmar mi Cita</button>
        </form>
    </div>
</section>

<script>
    const URL_OBTENER_HORAS = '<?= base_url('citas/obtenerHorasDisponibles') ?>';
</script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>

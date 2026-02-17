<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Cita | Elegance Studio</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/es.js"></script>

    <style>
        :root {
            --rose-main: #b38b59; 
            --rose-dark: #8e6b3e;
            --gold-text: #b38b59;
        }
        .edit-card { background: white; padding: 40px; border-radius: 30px; box-shadow: 0 15px 35px rgba(0,0,0,0.03); max-width: 500px; margin: 30px auto; border: 1px solid var(--rose-main); text-align: center; }
        .input-rose { width: 100%; padding: 12px; border: 1px solid var(--rose-main); border-radius: 12px; margin-bottom: 20px; box-sizing: border-box; font-family: 'Poppins', sans-serif; text-align: center; color: #555; background: white; }
        .input-rose[readonly] { background-color: #f9f9f9; border-color: #ddd; color: #888; }
        .btn-save { background: var(--rose-dark); color: white; padding: 15px; border-radius: 50px; border: none; width: 100%; font-weight: 600; cursor: pointer; transition: 0.3s; font-size: 1rem; margin-top: 10px; }
        .btn-save:hover { opacity: 0.9; transform: translateY(-2px); }
        .label-rose { display: block; margin-bottom: 10px; color: var(--gold-text); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; }
        .admin-error-box { background: #fff5f5; border-left: 5px solid #e53e3e; padding: 15px; border-radius: 10px; margin: 0 auto 20px auto; color: #c53030; text-align: left; max-width: 500px; }
        .admin-success-box { background: #f0fff4; border-left: 5px solid #48bb78; padding: 15px; border-radius: 10px; margin: 0 auto 20px auto; color: #2f855a; text-align: center; max-width: 500px; }
    </style>
</head>
<body>

    <header class="admin-header">
        <h1>Editar <span style="font-weight: 300;">Cita</span></h1>
        <a href="<?= base_url('admin/reservas') ?>" class="btn-logout">Volver</a>
    </header>

    <div style="padding: 0 20px; margin-top: 20px;">
        <?php if(session()->getFlashdata('msg')): ?>
            <div class="admin-success-box">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('msg') ?>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('error_msg')): ?>
            <div class="admin-error-box">
                <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error_msg') ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="edit-card">
        <form action="<?= base_url('admin/citas/actualizar') ?>" method="POST" novalidate>
            <input type="hidden" name="id_reserva" value="<?= $cita['id_reserva'] ?>">
            
            <label class="label-rose"><i class="fas fa-user"></i> Cliente</label>
            <input type="text" value="<?= esc($cita['cliente']) ?>" class="input-rose" readonly>

            <label class="label-rose"><i class="fas fa-spa"></i> Servicio</label>
            <input type="text" value="<?= esc($cita['servicio']) ?>" class="input-rose" readonly>

            <div style="display: flex; gap: 15px;">
                <div style="flex: 1;">
                    <label class="label-rose"><i class="far fa-calendar-alt"></i> Fecha de la Cita</label>
                    <input type="text" name="fecha" id="fecha_picker" 
                        value="<?= $cita['fecha'] ?>" 
                        class="input-rose" 
                        readonly 
                        style="background: white; cursor: pointer;">
                </div>
                <div style="flex: 1;">
                    <label class="label-rose"><i class="far fa-clock"></i> Hora de la Cita</label>
                    <select name="hora" id="hora_admin" class="input-rose" style="cursor: pointer;">
                        <?php 
                            $hora_actual = date('H:i', strtotime($cita['hora']));
                            $inicio = new DateTime('09:00'); 
                            $fin = new DateTime('20:00'); 
                            while($inicio <= $fin): 
                                $h = $inicio->format('H:i');
                        ?>
                            <option value="<?= $h ?>" <?= ($h == $hora_actual) ? 'selected' : '' ?>><?= $h ?> hs</option>
                        <?php 
                            $inicio->add(new DateInterval('PT1H'));
                            endwhile; 
                        ?>
                    </select>
                </div>
            </div>

            <label class="label-rose"><i class="fas fa-info-circle"></i> Estado de la Reserva</label>
            <select name="estado" class="input-rose" style="cursor: pointer;">
                <option value="pendiente" <?= $cita['estado'] == 'pendiente' ? 'selected' : '' ?>>🟡 Pendiente</option>
                <option value="confirmada" <?= $cita['estado'] == 'confirmada' ? 'selected' : '' ?>>🟢 Confirmada</option>
                <option value="cancelada" <?= $cita['estado'] == 'cancelada' ? 'selected' : '' ?>>🔴 Cancelada</option>
                <option value="completada" <?= $cita['estado'] == 'completada' ? 'selected' : '' ?>>🔵 Completada</option>
            </select>

            <label class="label-rose"><i class="fas fa-comment-dots"></i> Nota para la clienta</label>
            <textarea name="notas_admin" class="input-rose" 
                      style="height: 80px; resize: none; text-align: left; padding: 15px;"><?= esc($cita['notas_admin'] ?? '') ?></textarea>

            <button type="submit" class="btn-save">ACTUALIZAR Y NOTIFICAR</button>
        </form>
    </div>

    <script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agenda | Elegance Studio</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        .status-pill { padding: 6px 15px; border-radius: 50px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; display: inline-block; }
        /* Colores del Semáforo */
        .status-pendiente { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; } /* Amarillo */
        .status-confirmada { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; } /* Verde */
        .status-cancelada { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; } /* Rojo */
        
        .btn-action { font-size: 1.2rem; transition: 0.3s; margin: 0 5px; cursor: pointer; text-decoration: none; }
        .btn-action:hover { transform: translateY(-3px); }
    </style>
</head>
<body>

    <?php if(session()->getFlashdata('success_msg')): ?>
        <div class="toast-success"><i class="fas fa-check"></i> <?= session()->getFlashdata('success_msg') ?></div>
    <?php endif; ?>

    <header class="admin-header">
        <h1>Agenda de <span style="font-weight: 300;">Citas</span></h1>
        <a href="<?= base_url('admin/dashboard') ?>" class="btn-logout">Volver</a>
    </header>

    <div style="max-width: 1100px; margin: 40px auto; padding: 0 20px;">
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Clienta</th>
                        <th>Servicio</th>
                        <th>Estado</th>
                        <th style="text-align: center;">Cambiar Estado</th>
                        <th style="text-align: center;">Borrar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($reservas as $r): ?>
                    <tr>
                        <td><strong><?= date('d/m/Y', strtotime($r['fecha'])) ?></strong></td>
                        <td>
                            <?= substr($r['hora'], 0, 5) ?> hs
                        </td>
                        <td><?= esc($r['cliente']) ?></td>
                        <td><?= esc($r['servicio']) ?></td>
                        <td>
                            <span class="status-pill status-<?= strtolower($r['estado']) ?>">
                                <?= $r['estado'] ?>
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <a href="<?= base_url('admin/reservas/estado/'.$r['id_reserva'].'/confirmada') ?>" class="btn-action" style="color: #22c55e;" title="Confirmar">
                                <i class="fas fa-check-circle"></i>
                            </a>
                            <a href="<?= base_url('admin/reservas/estado/'.$r['id_reserva'].'/pendiente') ?>" class="btn-action" style="color: #f59e0b;" title="Pendiente">
                                <i class="fas fa-clock"></i>
                            </a>
                            <a href="<?= base_url('admin/reservas/estado/'.$r['id_reserva'].'/cancelada') ?>" class="btn-action" style="color: #ef4444;" title="Cancelar">
                                <i class="fas fa-times-circle"></i>
                            </a>
                        </td>
                        <td style="text-align: center;">
                            <a href="<?= base_url('admin/reservas/borrar/'.$r['id_reserva']) ?>" class="btn-delete">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
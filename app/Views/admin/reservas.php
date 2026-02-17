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
        .status-pendiente { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; } 
        .status-confirmada { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; } 
        .status-cancelada { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; } 
        .status-completada { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; } 
        
        .btn-action { font-size: 1.2rem; transition: 0.3s; margin: 0 5px; cursor: pointer; text-decoration: none; }
        .btn-action:hover { transform: translateY(-3px); opacity: 0.8; }
        
        .btn-delete { color: #dc3545; font-size: 1.2rem; margin-left: 10px; transition: 0.3s; border: none; background: none; cursor: pointer; }
        .btn-delete:hover { color: #a71d2a; transform: scale(1.1); }
        .admin-error-box { background: #fff5f5; border-left: 5px solid #e53e3e; padding: 15px; border-radius: 10px; margin-bottom: 20px; color: #c53030; }
    </style>
</head>
<body>

    <header class="admin-header">
        <h1>Agenda de <span style="font-weight: 300;">Citas</span></h1>
        <a href="<?= base_url('admin/dashboard') ?>" class="btn-logout">Volver</a>
    </header>

    <div style="max-width: 1000px; margin: 20px auto 0; padding: 0 20px; width: 100%;">
        <?php if(session()->getFlashdata('msg')): ?>
            <div style="display: flex; justify-content: center; width: 100%;">
                <div class="admin-success-box" style="margin: 0; display: inline-flex; align-items: center; gap: 10px; padding: 12px 25px; border-radius: 50px; box-shadow: 0 4px 12px rgba(72, 187, 120, 0.15);">
                    <i class="fas fa-check-circle"></i> 
                    <strong><?= session()->getFlashdata('msg') ?></strong>
                </div>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('error_msg')): ?>
            <div style="display: flex; justify-content: center; width: 100%;">
                <div class="admin-error-box" style="margin: 0; display: inline-flex; align-items: center; gap: 10px; padding: 12px 25px; border-radius: 50px; box-shadow: 0 4px 12px rgba(229, 62, 62, 0.15);">
                    <i class="fas fa-exclamation-circle"></i> 
                    <strong><?= session()->getFlashdata('error_msg') ?></strong>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div style="max-width: 1200px; margin: 20px auto; padding: 0 20px;">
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
                        <th style="text-align: center;">Gestión</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($reservas)): ?>
                        <?php foreach($reservas as $r): ?>
                        <tr>
                            <td><strong><?= date('d/m/Y', strtotime($r['fecha'])) ?></strong></td>
                            <td><?= substr($r['hora'], 0, 5) ?> hs</td>
                            <td><?= esc($r['cliente']) ?></td>
                            <td><?= esc($r['servicio']) ?></td>
                            <td>
                                <span class="status-pill status-<?= strtolower($r['estado']) ?>">
                                    <?= ucfirst($r['estado']) ?>
                                </span>
                            </td>
                            
                            <td style="text-align: center;">
                                <a href="<?= base_url('admin/reservas/estado/'.$r['id_reserva'].'/completada') ?>" 
                                   class="btn-action" style="color: #3b82f6;" title="Marcar como Completada">
                                    <i class="fas fa-check-square"></i>
                                </a>
                                <a href="<?= base_url('admin/reservas/estado/'.$r['id_reserva'].'/confirmada') ?>" 
                                   class="btn-action" style="color: #22c55e;" title="Confirmar">
                                    <i class="fas fa-check-circle"></i>
                                </a>
                                <a href="<?= base_url('admin/reservas/estado/'.$r['id_reserva'].'/pendiente') ?>" 
                                   class="btn-action" style="color: #f59e0b;" title="Pendiente">
                                    <i class="fas fa-clock"></i>
                                </a>
                                <a href="<?= base_url('admin/reservas/estado/'.$r['id_reserva'].'/cancelada') ?>" 
                                   class="btn-action" style="color: #ef4444;" title="Cancelar">
                                    <i class="fas fa-times-circle"></i>
                                </a>
                            </td>

                            <td style="text-align: center;">
                                <a href="<?= base_url('admin/citas/editar/' . $r['id_reserva']) ?>" 
                                   title="Editar / Simular Pasado"
                                   style="color: #b38b59; margin-right: 15px; font-size: 1.2rem; text-decoration: none;">
                                   <i class="fas fa-edit"></i>
                                </a>

                                <a href="<?= base_url('admin/reservas/borrar/'.$r['id_reserva']) ?>" 
                                   class="btn-delete" title="Eliminar cita">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px; color: #999;">No hay citas registradas en la agenda.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
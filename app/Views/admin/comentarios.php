<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Opiniones | Elegance Studio</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        .stars-display { color: #f59e0b; letter-spacing: 2px; font-size: 0.9rem; }
        .comment-text { font-style: italic; color: #666; font-size: 0.9rem; max-width: 300px; display: block; }
        .btn-action { font-size: 1.2rem; transition: 0.3s; margin: 0 5px; cursor: pointer; text-decoration: none; }
        .btn-action:hover { transform: translateY(-3px); }
        .btn-delete { color: #e74c3c; text-decoration: none; font-size: 1.1rem; border: none; background: none; cursor: pointer; }
        .admin-error-box { background: #fff5f5; border-left: 5px solid #e53e3e; padding: 15px; border-radius: 10px; margin-bottom: 20px; color: #c53030; }
    </style>
</head>
<body>

    <header class="admin-header">
        <h1>Gestión de <span style="font-weight: 300;">Opiniones</span></h1>
        <a href="<?= base_url('admin/dashboard') ?>" class="btn-logout">Volver</a>
    </header>

    <div style="max-width: 1100px; margin: 20px auto 0; padding: 0 20px;">
        <?php if(session()->getFlashdata('msg')): ?>
            <div class="toast-success" style="margin-bottom: 20px;"><i class="fas fa-check"></i> <?= session()->getFlashdata('msg') ?></div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('error_msg')): ?>
            <div class="admin-error-box">
                <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error_msg') ?>
            </div>
        <?php endif; ?>
    </div>

    <div style="max-width: 1100px; margin: 20px auto; padding: 0 20px;">
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Clienta</th>
                        <th>Servicio</th>
                        <th>Comentario</th>
                        <th>Puntuación</th>
                        <th style="text-align: center;">Editar</th>
                        <th style="text-align: center;">Borrar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($comentarios)): ?>
                        <?php foreach($comentarios as $c): ?>
                        <tr>
                            <td><strong><?= date('d/m/Y', strtotime($c['fecha'])) ?></strong></td>
                            <td><?= esc($c['cliente']) ?></td>
                            <td>
                                <span class="status-pill" style="background: #fdf2f5; color: #ad1457; border: 1px solid #fce4ec;">
                                    <?= esc($c['servicio']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="comment-text">"<?= esc($c['comentario']) ?>"</span>
                            </td>
                            <td>
                                <div class="stars-display">
                                    <?= str_repeat('<i class="fas fa-star"></i>', $c['puntuacion']) ?>
                                    <?= str_repeat('<i class="far fa-star"></i>', 5 - $c['puntuacion']) ?>
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <a href="<?= base_url('admin/comentarios/borrar/'.$c['id_comentario']) ?>" class="btn-delete" title="Eliminar">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 30px; color: #999;">No hay opiniones publicadas todavía.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
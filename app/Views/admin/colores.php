<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Colores | Elegance</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        .btn-add { background: var(--rose-dark); color: white; padding: 10px 20px; border-radius: 50px; text-decoration: none; font-size: 0.8rem; font-weight: 600; border: none; cursor: pointer; }
        .form-add { background: #fff; padding: 25px; border-radius: 20px; border: 2px dashed var(--rose-main); margin-bottom: 30px; }
        .input-rose { padding: 10px; border: 1px solid var(--rose-main); border-radius: 10px; font-family: 'Poppins', sans-serif; }
        .btn-delete { color: #e74c3c; text-decoration: none; font-size: 1.1rem; background: none; border: none; cursor: pointer; }
        .admin-error-box { background: #fff5f5; border-left: 5px solid #e53e3e; padding: 15px; border-radius: 10px; margin-bottom: 20px; color: #c53030; }
        .admin-error-box ul { margin: 5px 0 0 20px; padding: 0; font-size: 0.9rem; }
    </style>
</head>
<body>

    <header class="admin-header">
        <h1>Catálogo de <span style="font-weight: 300;">Colores</span></h1>
        <a href="<?= base_url('admin/dashboard') ?>" class="btn-logout">Volver</a>
    </header>

    <div style="max-width: 900px; margin: 20px auto 0; padding: 0 20px;">
        <?php if(session()->getFlashdata('success_msg')): ?>
            <div class="toast-success" style="margin-bottom: 20px;"><i class="fas fa-check"></i> <?= session()->getFlashdata('success_msg') ?></div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('error_msg')): ?>
            <div class="admin-error-box">
                <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error_msg') ?>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('errors')): ?>
            <div class="admin-error-box">
                <i class="fas fa-shield-alt"></i> <strong>Revisa los datos:</strong>
                <ul>
                    <?php foreach(session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <div style="max-width: 900px; margin: 20px auto; padding: 0 20px;">
        
        <div class="form-add">
            <h3 style="margin-bottom: 15px; font-size: 1rem; color: var(--gold-text);">+ Nuevo Esmalte</h3>
            <form action="<?= base_url('admin/colores/guardar') ?>" method="POST" style="display: flex; gap: 15px; align-items: center;">
                <input type="text" name="nombre" value="<?= old('nombre') ?>" placeholder="Nombre del color (ej: Rojo Pasión)" class="input-rose" style="flex: 2;">
                
                <input type="color" name="codigo_hex" value="<?= old('codigo_hex') ?>" style="width: 50px; height: 45px; border: none; cursor: pointer; background: none;">
                
                <button type="submit" class="btn-add" style="height: 45px; width: 140px;">AÑADIR</button>
            </form>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th style="width: 100px;">Muestra</th>
                        <th>Nombre del Color</th>
                        <th>Código HEX</th>
                        <th style="text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($colores as $c): ?>
                    <tr>
                        <td>
                            <div style="width: 40px; height: 40px; border-radius: 50%; background-color: <?= $c['codigo_hex'] ?>; border: 2px solid white; box-shadow: 0 0 5px rgba(0,0,0,0.1);"></div>
                        </td>
                        <td><strong><?= esc($c['nombre']) ?></strong></td>
                        <td style="font-family: monospace; color: #888;"><?= $c['codigo_hex'] ?></td>
                        <td style="text-align: center;">
                            <div style="display: flex; justify-content: center; gap: 20px;">
                                <a href="<?= base_url('admin/colores/editar/'.$c['id_color']) ?>" style="color: var(--gold-text); font-size: 1.1rem;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                               <a href="<?= base_url('admin/colores/borrar/'.$c['id_color']) ?>" class="btn-delete">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
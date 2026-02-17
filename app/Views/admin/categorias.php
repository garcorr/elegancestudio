<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Categorías | Elegance Studio</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        .btn-add { background: var(--rose-dark); color: white; padding: 10px 20px; border-radius: 50px; text-decoration: none; font-size: 0.8rem; font-weight: 600; border: none; cursor: pointer; }
        .form-add { background: #fff; padding: 25px; border-radius: 20px; border: 2px dashed var(--rose-main); margin-bottom: 30px; }
        .input-rose { padding: 10px; border: 1px solid var(--rose-main); border-radius: 10px; font-family: 'Poppins', sans-serif; }
        .img-thumb { width: 50px; height: 50px; border-radius: 10px; object-fit: cover; border: 1px solid var(--rose-main); }
        .btn-delete { color: #e74c3c; text-decoration: none; font-size: 1.1rem; border:none; background:none; cursor:pointer; }
        .admin-error-box { background: #fff5f5; border-left: 5px solid #e53e3e; padding: 15px; border-radius: 10px; margin-bottom: 20px; color: #c53030; }
        .admin-error-box ul { margin: 5px 0 0 20px; padding: 0; font-size: 0.9rem; }
    </style>
</head>
<body>

    

    <header class="admin-header">
        <h1>Categorías <span style="font-weight: 300;">de Servicios</span></h1>
        <a href="<?= base_url('admin/dashboard') ?>" class="btn-logout">Volver</a>
    </header>
    
    <?php if(session()->getFlashdata('success_msg')): ?>
        <div class="toast-success"><i class="fas fa-check"></i> <?= session()->getFlashdata('success_msg') ?></div>
    <?php endif; ?>

    <div style="max-width: 900px; margin: 20px auto 0; padding: 0 20px;">
        <?php if(session()->getFlashdata('error_msg')): ?>
            <div class="admin-error-box">
                <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error_msg') ?>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('errors')): ?>
            <div class="admin-error-box">
                <i class="fas fa-shield-alt"></i> <strong>Revisa los siguientes errores:</strong>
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
            <h3 style="margin-bottom: 15px; font-size: 1rem; color: var(--gold-text);">+ Nueva Categoría</h3>
            
            <form action="<?= base_url('admin/categorias/guardar') ?>" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 15px;">
                <div style="display: flex; gap: 15px; align-items: center;">
                    <input type="text" name="nombre" placeholder="Nombre (ej: Uñas, Pestañas...)" class="input-rose" style="flex: 1.5;" value="<?= old('nombre') ?>">
                    
                    <div style="flex: 2; display: flex; align-items: center; gap: 10px; background: #fffafb; padding: 5px 15px; border-radius: 10px; border: 1px solid #f2e3e3;">
                        <label style="font-size: 0.75rem; color: var(--rose-dark); font-weight: 700; white-space: nowrap;">IMAGEN:</label>
                        <input type="file" name="imagen_cat" class="input-rose" style="border: none; padding: 5px; font-size: 0.75rem; background: transparent; width: 100%;">
                    </div>

                    <button type="submit" class="btn-add" style="height: 45px; width: 140px;">AÑADIR</button>
                </div>
            </form>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th style="width: 80px; text-align: center;">Miniatura</th>
                        <th>Nombre de la Categoría</th>
                        <th style="text-align: center; width: 120px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($categorias as $c): ?>
                    <tr>
                        <td style="text-align: center;">
                            <?php if(!empty($c['imagen_cat'])): ?>
                                <img src="<?= base_url('assets/img/'.$c['imagen_cat']) ?>" class="img-thumb">
                            <?php else: ?>
                                <i class="fas fa-image" style="color: #ddd; font-size: 1.5rem;"></i>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= esc($c['nombre']) ?></strong></td>
                        <td style="text-align: center;">
                            <div style="display: flex; justify-content: center; gap: 20px;">
                                <a href="<?= base_url('admin/categorias/editar/'.$c['id_categoria']) ?>" style="color: var(--gold-text); font-size: 1.1rem;">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <a href="<?= base_url('admin/categorias/borrar/'.$c['id_categoria']) ?>" class="btn-delete">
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
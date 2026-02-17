<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Categoría | Elegance</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        .edit-card { background: white; padding: 40px; border-radius: 30px; box-shadow: 0 15px 35px rgba(0,0,0,0.03); max-width: 500px; margin: 30px auto; border: 1px solid var(--rose-main); text-align: center; }
        .input-rose { width: 100%; padding: 12px; border: 1px solid var(--rose-main); border-radius: 12px; margin-bottom: 20px; box-sizing: border-box; font-family: 'Poppins', sans-serif; text-align: center; }
        .btn-save { background: var(--rose-dark); color: white; padding: 15px; border-radius: 50px; border: none; width: 100%; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .current-img { width: 120px; height: 120px; border-radius: 20px; object-fit: cover; margin-bottom: 20px; border: 2px solid var(--rose-main); }
        .label-rose { display: block; margin-bottom: 10px; color: var(--gold-text); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; }
        .admin-error-box { background: #fff5f5; border-left: 5px solid #e53e3e; padding: 15px; border-radius: 10px; margin: 0 auto 20px; color: #c53030; text-align: left; max-width: 500px; }
    </style>
</head>
<body>

    <header class="admin-header">
        <h1>Editar <span style="font-weight: 300;">Categoría</span></h1>
        <a href="<?= base_url('admin/categorias') ?>" class="btn-logout">Volver</a>
    </header>

    <div style="padding: 0 20px; margin-top: 30px;">
        <?php if(session()->getFlashdata('error_msg')): ?>
            <div class="admin-error-box">
                <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error_msg') ?>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('errors')): ?>
            <div class="admin-error-box">
                <i class="fas fa-shield-alt"></i> <strong>Error de validación:</strong>
                <ul style="margin: 5px 0 0 20px; padding: 0; font-size: 0.9rem;">
                    <?php foreach(session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <div class="edit-card">
        <form action="<?= base_url('admin/categorias/actualizar/'.$categoria['id_categoria']) ?>" method="POST" enctype="multipart/form-data">
            
            <label class="label-rose">Imagen Actual</label>
            <?php if(!empty($categoria['imagen_cat'])): ?>
                <img src="<?= base_url('assets/img/'.$categoria['imagen_cat']) ?>" class="current-img">
            <?php else: ?>
                <div style="margin-bottom: 20px; color: #ccc;"><i class="fas fa-image fa-3x"></i></div>
            <?php endif; ?>

            <label class="label-rose">Cambiar Nombre</label>
            <input type="text" name="nombre" class="input-rose" value="<?= old('nombre', esc($categoria['nombre'])) ?>">

            <label class="label-rose">Sustituir Imagen (Opcional)</label>
            <input type="file" name="imagen_cat" class="input-rose" style="font-size: 0.8rem;">

            <button type="submit" class="btn-save">GUARDAR CAMBIOS</button>
        </form>
    </div>

</body>
</html>
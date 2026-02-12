<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Servicio | Elegance</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        .edit-card { background: white; padding: 40px; border-radius: 30px; box-shadow: 0 15px 35px rgba(0,0,0,0.03); max-width: 700px; margin: 50px auto; border: 1px solid var(--rose-main); }
        .input-rose { width: 100%; padding: 12px; border: 1px solid var(--rose-main); border-radius: 12px; margin-bottom: 20px; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        .label-rose { display: block; margin-bottom: 8px; font-size: 0.8rem; color: var(--gold-text); font-weight: 600; text-transform: uppercase; }
        .btn-save { background: var(--rose-dark); color: white; padding: 15px; border-radius: 50px; border: none; width: 100%; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .btn-save:hover { background: #d4a373; }
    </style>
</head>
<body>

    <?php if(session()->getFlashdata('error_msg')): ?>
        <div class="toast-error"><i class="fas fa-exclamation-triangle"></i> <?= session()->getFlashdata('error_msg') ?></div>
    <?php endif; ?>

    <header class="admin-header">
        <h1>Editar <span style="font-weight: 300;">Tratamiento</span></h1>
        <a href="<?= base_url('admin/servicios') ?>" class="btn-logout">Cancelar</a>
    </header>

    <div class="edit-card">
        <form action="<?= base_url('admin/servicios/actualizar/'.$servicio['id_servicio']) ?>" method="POST" novalidate>
            
            <label class="label-rose">Nombre del Servicio</label>
            <input type="text" name="nombre" class="input-rose" value="<?= esc($servicio['nombre']) ?>">

            <div style="display: flex; gap: 20px;">
                <div style="flex: 1;">
                    <label class="label-rose">Precio (€)</label>
                    <input type="number" name="precio" class="input-rose" value="<?= (int)$servicio['precio'] ?>" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                </div>
                <div style="flex: 1;">
                    <label class="label-rose">Categoría</label>
                    <select name="id_categoria" class="input-rose">
                        <?php foreach($categorias as $cat): ?>
                            <option value="<?= $cat['id_categoria'] ?>" <?= ($cat['id_categoria'] == $servicio['id_categoria']) ? 'selected' : '' ?>>
                                <?= $cat['nombre'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <label class="label-rose">Descripción</label>
            <textarea name="descripcion" class="input-rose" style="height: 120px; resize: none;"><?= esc($servicio['descripcion']) ?></textarea>

            <button type="submit" class="btn-save">GUARDAR CAMBIOS</button>
        </form>
    </div>

</body>
</html>
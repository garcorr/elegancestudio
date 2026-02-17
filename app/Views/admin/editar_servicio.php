<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Servicio | Elegance</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        .edit-card { background: white; padding: 40px; border-radius: 30px; box-shadow: 0 15px 35px rgba(0,0,0,0.03); max-width: 700px; margin: 30px auto; border: 1px solid var(--rose-main); }
        .input-rose { width: 100%; padding: 12px; border: 1px solid var(--rose-main); border-radius: 12px; margin-bottom: 20px; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        .label-rose { display: block; margin-bottom: 8px; font-size: 0.8rem; color: var(--gold-text); font-weight: 600; text-transform: uppercase; }
        .btn-save { background: var(--rose-dark); color: white; padding: 15px; border-radius: 50px; border: none; width: 100%; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .btn-save:hover { opacity: 0.9; transform: translateY(-2px); }
        .admin-error-box { 
            background: #fff5f5; 
            border-left: 5px solid #e53e3e; 
            padding: 15px; 
            border-radius: 10px; 
            margin: 0 auto 20px; 
            color: #c53030; 
            text-align: left; 
            max-width: 700px;
        }
    </style>
</head>
<body>

    <header class="admin-header">
        <h1>Editar <span style="font-weight: 300;">Tratamiento</span></h1>
        <a href="<?= base_url('admin/servicios') ?>" class="btn-logout">Cancelar</a>
    </header>

    <div style="padding: 0 20px; margin-top: 30px;">
        <?php if(session()->getFlashdata('error_msg')): ?>
            <div class="admin-error-box">
                <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error_msg') ?>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('errors')): ?>
            <div class="admin-error-box">
                <i class="fas fa-shield-alt"></i> <strong>Revisa los siguientes campos:</strong>
                <ul style="margin: 5px 0 0 20px; padding: 0; font-size: 0.9rem;">
                    <?php foreach(session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <div class="edit-card">
        <form action="<?= base_url('admin/servicios/actualizar/'.$servicio['id_servicio']) ?>" method="POST" novalidate>
            
            <label class="label-rose">Nombre del Servicio</label>
            <input type="text" name="nombre" class="input-rose" value="<?= old('nombre', esc($servicio['nombre'])) ?>">

            <div style="display: flex; gap: 20px;">
                <div style="flex: 1;">
                    <label class="label-rose">Precio (€)</label>
                    <input type="number" name="precio" class="input-rose" value="<?= old('precio', (int)$servicio['precio']) ?>" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                </div>
                <div style="flex: 1;">
                    <label class="label-rose">Categoría</label>
                    <select name="id_categoria" class="input-rose">
                        <?php foreach($categorias as $cat): ?>
                            <option value="<?= $cat['id_categoria'] ?>" 
                                <?= (old('id_categoria', $servicio['id_categoria']) == $cat['id_categoria']) ? 'selected' : '' ?>>
                                <?= $cat['nombre'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <label class="label-rose">Descripción</label>
            <textarea name="descripcion" class="input-rose" style="height: 120px; resize: none;"><?= old('descripcion', esc($servicio['descripcion'])) ?></textarea>

            <button type="submit" class="btn-save">GUARDAR CAMBIOS</button>
        </form>
    </div>

</body>
</html>
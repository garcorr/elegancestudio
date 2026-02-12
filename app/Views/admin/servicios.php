<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Servicios | Elegance</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        .btn-add { background: var(--rose-dark); color: white; padding: 10px 20px; border-radius: 50px; text-decoration: none; font-size: 0.8rem; font-weight: 600; float: right; border: none; cursor: pointer; }
        .form-add { background: #fff; padding: 25px; border-radius: 20px; border: 2px dashed var(--rose-main); margin-bottom: 30px; }
        .input-rose { padding: 10px; border: 1px solid var(--rose-main); border-radius: 10px; margin-right: 10px; font-family: 'Poppins', sans-serif; }
        .btn-delete { color: #e74c3c; text-decoration: none; font-size: 1.1rem; }
        
        /* Ajuste para que el botón de borrar no parezca un enlace azul */
        .btn-delete:hover { color: #c0392b; }
    </style>
</head>

<body>

    <?php if(session()->getFlashdata('success_msg')): ?>
        <div class="toast-success"><i class="fas fa-check"></i> <?= session()->getFlashdata('success_msg') ?></div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('error_msg')): ?>
        <div class="toast-error"><i class="fas fa-exclamation-triangle"></i> <?= session()->getFlashdata('error_msg') ?></div>
    <?php endif; ?>

    <header class="admin-header">
        <h1>Servicios <span style="font-weight: 300;">Disponibles</span></h1>
        <a href="<?= base_url('admin/dashboard') ?>" class="btn-logout">Volver</a>
    </header>

    <div style="max-width: 1000px; margin: 40px auto; padding: 0 20px;">
        
        <div class="form-add">
            <h3 style="margin-bottom: 15px; font-size: 1rem; color: var(--gold-text);">+ Añadir Nuevo Tratamiento</h3>
            
            <form action="<?= base_url('admin/servicios/guardar') ?>" method="POST" novalidate style="display: flex; flex-direction: column; gap: 15px;">
                
                <div style="display: flex; gap: 10px;">
                    <input type="text" name="nombre" placeholder="Nombre del servicio" class="input-rose" style="flex: 2;">
                    
                    <input type="number" 
                           name="precio" 
                           placeholder="Precio (€)" 
                           class="input-rose" 
                           style="flex: 0.5;"
                           onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                    
                    <select name="id_categoria" class="input-rose" style="flex: 1;">
                        <option value="" disabled selected>Categoría</option>
                        <?php foreach($categorias as $cat): ?>
                            <option value="<?= $cat['id_categoria'] ?>"><?= $cat['nombre'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="display: flex; gap: 10px; align-items: center;">
                    <textarea name="descripcion" placeholder="Descripción breve del servicio..." class="input-rose" style="flex: 1; height: 60px; font-family: inherit; resize: none;"></textarea>
                    <button type="submit" class="btn-add" style="height: 60px; width: 150px;">GUARDAR</button>
                </div>
            </form>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Servicio</th>
                        <th>Descripción</th> 
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th style="text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($servicios as $s): ?>
                    <tr>
                        <td><strong><?= esc($s['nombre']) ?></strong></td>
                        <td style="font-size: 0.8rem; color: #888; max-width: 250px;"><?= esc($s['descripcion']) ?></td>
                        <td><span class="status-pill"><?= esc($s['cat_nombre']) ?></span></td>
                        <td><?= (int)$s['precio'] ?>€</td>
                        <td style="text-align: center; display: flex; justify-content: center; gap: 15px;">
                            <a href="<?= base_url('admin/servicios/editar/'.$s['id_servicio']) ?>" style="color: var(--gold-text); font-size: 1.1rem;">
                                <i class="fas fa-edit"></i>
                            </a>

                            <a href="<?= base_url('admin/servicios/borrar/'.$s['id_servicio']) ?>" class="btn-delete">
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
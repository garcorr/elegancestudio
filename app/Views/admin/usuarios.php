<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios | Elegance</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        /* Estilos específicos para armonizar la página */
        .btn-add { background: var(--rose-dark); color: white; padding: 10px 20px; border-radius: 50px; text-decoration: none; font-size: 0.8rem; font-weight: 600; border: none; cursor: pointer; transition: 0.3s; }
        .btn-add:hover { background: var(--gold-text); }
        
        .form-add { background: #fff; padding: 25px; border-radius: 20px; border: 2px dashed var(--rose-main); margin-bottom: 30px; }
        
        .input-rose { padding: 12px; border: 1px solid var(--rose-main); border-radius: 10px; font-family: 'Poppins', sans-serif; font-size: 0.9rem; }
        .input-rose:focus { outline: none; border-color: var(--rose-dark); box-shadow: 0 0 5px rgba(212, 163, 115, 0.2); }
        
        .btn-delete { color: #f87171; text-decoration: none; font-size: 1.1rem; transition: 0.3s; }
        .btn-delete:hover { color: #e11d48; }

        .status-pill { padding: 5px 12px; border-radius: 50px; font-size: 0.75rem; letter-spacing: 1px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { text-align: left; padding: 15px; color: var(--gold-text); font-size: 0.85rem; text-transform: uppercase; border-bottom: 2px solid #f9f1f1; }
        td { padding: 15px; border-bottom: 1px solid #f9f1f1; font-size: 0.9rem; color: #555; }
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
        <h1>Gestión de <span style="font-weight: 300;">Usuarios</span></h1>
        <a href="<?= base_url('admin/dashboard') ?>" class="btn-logout">Volver</a>
    </header>

    <div style="max-width: 1000px; margin: 40px auto; padding: 0 20px;">
        
        <div class="form-add">
            <h3 style="margin-bottom: 15px; font-size: 1rem; color: var(--gold-text);">+ Registrar Nuevo Usuario</h3>
            <form action="<?= base_url('admin/usuarios/guardar') ?>" method="POST" novalidate style="display: flex; flex-direction: column; gap: 15px;">
                <div style="display: flex; gap: 10px;">
                    <input type="text" name="nombre" placeholder="Nombre completo" class="input-rose" style="flex: 1;">
                    <input type="email" name="email" placeholder="Correo electrónico" class="input-rose" style="flex: 1;">
                </div>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="password" name="contraseña" placeholder="Contraseña segura" class="input-rose" style="flex: 1;">
                    <select name="rol" class="input-rose" style="flex: 0.5; background: white;">
                        <option value="cliente">Cliente</option>
                        <option value="admin">Administrador</option>
                    </select>
                    <button type="submit" class="btn-add" style="height: 48px; width: 160px;">REGISTRAR</button>
                </div>
            </form>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th style="text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($usuarios as $u): ?>
                    <tr>
                        <td><strong><?= esc($u['nombre']) ?></strong></td>
                        <td><?= esc($u['email']) ?></td>
                        <td>
                            <span class="status-pill" style="background: <?= ($u['rol'] == 'admin') ? '#f4dada' : '#f0f0f0' ?>; color: #8a6363; font-weight: 600;">
                                <?= strtoupper($u['rol']) ?>
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <div style="display: flex; justify-content: center; gap: 15px;">
                                <a href="<?= base_url('admin/usuarios/editar/'.$u['id_usuario']) ?>" style="color: var(--gold-text);">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <?php if($u['id_usuario'] != 1): ?>
                                    <a href="<?= base_url('admin/usuarios/borrar/'.$u['id_usuario']) ?>" class="btn-delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                <?php else: ?>
                                    <i class="fas fa-lock" style="color: #ddd;"></i>
                                <?php endif; ?>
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
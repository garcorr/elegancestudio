<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios | Elegance</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        .btn-add { background: var(--rose-dark); color: white; padding: 10px 20px; border-radius: 50px; text-decoration: none; font-size: 0.8rem; font-weight: 600; border: none; cursor: pointer; transition: 0.3s; }
        .btn-add:hover { background: var(--gold-text); transform: translateY(-2px); }
        
        .form-add { background: #fff; padding: 25px; border-radius: 20px; border: 2px dashed var(--rose-main); margin-bottom: 30px; }
        
        .input-rose { padding: 12px; border: 1px solid var(--rose-main); border-radius: 10px; font-family: 'Poppins', sans-serif; font-size: 0.9rem; }
        
        .btn-delete { color: #f87171; text-decoration: none; font-size: 1.1rem; transition: 0.3s; background: none; border: none; cursor: pointer; }
        .btn-delete:hover { color: #e11d48; transform: scale(1.1); }

        .status-pill { padding: 5px 12px; border-radius: 50px; font-size: 0.75rem; letter-spacing: 1px; }
        .admin-error-box { background: #fff5f5; border-left: 5px solid #e53e3e; padding: 15px; border-radius: 10px; margin-bottom: 20px; color: #c53030; }
        .toast-success {
            background-color: #f0fff4 !important;
            border-left: 5px solid #48bb78 !important;
            padding: 15px !important;
            border-radius: 10px !important;
            margin-bottom: 20px !important;
            color: #2f855a !important;
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            font-weight: 600 !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        .toast-success i {
            color: #48bb78 !important;
            font-size: 1.2rem !important;
        }
    </style>
</head>
<body>

    <header class="admin-header">
        <h1>Gestión de <span style="font-weight: 300;">Usuarios</span></h1>
        <a href="<?= base_url('admin/dashboard') ?>" class="btn-logout">Volver</a>
    </header>

    <div style="max-width: 1000px; margin: 20px auto 0; padding: 0 20px;">
        <?php if(session()->getFlashdata('success_msg')): ?>
            <div class="toast-success">
                <i class="fas fa-check-circle"></i> 
                <span><?= session()->getFlashdata('success_msg') ?></span>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('error_msg')): ?>
            <div class="admin-error-box">
                <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error_msg') ?>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('errors')): ?>
            <div class="admin-error-box">
                <i class="fas fa-shield-alt"></i> <strong>Errores de validación:</strong>
                <ul style="margin: 5px 0 0 20px; padding: 0; font-size: 0.9rem;">
                    <?php foreach(session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <div style="max-width: 1000px; margin: 20px auto; padding: 0 20px;">
        
        <div class="form-add">
            <h3 style="margin-bottom: 15px; font-size: 1rem; color: var(--gold-text);">+ Registrar Nuevo Usuario</h3>
            <form action="<?= base_url('admin/usuarios/guardar') ?>" method="POST" novalidate style="display: flex; flex-direction: column; gap: 15px;">
                <div style="display: flex; gap: 10px;">
                    <input type="text" name="nombre" placeholder="Nombre completo" class="input-rose" style="flex: 1;" value="<?= old('nombre') ?>">
                    <input type="email" name="email" placeholder="Correo electrónico" class="input-rose" style="flex: 1;" value="<?= old('email') ?>">
                </div>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="password" name="contraseña" placeholder="Contraseña segura" class="input-rose" style="flex: 1;">
                    <select name="rol" class="input-rose" style="flex: 0.5; background: white;">
                        <option value="cliente" <?= old('rol') == 'cliente' ? 'selected' : '' ?>>Cliente</option>
                        <option value="admin" <?= old('rol') == 'admin' ? 'selected' : '' ?>>Administrador</option>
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
                            <span class="status-pill" style="background: <?= ($u['rol'] == 'admin') ? '#fdf2f5' : '#f0f0f0' ?>; color: <?= ($u['rol'] == 'admin') ? '#ad1457' : '#666' ?>; font-weight: 600; border: 1px solid <?= ($u['rol'] == 'admin') ? '#fce4ec' : '#ddd' ?>;">
                                <?= strtoupper($u['rol']) ?>
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <div style="display: flex; justify-content: center; gap: 15px;">
                                <a href="<?= base_url('admin/usuarios/editar/'.$u['id_usuario']) ?>" style="color: var(--gold-text); font-size: 1.1rem;" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <?php if($u['id_usuario'] != 1): ?>
                                    <a href="<?= base_url('admin/usuarios/borrar/'.$u['id_usuario']) ?>" class="btn-delete" title="Borrar">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                <?php else: ?>
                                    <i class="fas fa-lock" style="color: #ccc;" title="SuperAdmin Protegido"></i>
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
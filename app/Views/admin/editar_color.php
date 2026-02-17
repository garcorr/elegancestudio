<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Color | Elegance</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .edit-card { 
            max-width: 400px; 
            margin: 30px auto;
            background: white; 
            padding: 40px; 
            border-radius: 30px; 
            border: 1px solid var(--rose-main); 
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.03);
        }
        .input-rose { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid var(--rose-main); 
            border-radius: 12px; 
            margin-bottom: 20px; 
            box-sizing: border-box; 
            font-family: 'Poppins', sans-serif; 
            text-align: center; 
        }
        .btn-save { 
            background: var(--rose-dark); 
            color: white; 
            border: none; 
            padding: 15px 30px; 
            border-radius: 50px; 
            width: 100%; 
            font-weight: 600;
            cursor: pointer; 
            transition: 0.3s;
        }
        .btn-save:hover { opacity: 0.9; transform: translateY(-2px); }
        .label-rose {
            display: block; 
            margin-bottom: 10px; 
            color: var(--gold-text);
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
        }

        .admin-error-box { 
            background: #fff5f5; 
            border-left: 5px solid #e53e3e; 
            padding: 15px; 
            border-radius: 10px; 
            margin: 0 auto 20px; 
            color: #c53030; 
            text-align: left; 
            max-width: 400px;
        }
    </style>
</head>
<body>

    <header class="admin-header">
        <h1>Editar <span style="font-weight: 300;">Color</span></h1>
        <a href="<?= base_url('admin/colores') ?>" class="btn-logout">Volver</a>
    </header>

    <div style="padding: 0 20px; margin-top: 30px;">
        <?php if(session()->getFlashdata('error_msg')): ?>
            <div class="admin-error-box">
                <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error_msg') ?>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('errors')): ?>
            <div class="admin-error-box">
                <i class="fas fa-shield-alt"></i> <strong>Revisa los datos:</strong>
                <ul style="margin: 5px 0 0 20px; padding: 0; font-size: 0.9rem;">
                    <?php foreach(session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <div class="edit-card">
        <form action="<?= base_url('admin/colores/actualizar/'.$color['id_color']) ?>" method="POST" novalidate>
            
            <label class="label-rose">Nombre del Color</label>
            <input type="text" name="nombre" class="input-rose" value="<?= old('nombre', esc($color['nombre'])) ?>" placeholder="Ej: Rojo Pasión">
            
            <label class="label-rose">Tonalidad del Esmalte</label>
            <input type="color" name="codigo_hex" value="<?= old('codigo_hex', $color['codigo_hex']) ?>" style="width: 100%; height: 60px; border: 1px solid var(--rose-main); border-radius: 15px; cursor: pointer; margin-bottom: 25px; background: #fff; padding: 5px;">
            
            <button type="submit" class="btn-save">GUARDAR CAMBIOS</button>
        </form>
    </div>
</body>
</html>
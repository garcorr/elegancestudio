<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | Elegance Studio</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/admin/dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

    <header class="admin-header">
        <h1>Elegance Studio <span style="font-weight: 300;">Admin</span></h1>
        <div style="display: flex; align-items: center; gap: 15px;">
            <span>Hola, <strong>Admin</strong></span>
            <a href="<?= base_url('logout') ?>" class="btn-logout">Cerrar Sesión</a>
        </div>
    </header>

    

    <nav class="admin-menu">
        <a href="<?= base_url('admin/categorias') ?>" class="menu-pill">Categorías</a>
        <a href="<?= base_url('admin/servicios') ?>" class="menu-pill">Servicios</a>
        <a href="<?= base_url('admin/colores') ?>" class="menu-pill">Colores</a>
        <a href="<?= base_url('admin/reservas') ?>" class="menu-pill">Citas</a>
        <a href="<?= base_url('admin/comentarios') ?>" class="menu-pill">Opiniones</a>
        <a href="<?= base_url('admin/usuarios') ?>" class="menu-pill">Usuarios</a>
    </nav>

    <div class="stats-container">
        <div class="stat-box">
            <i class="fas fa-heart"></i>
            <span>Clientas Registradas</span>
            <h3><?= $total_usuarios ?></h3>
        </div>
        <div class="stat-box">
            <i class="fas fa-calendar-alt"></i>
            <span>Citas Totales</span>
            <h3><?= $total_reservas ?></h3>
        </div>
        <div class="stat-box" style="border-color: #d4a373;"> <i class="fas fa-coins" style="color: #b7966b;"></i>
            <span>Ingresos Previstos</span>
            <h3><?= (int)$suma_total ?>€</h3>
        </div>
    </div>

    <div class="table-card">
        <h2 style="font-size: 1.1rem; margin-bottom: 20px; color: var(--gold-text);">Próximas Reservas</h2>
        <table>
            <thead>
                <tr>
                    <th>CLIENTA</th>
                    <th>SERVICIO</th>
                    <th>FECHA</th>
                    <th>HORA</th>
                    <th>ESTADO</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($proximas_reservas as $r): ?>
                <tr>
                    <td><strong><?= esc($r['cliente']) ?></strong></td>
                    <td><?= esc($r['servicio']) ?></td>
                    <td><?= date('d/m/Y', strtotime($r['fecha'])) ?></td>
                    <td>
                        <?= substr($r['hora'], 0, 5) ?> hs
                    </td>
                    <td>
                        <span class="status-pill status-<?= strtolower($r['estado']) ?>">
                            <?= strtoupper($r['estado']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</body>
</html>
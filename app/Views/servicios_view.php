<section class="servicios-page">
    <div class="container">
        <h2 class="title-elegance reveal">Nuestra Carta de Servicios</h2>
        
        <div class="filter-buttons reveal">
            <button class="filter-btn active" onclick="filterServices('all', event)">Todos</button>
            <button class="filter-btn" onclick="filterServices('manicura', event)">Manicura</button>
            <button class="filter-btn" onclick="filterServices('pedicura', event)">Pedicura</button>
            <button class="filter-btn" onclick="filterServices('pestanas', event)">Pestañas</button>
            <button class="filter-btn" onclick="filterServices('cejas', event)">Cejas</button>
            <button class="filter-btn" onclick="filterServices('depilacion', event)">Depilación</button>
            <button class="filter-btn" onclick="filterServices('limpieza', event)">Limpieza Facial</button>
            <button class="filter-btn" onclick="filterServices('extras', event)">Extras</button>
        </div>

        <div class="services-list-container">
            <?php if (!empty($servicios)): ?>
                <?php foreach ($servicios as $s): 
                    $catClass = '';
                    $id = $s['id_categoria'];
                    
                    if ($id == 1) $catClass = 'manicura';
                    elseif ($id == 2) $catClass = 'pedicura';
                    elseif ($id == 3) $catClass = 'pestanas';
                    elseif ($id == 4) $catClass = 'cejas';
                    elseif ($id == 5) $catClass = 'depilacion';
                    elseif ($id == 6) $catClass = 'limpieza';
                    elseif ($id == 7) $catClass = 'extras';
                ?>
                    <div class="service-row <?= $catClass ?> reveal">
                        <div class="service-info">
                            <span class="service-name"><?= esc($s['nombre']) ?></span>
                            <span class="service-dot"></span>
                            <span class="service-price"><?= esc($s['precio']) ?>€</span>
                        </div>
                        <p class="service-desc"><?= esc($s['descripcion']) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center">No se han encontrado servicios disponibles.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
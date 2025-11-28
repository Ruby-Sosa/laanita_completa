<div class="container my-5">

    <div class="row justify-content-center">

        <!-- IMAGEN PRINCIPAL -->
        <div class="col-md-5 text-center">
            <div style="
                background:#fff; 
                padding:30px; 
                border-radius:25px; 
                box-shadow:0 0 20px rgba(0,0,0,0.1);
                max-width:430px;
                margin:auto;
            ">
                <img src="<?= base_url($producto->imagen_detalle); ?>"
                     alt="<?= $producto->nombre ?>"
                     class="img-fluid"
                     style="max-height:430px; object-fit:contain;">
            </div>
        </div>

        <!-- INFORMACIÓN -->
        <div class="col-md-7">

            <!-- NOMBRE -->
            <h1 class="fw-bold text-uppercase">
                <?= $producto->nombre ?>
            </h1>

            <!-- DESCRIPCIÓN LARGA -->
            <p class="text-dark" style="font-size:17px;">
                <?= nl2br($producto->descripcion_larga) ?>
            </p>

            <!-- PRESENTACIÓN -->
            <?php if(!empty($producto->presentacion)): ?>
                <p class="fw-bold"><?= $producto->presentacion ?></p>
            <?php endif; ?>

            <!-- PRECIO -->
            <h3 class="fw-bold text-success mb-4">
                $<?= number_format($producto->precio,2) ?> MXN
            </h3>

            <!-- INGREDIENTES -->
            <?php if(!empty($producto->ingredientes)): ?>
            <div class="p-4 rounded-4 mt-4"
                 style="background:#ffe9c9; border-left:7px solid #ff9900; max-width:600px; margin:auto; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                <h4 class="fw-bold mb-3 text-uppercase" style="color:#d35400;">Ingredientes</h4>
                <p style="font-size:17px; line-height:1.6; color:#5c3c00;">
                    <?= nl2br($producto->ingredientes) ?>
                </p>
            </div>
            <?php endif; ?>

            <!-- TABLA NUTRICIONAL -->
            <?php if(!empty($producto->tabla_nutricional)): ?>
            <div class="p-4 rounded-4 mt-4"
                 style="background:#ffe9c9; border-left:7px solid #ff9900; max-width:600px; margin:auto; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                <h4 class="fw-bold mb-3 text-uppercase" style="color:#d35400;">Tabla Nutricional</h4>
                <div class="text-center">
                    <img src="<?= base_url('assets/img/tablas/'.$producto->tabla_nutricional); ?>" 
                         alt="Tabla Nutricional"
                         class="img-fluid"
                         style="max-height:350px; width:auto; object-fit:contain; border-radius:10px; background:white; padding:10px;">
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>

    <!-- BOTÓN REGRESAR -->
    <div class="text-center mt-5">
        <a href="<?= base_url('lanzamientos'); ?>" 
           class="btn btn-primary px-4 py-2 fw-bold">
            ⬅ Regresar a lanzamientos
        </a>
    </div>

    <!-- PRODUCTOS RELACIONADOS -->
    <?php if (!empty($relacionados)): ?>
    <div class="container my-5">
        <h2 class="text-center fw-bold mb-4">TE PUEDE INTERESAR</h2>
        <div class="row justify-content-center g-4">
            <?php foreach($relacionados as $r): ?>
            <div class="col-md-3">
                <div class="card shadow-lg border-0 rounded-4 h-100 p-3 text-center">
                    <img src="<?= base_url($r->imagen_url); ?>" 
                         class="img-fluid mb-3 rounded-3" style="height:180px; object-fit:contain;">
                    <h5 class="fw-bold"><?= $r->nombre; ?></h5>
                    <p class="text-muted small"><?= substr($r->descripcion, 0, 60).'...'; ?></p>
                    <p class="fw-bold text-success">$<?= number_format($r->precio,2); ?></p>
                    <a href="<?= base_url('lanzamientos/detalle/'.$r->id); ?>" 
                       class="btn btn-warning w-100 text-white fw-bold rounded-pill">
                        Ver más
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</div>

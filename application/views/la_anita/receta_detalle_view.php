<div class="container my-5">
    <div class="row justify-content-center">

        <!-- IMAGEN PRINCIPAL -->
        <div class="col-md-5 text-center">
            <div style="
                background:#fff; 
                padding:20px; 
                border-radius:25px; 
                box-shadow:0 0 20px rgba(0,0,0,0.1);
                max-width:500px;
                height:450px;
                margin:auto;
                display:flex;
                justify-content:center;
                align-items:center;
            ">
                <img src="<?= base_url($receta->imagen_url); ?>"
                     alt="<?= $receta->titulo ?>"
                     class="img-fluid"
                     style="max-height:100%; width:auto; object-fit:contain; border-radius:15px;">
            </div>
        </div>

        <!-- INFORMACIÓN -->
        <div class="col-md-7">

            <!-- NOMBRE -->
            <h1 class="fw-bold text-uppercase text-warning mb-2">
                <?= $receta->titulo ?>
            </h1>

            <!-- SUBTÍTULO -->
            <?php if(!empty($receta->subtitulo)): ?>
                <h4 class="text-muted mb-2">
                    <?= $receta->subtitulo ?>
                </h4>
            <?php endif; ?>

            <!-- DESCRIPCIÓN -->
            <p class="text-dark" style="font-size:17px; line-height:1.5; margin-bottom:10px;">
                <?= nl2br($receta->descripcion_larga ?? $receta->descripcion) ?>
            </p>

            <!-- AUTOR Y FECHA -->
            <p class="mb-2" style="color:white;">
                <?php if(!empty($receta->autor)): ?>
                    <strong>Autor:</strong> <?= $receta->autor ?><br>
                <?php endif; ?>
                <?php if(!empty($receta->fecha)): ?>
                    <strong>Publicado el:</strong> <?= date("d/m/Y", strtotime($receta->fecha)) ?>
                <?php endif; ?>
            </p>

            <!-- INGREDIENTES -->
            <?php if(!empty($receta->ingredientes)): ?>
                <div class="p-4 rounded-4 mt-3"
                     style="background:#ffe9c9; border-left:7px solid #ff9900; max-width:600px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                    <h4 class="fw-bold mb-2 text-uppercase" style="color:#5c3c00;">Ingredientes</h4>
                    <p style="font-size:17px; line-height:1.5; color:#5c3c00; margin-bottom:0;">
                        <?= nl2br($receta->ingredientes) ?>
                    </p>
                </div>
            <?php endif; ?>

            <!-- PREPARACIÓN -->
            <?php if(!empty($receta->preparacion)): ?>
                <div class="p-4 rounded-4 mt-3"
                     style="background:#e0f0ff; border-left:7px solid #007acc; max-width:600px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                    <h4 class="fw-bold mb-2 text-uppercase" style="color:#003366;">Preparación</h4>
                    <p style="font-size:17px; line-height:1.5; color:#003366; margin-bottom:0;">
                        <?= nl2br($receta->preparacion) ?>
                    </p>
                </div>
            <?php endif; ?>

            <!-- BOTÓN DE REGRESO -->
            <div class="text-center mt-3">
                <a href="<?= base_url('recetas'); ?>" 
                   class="btn btn-warning px-4 py-2 fw-bold rounded-pill">
                    ⬅ Regresar a recetas
                </a>
            </div>

        </div>
    </div>
</div>

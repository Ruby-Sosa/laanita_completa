<div class="container my-5">

    <!-- Título -->
    <h2 class="text-center fw-bold mb-4 text-warning">Nuestros Productos</h2>
    <p class="text-center text-white mb-5">
        Descubre la variedad de condimentos, salsas y sabores que hacen de 
        <strong>La Anita</strong> una tradición yucateca incomparable.
    </p>

    <!-- Grid de productos -->
    <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">

        <?php if (!empty($productos)): ?>
            <?php foreach ($productos as $producto): ?>

                <div class="col mb-4 d-flex justify-content-center">

                    <!-- Card -->
                    <div class="card text-center shadow-lg border-0 rounded-4 h-100 redondeado-total"
                         style="max-width: 280px; overflow:hidden;">

                        <!-- Imagen -->
                        <div class="d-flex justify-content-center align-items-center redondeado-arriba"
                             style="height: 220px; background: #fff; overflow:hidden;">
                            <img 
                                src="<?= base_url($producto->imagen_url); ?>"
                                alt="<?= $producto->nombre; ?>"
                                class="img-fluid img-redondeada"
                                style="max-height:200px; object-fit:contain;">
                        </div>

                        <!-- Cuerpo -->
                        <div class="card-body bg-light rounded-bottom-4">

                            <h5 class="card-title text-danger fw-bold mb-2">
                                <?= $producto->nombre; ?>
                            </h5>

                            <p class="card-text text-muted mb-2">
                                <?= $producto->descripcion; ?>
                            </p>

                            <span class="badge bg-warning text-dark mb-3">
                                <?= $producto->categoria; ?>
                            </span>

                            <p class="text-success fw-bold mb-3">
                                $<?= number_format($producto->precio, 2); ?>
                            </p>

                            <a href="<?= base_url('productos/detalle/'.$producto->id); ?>"
                               class="btn btn-warning text-white fw-bold px-3 shadow-sm rounded-pill">
                                Ver Detalles
                            </a>
                        </div>

                    </div>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12 text-center">
                <p class="text-muted">No hay productos disponibles en este momento.</p>
            </div>

        <?php endif; ?>

    </div>

    <div class="bg-warning text-white text-center py-4 mt-5 shadow-lg rounded-3">
        <h3 class="fw-bold">¡El sabor de Yucatán en cada producto!</h3>
    </div>

</div>

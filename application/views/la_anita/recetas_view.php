<div class="container mt-5">

  <!-- Título -->
  <h2 class="text-center fw-bold text-warning mb-4">Nuestras Recetas</h2>
  <p class="text-center text-light mb-5">
    Descubre platillos deliciosos con el toque único de <strong>La Anita</strong>.
  </p>

  <div class="row justify-content-center">

    <?php if (!empty($recetas)): ?>
      <?php foreach ($recetas as $receta): ?>

        <div class="col-md-4 mb-4 d-flex justify-content-center">
          <!-- Card con bordes redondeados uniformes -->
          <div class="card shadow-lg border-0 rounded-4 h-100" style="max-width: 280px; overflow: hidden;">

            <!-- Imagen -->
            <div class="d-flex justify-content-center align-items-center" style="height: 180px; background: #fff;">
              <img 
                src="<?= base_url($receta->imagen_url); ?>" 
                alt="<?= htmlspecialchars($receta->titulo, ENT_QUOTES, 'UTF-8'); ?>"
                class="img-fluid"
                style="width: 100%; height: 100%; object-fit: cover;">
            </div>

            <!-- Cuerpo -->
            <div class="card-body text-center bg-light">
              <h5 class="card-title text-danger fw-bold mb-2">
                <?= htmlspecialchars($receta->titulo, ENT_QUOTES, 'UTF-8'); ?>
              </h5>

              <p class="card-text text-muted small mb-3">
                <?= htmlspecialchars($receta->descripcion, ENT_QUOTES, 'UTF-8'); ?>
              </p>

              <!-- Botón de detalle -->
              <a href="<?= base_url('recetas/detalle/' . $receta->id); ?>"
                 class="btn btn-warning text-white fw-bold px-3 shadow-sm">
                Ver receta
              </a>
            </div>

          </div>
        </div>

      <?php endforeach; ?>
    <?php else: ?>
      <div class="col-12 text-center">
        <p class="text-muted">No hay recetas disponibles en este momento.</p>
      </div>
    <?php endif; ?>

  </div>
</div>

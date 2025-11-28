<div class="container my-5">
  
  <!-- Título -->
  <h2 class="text-center fw-bold mb-4 text-warning">Nuevos Lanzamientos de La Anita</h2>
  <p class="text-center text-white mb-5">
    Conoce nuestras más recientes creaciones que combinan tradición y sabor yucateco.
  </p>

  <!-- Grid de lanzamientos -->
  <div class="row justify-content-center">
    <?php if (!empty($lanzamientos)): ?>
      <?php foreach ($lanzamientos as $p): ?>
        <div class="col-md-4 col-lg-3 mb-4 d-flex justify-content-center">
          
          <div class="card border-0 shadow-lg rounded-4 h-100 redondeado-total"
               style="max-width: 280px; overflow:hidden;">
            
            <!-- Imagen -->
            <div class="d-flex justify-content-center align-items-center redondeado-arriba" 
                 style="height: 220px; background: #fff; overflow:hidden;">
              
              <img 
                src="<?= base_url($p->imagen_url); ?>" 
                alt="<?= htmlspecialchars($p->nombre, ENT_QUOTES, 'UTF-8'); ?>"
                class="img-fluid img-redondeada"
                style="max-height: 200px; object-fit: contain;">
            </div>

            <!-- Cuerpo -->
            <div class="card-body text-center bg-light rounded-bottom-4">

              <h5 class="card-title text-danger fw-bold mb-2">
                <?= htmlspecialchars($p->nombre, ENT_QUOTES, 'UTF-8'); ?>
              </h5>

              <p class="card-text text-muted small mb-3">
                <?= htmlspecialchars($p->descripcion, ENT_QUOTES, 'UTF-8'); ?>
              </p>

              <!-- Categoría -->
              <span class="badge bg-warning text-dark mb-2">
                <?= htmlspecialchars($p->categoria, ENT_QUOTES, 'UTF-8'); ?>
              </span>

              <!-- Precio -->
              <p class="fw-bold text-success mb-3">
                $<?= number_format($p->precio, 2); ?>
              </p>

              <!-- BOTÓN -->
              <a href="<?= base_url('lanzamientos/detalle/' . $p->id); ?>" 
                 class="btn btn-warning text-white fw-bold px-3 shadow-sm rounded-pill">
                 Ver más
              </a>

            </div>

          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="text-center text-muted">No hay lanzamientos disponibles en este momento.</p>
    <?php endif; ?>
  </div>

  <!-- Sección inferior decorativa -->
  <div class="bg-orange text-white text-center py-4 mt-5 shadow-lg rounded-3">
    <h3 class="fw-bold">¡Descubre el sabor del futuro con La Anita!</h3>
  </div>

</div>

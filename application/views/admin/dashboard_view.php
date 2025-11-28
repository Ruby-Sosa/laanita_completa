<div class="content-wrapper">
  <!-- Encabezado de la página -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2 align-items-center">
        <div class="col-sm-6">
          <h1 class="m-0 fw-bold text-danger">
            <i class="fas fa-chart-line me-2"></i>Panel de Control
          </h1>
          <p class="text-muted mb-0">Bienvenida al sistema administrativo de <strong>La Anita</strong></p>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?php echo base_url('admin'); ?>">Inicio</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Contenido principal -->
  <section class="content">
    <div class="container-fluid">

      <!-- Tarjetas de métricas -->
      <div class="row g-3">
        <!-- Productos -->
        <div class="col-xl-3 col-md-6 col-12">
          <div class="small-box shadow-sm" style="background-color:#ffca28; color:#212529; border-radius:12px;">
            <div class="inner">
              <h3>120</h3>
              <p>Productos Activos</p>
            </div>
            <div class="icon"><i class="fas fa-pepper-hot"></i></div>
            <a href="<?php echo base_url('admin/productos'); ?>" class="small-box-footer text-dark">
              Ver productos <i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>

        <!-- Lanzamientos -->
        <div class="col-xl-3 col-md-6 col-12">
          <div class="small-box shadow-sm" style="background-color:#e53935; color:white; border-radius:12px;">
            <div class="inner">
              <h3>8</h3>
              <p>Nuevos Lanzamientos</p>
            </div>
            <div class="icon"><i class="fas fa-fire"></i></div>
            <a href="#" class="small-box-footer text-white">
              Ver lanzamientos <i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>

        <!-- Recetas -->
        <div class="col-xl-3 col-md-6 col-12">
          <div class="small-box shadow-sm" style="background-color:#43a047; color:white; border-radius:12px;">
            <div class="inner">
              <h3>35</h3>
              <p>Recetas Registradas</p>
            </div>
            <div class="icon"><i class="fas fa-utensils"></i></div>
            <a href="#" class="small-box-footer text-white">
              Ver recetas <i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>

        <!-- Usuarios -->
        <div class="col-xl-3 col-md-6 col-12">
          <div class="small-box shadow-sm bg-info text-white" style="border-radius:12px;">
            <div class="inner">
              <h3>12</h3>
              <p>Administradores</p>
            </div>
            <div class="icon"><i class="fas fa-users-cog"></i></div>
            <a href="#" class="small-box-footer text-white">
              Ver usuarios <i class="fas fa-arrow-circle-right"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Gráfica de resumen -->
      <div class="card shadow-sm mt-3">
        <div class="card-header bg-danger text-white">
          <h3 class="card-title">
            <i class="fas fa-chart-pie me-2"></i>Resumen General
          </h3>
        </div>
        <div class="card-body" style="height:320px;">
          <canvas id="graficoProductos"></canvas>
        </div>
      </div>

    </div>
  </section>
</div>

<!-- Script para gráfico -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('graficoProductos').getContext('2d');
  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: ['Productos', 'Recetas', 'Lanzamientos', 'Usuarios'],
      datasets: [{
        data: [120, 35, 8, 12],
        backgroundColor: ['#ffca28', '#43a047', '#e53935', '#29b6f6'],
        hoverOffset: 10
      }]
    },
    options: {
      plugins: {
        legend: {
          position: 'bottom',
          labels: {
            color: '#333',
            font: { size: 14 }
          }
        }
      },
      responsive: true,
      maintainAspectRatio: false
    }
  });
</script>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= isset($titulo_pagina) ? $titulo_pagina : 'La Anita'; ?></title>

  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Merienda:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/la_anita_style.css'); ?>">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm">
  <div class="container">

    <!-- Logo -->
    <a class="navbar-brand" href="<?= base_url(); ?>">
      <img src="<?= base_url('assets/img/Anila_Logo.png'); ?>" 
           alt="La Anita"
           style="height: 100px; width: auto;"
           class="me-2">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <!-- Menú dinámico -->
        <?php if (!empty($menu_items)): ?>
          <?php foreach ($menu_items as $item): ?>
            <li class="nav-item">
              <a class="nav-link <?= (isset($titulo_pagina) && $titulo_pagina == $item->titulo) ? 'active text-yellow' : ''; ?>"
                 href="<?= base_url($item->url); ?>">
                <?= $item->titulo; ?>
              </a>
            </li>
          <?php endforeach; ?>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>

<main class="mt-5 pt-5">

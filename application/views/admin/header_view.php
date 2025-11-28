<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>La Anita - Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Fuentes e íconos -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700&display=fallback">
  <link rel="stylesheet" href="<?php echo base_url('plugins/fontawesome-free/css/all.min.css'); ?>">
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">

  <!-- Plugins de AdminLTE -->
  <link rel="stylesheet" href="<?php echo base_url('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo base_url('plugins/icheck-bootstrap/icheck-bootstrap.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo base_url('plugins/jqvmap/jqvmap.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo base_url('dist/css/adminlte.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo base_url('plugins/overlayScrollbars/css/OverlayScrollbars.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo base_url('plugins/daterangepicker/daterangepicker.css'); ?>">
  <link rel="stylesheet" href="<?php echo base_url('plugins/summernote/summernote-bs4.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo base_url('assets/css/estilos_admin.css'); ?>">

  <!-- Estilo personalizado -->
  <style>


/* --- NAVBAR AZUL CORPORATIVO--- */

.navbar-laanita {
  background: linear-gradient(90deg, #0077B6, #009FE3);
  color: white !important;
  font-weight: 500;
  border-bottom: 2px solid #005f99;
}

.navbar-laanita .nav-link {
  color: white !important;
  font-weight: 600;
}

.navbar-laanita .nav-link:hover {
  color: #ffdd00 !important; /* Dorado La Anita */
  background-color: rgba(255, 255, 255, 0.15);
  border-radius: 5px;
  transition: all 0.3s ease;
}

.navbar-laanita .dropdown-menu {
  border-radius: 10px;
  animation: fadeIn 0.25s ease-in-out;
}

.brand-logo {
  height: 35px;
  margin-right: 8px;
  vertical-align: middle;
}

  /* ---  BOTÓN USUARIO (ADMINISTRADOR)--- */
.user-menu > .nav-link {
  background: linear-gradient(45deg, #005f99, #009FE3);
  border-radius: 25px;
  padding: 4px 12px;
  transition: all 0.3s ease;
  color: #fff !important;
  font-weight: 600;
}

.user-menu > .nav-link:hover {
  transform: translateY(-2px);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
  background: linear-gradient(45deg, #006fbf, #00bfff);
}

 /* ---  MENÚ DESPLEGABLE DE USUARIO--- */
   
.user-menu .dropdown-menu {
  border-radius: 12px;
  overflow: hidden;
  min-width: 220px;
  border: none;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
  animation: fadeIn 0.3s ease-in-out;
}

/* Cabecera azul del menú desplegable */
.user-header {
  background: linear-gradient(45deg, #0077B6, #009FE3);
  color: white;
  padding: 15px;
  text-align: center;
  border-bottom: 3px solid #00BFFF;
}

.user-header p {
  margin-bottom: 0;
  font-weight: bold;
}

.user-header small {
  font-size: 0.85rem;
  opacity: 0.9;
}

/* Opciones dentro del menú */
.user-menu .dropdown-item {
  font-weight: 500;
  color: #333;
  transition: all 0.2s ease;
}

.user-menu .dropdown-item:hover {
  background-color: rgba(0, 159, 227, 0.1);
  color: #0077B6;
}

  /* --- SIDEBAR (MENÚ LATERAL)--- */
.main-sidebar {
  background: linear-gradient(180deg, #0077B6 0%, #009FE3 100%) !important;
  color: white !important;
  transition: all 0.3s ease-in-out;
}

/* Cabecera del sidebar con logo */
.brand-link {
  background: linear-gradient(90deg, #0077B6, #009FE3) !important;
  text-align: center;
  border-bottom: 2px solid #005f99;
  padding: 20px 10px;
}

.brand-link img {
  max-width: 200px; /* Logo más grande */
  transition: transform 0.3s ease;
}

.brand-link img:hover {
  transform: scale(1.05);
}

.brand-link .brand-text {
  color: #ffffff !important;
  font-weight: 600;
  font-size: 1.3rem;
  margin-top: 5px;
  display: inline-block;
  letter-spacing: 0.5px;
}

   /* --- PANEL DE USUARIO EN SIDEBAR--- */
.sidebar .user-panel .info a {
  color: #fff !important;
  font-weight: 500;
}

.sidebar .user-panel .info a:hover {
  color: #ffdd00 !important; /* Dorado */
}

  /* ---  MENÚS DEL SIDEBAR--- */

.nav-sidebar > .nav-item > .nav-link {
  color: #ffffff !important;
  transition: all 0.3s ease;
}

.nav-sidebar > .nav-item > .nav-link:hover {
  background-color: rgba(255, 255, 255, 0.15) !important;
  color: #ffdd00 !important;
  border-radius: 5px;
}

.sidebar-dark-info .nav-sidebar > .nav-item > .nav-link.active,
.nav-sidebar > .nav-item > .nav-link.active {
  background-color: #ffdd00 !important;
  color: #1a1a1a !important;
  font-weight: bold;
}

.nav-icon {
  color: #ffffff !important;
}

   /* --- BUSCADOR EN SIDEBAR--- */
.btn-sidebar {
  background-color: #00aaff !important;
  color: #fff !important;
}

.form-control-sidebar {
  background-color: rgba(255, 255, 255, 0.15);
  border: none;
  color: #fff;
}

.form-control-sidebar::placeholder {
  color: rgba(255, 255, 255, 0.8);
}

.small-box .inner h3,
.small-box .inner p {
  color: #fff !important; /* texto blanco */
}

.small-box .inner p {
  font-size: 1.1rem;
  margin-top: 5px;
}

/* === ENCABEZADO DE TARJETA  === */
.card-header.bg-danger,
.card-header.bg-danger .card-title {
  color: #fff !important; /* texto blanco */
  font-weight: 600;
  letter-spacing: 0.5px;
}

.card-header.bg-danger i {
  color: #fff !important; /* ícono blanco también */
  margin-right: 6px;
}

    /* --- ANIMACIÓN --- */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-5px); }
  to { opacity: 1; transform: translateY(0); }
}

  </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar principal -->
  <nav class="main-header navbar navbar-expand navbar-laanita shadow-sm">
    <!-- Botón menú lateral -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link text-white" data-widget="pushmenu" href="#" role="button">
          <i class="fas fa-bars"></i>
        </a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="<?php echo base_url('admin'); ?>" class="nav-link">Inicio</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contacto</a>
      </li>
    </ul>

    <!-- Sección derecha -->
    <ul class="navbar-nav ms-auto">

      <!-- Búsqueda -->
      <li class="nav-item">
        <a class="nav-link" data-widget="navbar-search" href="#" role="button">
          <i class="fas fa-search"></i>
        </a>
        <div class="navbar-search-block">
          <form class="form-inline">
            <div class="input-group input-group-sm">
              <input class="form-control form-control-navbar" type="search" placeholder="Buscar..." aria-label="Search">
              <div class="input-group-append">
                <button class="btn btn-navbar" type="submit"><i class="fas fa-search"></i></button>
                <button class="btn btn-navbar" type="button" data-widget="navbar-search"><i class="fas fa-times"></i></button>
              </div>
            </div>
          </form>
        </div>
      </li>

      <!-- Notificaciones -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-bell"></i>
          <span class="badge badge-warning navbar-badge">5</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header">5 Notificaciones</span>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item dropdown-footer">Ver todas</a>
        </div>
      </li>

      <!-- Usuario sin imagen -->
      <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link dropdown-toggle fw-bold text-white px-3 py-1 rounded-pill" data-toggle="dropdown">
          <i class="fas fa-user-shield me-1"></i> Administrador
        </a>

        <div class="dropdown-menu dropdown-menu-right shadow-lg border-0 mt-2">
          <div class="user-header">
            <p>Administrador</p>
            <small>Sistema Administrativo La Anita</small>
          </div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-user-cog me-2 text-primary"></i> Perfil
          </a>
          <a href="#" class="dropdown-item">
            <i class="fas fa-cogs me-2 text-info"></i> Configuración
          </a>
          <div class="dropdown-divider"></div>
          <a href="<?php echo base_url('login/logout'); ?>" class="dropdown-item text-danger fw-bold">
            <i class="fas fa-sign-out-alt me-2"></i> Cerrar sesión
          </a>
        </div>
      </li>

    </ul>
  </nav>

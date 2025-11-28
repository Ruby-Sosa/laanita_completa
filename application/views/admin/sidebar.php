<aside class="main-sidebar sidebar-dark-info elevation-4">
    <!-- Logo -->
    <a href="<?php echo base_url('admin'); ?>" class="brand-link">
        <img src="<?php echo base_url('assets/img/Anila_Logo.png'); ?>"  
        alt="Logo" 
        class="img-fluid mb-3"
        style="max-width: 100px; ">
             
           
        <span class="brand-text font-weight-light">La Anita</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Usuario -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?php echo base_url('assets/adminlte/dist/img/user2-160x160.jpg'); ?>" 
                     class="img-circle elevation-2" 
                     alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">Administrador</a>
            </div>
        </div>

        <!-- Buscador -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Buscar..." aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menú -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="<?php echo base_url('admin'); ?>" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Secciones -->
                <li class="nav-item">
                    <a href="<?php echo base_url('admin/secciones'); ?>" class="nav-link">
                         <i class="nav-icon fas fa-list"></i>
                         <p>Secciones</p>
                     </a>
                </li>

                <li class="nav-item">
                     <a href="<?php echo base_url('admin/productos'); ?>" class="nav-link">
                         <i class="nav-icon fas fa-box"></i>
                         <p>Productos</p>
                    </a>
                </li>


            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>

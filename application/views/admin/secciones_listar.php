<div class="content-wrapper">

    <!-- ENCABEZADO -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 fw-bold text-danger">
                        <i class="fas fa-folder-open me-2"></i>Secciones
                    </h1>
                    <p class="text-muted mb-0">
                        Gestión de secciones del sitio web de <strong>La Anita</strong>
                    </p>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('admin'); ?>">Inicio</a>
                        </li>
                        <li class="breadcrumb-item active">Secciones</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTENIDO -->
    <section class="content">
        <div class="container-fluid">

            <div class="card shadow-sm">

                <!-- HEADER TABLA -->
                <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title fw-bold">
                        <i class="fas fa-list-alt me-2"></i>Listado de Secciones
                    </h3>

                    <div>
                        <button class="btn btn-success btn-sm me-2" data-toggle="modal" data-target="#modalAgregar">
                            <i class="fas fa-plus-circle me-1"></i>Agregar
                        </button>

                        <button id="btnRecargar" class="btn btn-info btn-sm">
                            <i class="fas fa-sync-alt me-1"></i>Recargar
                        </button>
                    </div>
                </div>

                <!-- TABLA -->
                <div class="card-body">
                    <table id="tablaSecciones" class="table table-bordered table-hover text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre de la Sección</th>
                                <th>Slug</th>
                                <th>Estatus</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($secciones as $s): ?>
                                <tr>
                                    <td><?= $s->id ?></td>
                                    <td><?= $s->nombre_seccion ?></td>
                                    <td><?= $s->slug ?></td>

                                    <td>
                                        <span class="badge <?= $s->estatus == 1 ? 'bg-success' : 'bg-secondary' ?>">
                                            <?= $s->estatus == 1 ? 'Activo' : 'Inactivo' ?>
                                        </span>
                                    </td>

                                    <td>
                                        <button class="btn btn-warning btn-sm btnEditarSeccion"
                                            data-id="<?= $s->id ?>"
                                            data-nombre="<?= $s->nombre_seccion ?>"
                                            data-slug="<?= $s->slug ?>"
                                            data-estatus="<?= $s->estatus ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <button class="btn btn-danger btn-sm btnEliminarSeccion"
                                            data-id="<?= $s->id ?>"
                                            data-nombre="<?= $s->nombre_seccion ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- MODAL AGREGAR -->
<div class="modal fade" id="modalAgregar" tabindex="-1">
  <div class="modal-dialog">
    <form id="formAgregar" class="modal-content">

      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Agregar sección</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">

        <div class="form-group mb-2">
          <label>Nombre</label>
          <input class="form-control" name="nombre_seccion" required>
        </div>

        <div class="form-group mb-2">
          <label>Slug</label>
          <input class="form-control" name="slug" required>
        </div>

        <div class="form-group">
          <label>Estatus</label>
          <select class="form-control" name="estatus">
            <option value="1">Activo</option>
            <option value="0">Inactivo</option>
          </select>
        </div>

      </div>

      <div class="modal-footer">
        <button class="btn btn-success">Guardar</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
      </div>

    </form>
  </div>
</div>


<!-- MODAL EDITAR -->
<div class="modal fade" id="modalEditar" tabindex="-1">
  <div class="modal-dialog">
    <form id="formEditar" class="modal-content">

      <div class="modal-header bg-warning">
        <h5 class="modal-title">Editar sección</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">

        <input type="hidden" name="id" id="editId">

        <div class="form-group mb-2">
          <label>Nombre</label>
          <input class="form-control" name="nombre_seccion" id="editNombre" required>
        </div>

        <div class="form-group mb-2">
          <label>Slug</label>
          <input class="form-control" name="slug" id="editSlug" required>
        </div>

        <div class="form-group">
          <label>Estatus</label>
          <select class="form-control" name="estatus" id="editEstatus">
            <option value="1">Activo</option>
            <option value="0">Inactivo</option>
          </select>
        </div>

      </div>

      <div class="modal-footer">
        <button class="btn btn-warning">Actualizar</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
      </div>

    </form>
  </div>
</div>


<!-- MODAL ELIMINAR -->
<div class="modal fade" id="modalEliminar" tabindex="-1">
  <div class="modal-dialog">
    <form id="formEliminar" class="modal-content">

      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Eliminar sección</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">
        ¿Deseas eliminar la sección <strong id="delNombre"></strong>?
      </div>

      <div class="modal-footer">
        <button class="btn btn-danger">Eliminar</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
      </div>

    </form>
  </div>
</div>


<!-- JAVASCRIPT -->
<script>

/*********** RECARGAR TABLA ***********/
function recargarTabla() {
    fetch("<?= base_url('admin/secciones/recargar'); ?>")
        .then(r => r.json())
        .then(data => {

            let tbody = '';

            data.forEach(s => {
                tbody += `
                    <tr>
                        <td>${s.id}</td>
                        <td>${s.nombre_seccion}</td>
                        <td>${s.slug}</td>
                        <td>
                            <span class="badge ${s.estatus == 1 ? 'bg-success' : 'bg-secondary'}">
                                ${s.estatus == 1 ? 'Activo' : 'Inactivo'}
                            </span>
                        </td>

                        <td>
                            <button class="btn btn-warning btn-sm btnEditarSeccion"
                                data-id="${s.id}"
                                data-nombre="${s.nombre_seccion}"
                                data-slug="${s.slug}"
                                data-estatus="${s.estatus}">
                                <i class="fas fa-edit"></i>
                            </button>

                            <button class="btn btn-danger btn-sm btnEliminarSeccion"
                                data-id="${s.id}"
                                data-nombre="${s.nombre_seccion}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>`;
            });

            document.querySelector('#tablaSecciones tbody').innerHTML = tbody;

            activarBotones();
        });
}


/*********** ACTIVAR BOTONES ***********/
function activarBotones() {

    // EDITAR
    document.querySelectorAll('.btnEditarSeccion').forEach(btn => {
        btn.onclick = function () {

            document.getElementById('editId').value = this.dataset.id;
            document.getElementById('editNombre').value = this.dataset.nombre;
            document.getElementById('editSlug').value = this.dataset.slug;
            document.getElementById('editEstatus').value = this.dataset.estatus;

            $('#modalEditar').modal('show');
        };
    });

    // ELIMINAR
    document.querySelectorAll('.btnEliminarSeccion').forEach(btn => {
        btn.onclick = function () {

            document.getElementById('delNombre').innerText = this.dataset.nombre;
            document.getElementById('formEliminar').dataset.id = this.dataset.id;

            $('#modalEliminar').modal('show');
        };
    });
}

activarBotones();


/*********** AGREGAR ***********/
document.querySelector('#formAgregar').onsubmit = function(e){
    e.preventDefault();

    fetch("<?= base_url('admin/secciones/agregar'); ?>", {
        method: "POST",
        body: new FormData(this)
    })
    .then(r => r.json())
    .then(res => {
        $('#modalAgregar').modal('hide');
        this.reset();
        recargarTabla();
    });
};


/*********** EDITAR ***********/
document.querySelector('#formEditar').onsubmit = function(e){
    e.preventDefault();

    fetch("<?= base_url('admin/secciones/modificar'); ?>", {
        method: "POST",
        body: new FormData(this)
    })
    .then(r => r.json())
    .then(res => {
        $('#modalEditar').modal('hide');
        recargarTabla();
    });
};


/*********** ELIMINAR ***********/
document.querySelector('#formEliminar').onsubmit = function(e){
    e.preventDefault();

    let id = this.dataset.id;

    fetch("<?= base_url('admin/secciones/eliminar/'); ?>" + id)
        .then(r => r.json())
        .then(res => {
            $('#modalEliminar').modal('hide');
            recargarTabla();
        });
};


/*********** BOTÓN RECARGAR ***********/
document.querySelector('#btnRecargar').onclick = () => recargarTabla();

</script>



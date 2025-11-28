
<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
        <?php echo $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Productos</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('admin'); ?>">Home</a></li>
                        <li class="breadcrumb-item active">Productos</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card shadow">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title fw-bold">Listado de productos</h3>
                    <div>
                        <button id="btnAgregar" class="btn btn-success btn-sm me-2" data-toggle="modal" data-target="#modalAgregar">Agregar</button>
                        <button id="btnRecargar" class="btn btn-info btn-sm">Recargar</button>
                    </div>
                </div>

                <div class="card-body">
                    <table id="tablaProductos" class="table table-bordered table-striped text-center">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Categoría</th>
            <th>Lanzamiento</th>
            <th>Estatus</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($productos as $p): ?>
            <tr>
                <td><?= $p->id ?></td>

                <!-- IMAGEN -->
                <td>
                    <?php if (!empty($p->imagen_url)): ?>
                        <img src="<?= base_url($p->imagen_url) ?>" 
                             style="width:60px; height:60px; object-fit:cover; border-radius:8px;">
                    <?php else: ?>
                        <span class="text-muted">Sin imagen</span>
                    <?php endif; ?>
                </td>

                <td><?= $p->nombre ?></td>
                <td><?= $p->descripcion ?></td>
                <td>$<?= number_format($p->precio, 2) ?></td>

                <td><?= $p->categoria ?? '—' ?></td>

                <!-- ES LANZAMIENTO -->
                <td>
                    <?php if ($p->es_lanzamiento == 1): ?>
                        <span class="badge bg-success">Sí</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">No</span>
                    <?php endif; ?>
                </td>

                <!-- ESTATUS -->
                <td>
                    <?php if ($p->status == 1): ?>
                        <span class="badge bg-primary">Activo</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Inactivo</span>
                    <?php endif; ?>
                </td>

                <!-- ACCIONES -->
                <td>
                    <button class="btn btn-warning btn-sm btnEditar"
                            data-id="<?= $p->id ?>"
                            data-nombre="<?= $p->nombre ?>"
                            data-descripcion="<?= $p->descripcion ?>"
                            data-precio="<?= $p->precio ?>"
                            data-categoria="<?= $p->categoria ?>"
                            data-lanzamiento="<?= $p->es_lanzamiento ?>"
                            data-status="<?= $p->status ?>"
                            data-url="<?= $p->imagen_url ?>">
                        Editar
                    </button>


                    <button class="btn btn-danger btn-sm btnEliminarFila"
                            data-id="<?= $p->id ?>"
                            data-nombre="<?= $p->nombre ?>">
                        Eliminar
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

<!-- Agregar -->
<div class="modal fade" id="modalAgregar" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form action="<?= base_url('admin/productos/agregar'); ?>" 
          method="POST" 
          enctype="multipart/form-data"
          class="modal-content">

      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Agregar producto</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">

        <div class="form-group">
          <label>Nombre</label>
          <input name="nombre" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Descripción</label>
          <textarea name="descripcion" class="form-control" rows="3" required></textarea>
        </div>

        <div class="form-group">
          <label>Precio</label>
          <input name="precio" type="number" step="0.01" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Categoría</label>
          <input name="categoria" class="form-control" required>
        </div>

        <div class="form-group">
          <label>¿Es lanzamiento?</label>
          <select name="es_lanzamiento" class="form-control">
            <option value="0">No</option>
            <option value="1">Sí</option>
          </select>
        </div>

        <div class="form-group">
            <label>Imagen (URL)</label>
            <input type="text" name="imagen_url" class="form-control" placeholder="https://ejemplo.com/imagen.jpg">
        </div>



        <div class="form-group">
          <label>Estatus</label>
          <select name="status" class="form-control">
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


 <!-- modificar -->
<div class="modal fade" id="modalModificar" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form action="<?= base_url('admin/productos/modificar'); ?>" 
          method="POST" 
          enctype="multipart/form-data"
          class="modal-content">

      <div class="modal-header bg-warning">
        <h5 class="modal-title">Modificar producto</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">

        <input type="hidden" name="id" id="modId">

        <div class="form-group">
          <label>Nombre</label>
          <input name="nombre" id="modNombre" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Descripción</label>
          <textarea name="descripcion" id="modDescripcion" class="form-control" rows="3" required></textarea>
        </div>

        <div class="form-group">
          <label>Precio</label>
          <input name="precio" id="modPrecio" type="number" step="0.01" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Categoría</label>
          <input name="categoria" id="modCategoria" class="form-control" required>
        </div>

        <div class="form-group">
          <label>¿Es lanzamiento?</label>
          <select name="es_lanzamiento" id="modLanzamiento" class="form-control">
            <option value="0">No</option>
            <option value="1">Sí</option>
          </select>
        </div>

        <div class="form-group">
            <label>Imagen (URL)</label>
            <input type="text" name="imagen_url" id="modUrl" class="form-control">
        </div>


        <div class="form-group">
          <label>Estatus</label>
          <select name="status" id="modStatus" class="form-control">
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


<!-- Eliminar -->
<div class="modal fade" id="modalEliminar" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="formEliminar" method="POST" class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Eliminar producto</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <p>¿Seguro que deseas eliminar el producto <strong id="delNombre"></strong>?</p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-danger btn-sm btnEliminarFila"
        data-id="<?= $p->id ?>"
        data-nombre="<?= $p->nombre ?>">
              Eliminar
          </button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
      </div>
    </form>
  </div>
</div>


<script>
let productoSeleccionado = null;

// Asigna eventos a las filas
function asignarEventosFilas() {
    const filas = document.querySelectorAll('#tablaProductos tbody tr');

    filas.forEach(row => {
        row.addEventListener('click', () => {
            document.querySelectorAll('#tablaProductos tbody tr')
                .forEach(r => r.classList.remove('table-active'));

            row.classList.add('table-active');

            productoSeleccionado = {
                id: row.children[0].innerText,
                nombre: row.children[1].innerText,
                descripcion: row.children[2].innerText,
                precio: row.children[3].innerText.replace('$', '').trim(),
                statusTexto: row.children[4].innerText.trim()
            };

            document.getElementById('btnModificar').disabled = false;
            document.getElementById('btnEliminar').disabled = false;
        });
    });
}

// Activarlo al inicio
asignarEventosFilas();

//  RECARGAR 
document.getElementById('btnRecargar').addEventListener('click', function() {
    fetch('<?php echo base_url('admin/Productos/recargar'); ?>')
        .then(res => res.json())
        .then(data => {
            let tbody = '';
            data.forEach(p => {
                tbody += `
                    <tr>
                        <td>${p.id}</td>
                        <td>${p.nombre}</td>
                        <td>${p.descripcion}</td>
                        <td>$${parseFloat(p.precio).toFixed(2)}</td>
                        <td>${p.status == 1 ? 'Activo' : 'Inactivo'}</td>
                    </tr>
                `;
            });

            document.querySelector('#tablaProductos tbody').innerHTML = tbody;
            productoSeleccionado = null;
            document.getElementById('btnModificar').disabled = true;
            document.getElementById('btnEliminar').disabled = true;

            asignarEventosFilas();
        })
        .catch(err => console.error(err));
});

// EDITAR
document.querySelectorAll('.btnEditar').forEach(btn => {
    btn.addEventListener('click', function () {

        document.getElementById('modId').value = this.dataset.id;
        document.getElementById('modNombre').value = this.dataset.nombre;
        document.getElementById('modDescripcion').value = this.dataset.descripcion;
        document.getElementById('modPrecio').value = this.dataset.precio;
        document.getElementById('modCategoria').value = this.dataset.categoria;
        document.getElementById('modLanzamiento').value = this.dataset.lanzamiento;
        document.getElementById('modStatus').value = this.dataset.status;
        document.getElementById('modUrl').value = this.dataset.url; // ← NUEVO

        $('#modalModificar').modal('show');
    });
});


// BOTONES ELIMINAR POR FILA
document.querySelectorAll('.btnEliminarFila').forEach(btn => {
    btn.addEventListener('click', function (e) {
        e.preventDefault();

        const id = this.dataset.id;
        const fila = this.closest('tr');

        if (!confirm("¿Seguro que deseas eliminar este producto?")) {
            return;
        }

        fetch("<?= base_url('admin/productos/eliminar/') ?>" + id, {
            method: "POST"
        })
        .then(res => res.text())
        .then(res => {
            // Si la respuesta es OK, quita la fila de la tabla
            fila.remove();

            // Opcional: puedes mostrar un mensajito
            alert("Producto eliminado correctamente.");
        })
        .catch(error => console.log(error));
    });
});
</script>

<div class="container mt-4">

    <h3 class="mb-4">Resultados para: <strong><?= html_escape($query); ?></strong></h3>

    <!-- Productos -->
    <?php if (!empty($productos)) : ?>
        <h4>Productos</h4>
        <ul class="list-group mb-4">
        <?php foreach ($productos as $p) : ?>
            <li class="list-group-item">
                <strong><?= $p->nombre; ?></strong>
                <br>
                <small><?= $p->descripcion; ?></small>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <!-- Secciones -->
    <?php if (!empty($secciones)) : ?>
        <h4>Secciones</h4>
        <ul class="list-group mb-4">
        <?php foreach ($secciones as $s) : ?>
            <li class="list-group-item">
                <strong><?= $s->titulo; ?></strong>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <!-- Usuarios -->
    <?php if (!empty($usuarios)) : ?>
        <h4>Administradores</h4>
        <ul class="list-group mb-4">
        <?php foreach ($usuarios as $u) : ?>
            <li class="list-group-item">
                <strong><?= $u->nombre; ?></strong>
                <br>
                <small><?= $u->email; ?></small>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (empty($productos) && empty($secciones) && empty($usuarios)) : ?>
        <p class="text-muted">No se encontraron resultados.</p>
    <?php endif; ?>

</div>

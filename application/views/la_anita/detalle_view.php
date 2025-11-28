<div class="container my-5">

    <h1 class="fw-bold text-center mb-4">
        <?= $receta->titulo ?>
    </h1>

    <div class="text-center mb-4">
        <img src="<?= base_url('assets/img/recetas/' . $receta->imagen_url); ?>"
             alt="<?= $receta->titulo ?>"
             style="max-width:400px; border-radius:15px;">
    </div>

    <div class="text-center mb-3">
        <strong>Autor:</strong> <?= $receta->autor ?> <br>
        <strong>Fecha:</strong> <?= $receta->fecha ?>
    </div>

    <div class="p-4 bg-light rounded shadow">
        <p style="font-size:18px; line-height:1.6;">
            <?= nl2br($receta->descripcion) ?>
        </p>
    </div>

    <div class="text-center mt-4">
        <a href="<?= base_url('recetas'); ?>"
           class="btn btn-warning fw-bold text-white px-4 py-2">
           ⬅ Regresar a recetas
        </a>
    </div>

</div>

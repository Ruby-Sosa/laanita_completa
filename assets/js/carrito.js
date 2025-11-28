$(document).on("click", ".btn-add-cart", function () {

    let id = $(this).data("id");

    $.post(base_url + "productos/agregar", { id: id }, function (res) {

        let data = JSON.parse(res);

        if (data.success) {

            // Actualizar contador
            $("#cartCounter").text(data.total_items);

            // Recargar mini carrito
            $("#miniCarrito").load(base_url + "carrito/mini");

        }
    });
});

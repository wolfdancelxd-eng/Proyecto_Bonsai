<article class="producto">

    <?php
    // Verifica si el producto tiene una etiqueta (por ejemplo: Nuevo, Oferta, Popular)
    if (!empty($producto["etiqueta"])) {

        // Clase CSS por defecto para la etiqueta
        $clase = "";

        // Si la etiqueta es "Oferta", aplica la clase especial roja
        if ($producto["etiqueta"] == "Oferta") {
            $clase = "oferta";
        }
    ?>

        <!-- Muestra la etiqueta en la esquina de la tarjeta -->
        <span class="etiqueta <?= $clase ?>">
            <?= $producto["etiqueta"] ?>
        </span>

    <?php } ?>

    <!-- Imagen del producto traída desde la base de datos -->
    <img src="<?= $producto["imagen"] ?>" alt="<?= $producto["nombre"] ?>">

    <!-- Contenedor con la información del producto -->
    <div class="info-producto">

        <!-- Nombre y descripción corta -->
        <h3><?= $producto["nombre"] ?></h3>
        <p><?= $producto["detalle"] ?></p>


        <div class="precio-boton">

            <span class="precio">S/ <?= $producto["precio"] ?></span>

            <?php
            // Verifica si hay stock disponible en la base de datos
            if ($producto["stock"] > 0) {
            ?>

                <!-- Formulario oculto que envía los datos del producto a carCompras.php -->
                <form method="POST" action="carCompras.php">

                    <input type="hidden" name="id_producto" value="<?= $producto["id_producto"] ?>">
                    <input type="hidden" name="nombre" value="<?= $producto["nombre"] ?>">
                    <input type="hidden" name="precio" value="<?= $producto["precio"] ?>">
                    <input type="hidden" name="imagen" value="<?= $producto["imagen"] ?>">

                    <button type="submit" class="btn-comprar">
                        Comprar
                    </button>

                </form>

            <?php } else { ?>

                <!-- Si el stock llegó a 0, muestra el botón desactivado como Agotado -->
                <button type="button" class="btn-comprar" disabled>
                    Agotado
                </button>

            <?php } ?>

        </div>

    </div>

</article>

<?php
// Inicia la sesión para leer el carrito y guardar el ID del cliente
session_start();

// Incluye la conexión con la base de datos bd_bonsai
require_once "conexion.php";

// Bandera para saber si la compra ya se procesó
$compraRealizada = false;

// Verifica si se envió el formulario y si el carrito tiene productos
if (
    isset($_POST["nombreUsuario"]) &&
    isset($_POST["correo"]) &&
    isset($_POST["direccion"]) &&
    !empty($_SESSION["carrito"])
) {
    // Recibe los datos directos del formulario
    $nombre = $_POST["nombreUsuario"];
    $correo = $_POST["correo"];
    $direccion = $_POST["direccion"];
    $titular = $_POST["titular"];
    $marca = $_POST["marca_tarjeta"];
    $ultimos4 = $_POST["ultimos4"];

    // Calcular total (productos + S/ 10 de envío)
    $total = 0;
    foreach ($_SESSION["carrito"] as $producto) {
        $total += $producto["precio"] * $producto["cantidad"];
    }
    $total = $total + 10;

    // 1. Buscar si el cliente ya existe o registrarlo en MySQL
    $stmtBusca = $conexion->prepare("SELECT id_cliente FROM clientes WHERE nombre_completo = ? AND correo = ?");
    $stmtBusca->bind_param("ss", $nombre, $correo);
    $stmtBusca->execute();
    $resCliente = $stmtBusca->get_result();

    if ($fila = $resCliente->fetch_assoc()) {
        // Si el cliente ya existe, recupera su ID
        $id_cliente = $fila["id_cliente"];
    } else {
        // Si es nuevo, lo inserta en la tabla clientes y captura su ID generado
        $stmtCliente = $conexion->prepare("INSERT INTO clientes (nombre_completo, correo, direccion_envio) VALUES (?, ?, ?)");
        $stmtCliente->bind_param("sss", $nombre, $correo, $direccion);
        $stmtCliente->execute();
        $id_cliente = $conexion->insert_id;
    }

    // 2. Guardar el pedido en MySQL
    $stmtPedido = $conexion->prepare("INSERT INTO pedidos (titular_tarjeta, marca_tarjeta, ultimos_4_digitos, total, id_cliente) VALUES (?, ?, ?, ?, ?)");
    $stmtPedido->bind_param("sssdi", $titular, $marca, $ultimos4, $total, $id_cliente);
    $stmtPedido->execute();
    // Captura el ID del pedido recién creado
    $id_pedido = $conexion->insert_id;

    // 3. Guardar cada producto en detalle_pedido y restar el stock en productos
    $stmtDetalle = $conexion->prepare("INSERT INTO detalle_pedido (cantidad, precio_unitario, id_pedido, id_producto) VALUES (?, ?, ?, ?)");
    $stmtStock = $conexion->prepare("UPDATE productos SET stock = stock - ? WHERE nombre = ?");

    // Recorre cada producto del carrito para guardar su detalle y actualizar el stock
    foreach ($_SESSION["carrito"] as $producto) {
        $id_prod = $producto["id_producto"];
        $nombre_prod = $producto["nombre"];
        $cant = $producto["cantidad"];
        $precio = $producto["precio"];

        // Guardar detalle
        $stmtDetalle->bind_param("idii", $cant, $precio, $id_pedido, $id_prod);
        $stmtDetalle->execute();

        // Descontar stock por nombre del producto
        $stmtStock->bind_param("is", $cant, $nombre_prod);
        $stmtStock->execute();
    }

    // Guardar el ID del cliente en sesión y vaciar carrito
    $_SESSION["id_cliente"] = $id_cliente;
    $_SESSION["correo_cliente"] = $correo;
    $_SESSION["carrito"] = [];

    // Activa la bandera para mostrar el mensaje de confirmación en pantalla
    $compraRealizada = true;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar Compra - VerdeVivo</title>
    <!-- Enlaza la hoja de estilos principal -->
    <link rel="stylesheet" href="css/estilos_limpio.css">
</head>

<body>

  
    <?php include "includes/nav.php"; ?>


    <header class="hero-carrito">
        <div class="overlay"></div>
        <div class="logo">
            <h1>🌱 VerdeVivo</h1>
            <p>Confirmar Compra</p>
        </div>
    </header>

    <main>
        <section class="beneficios">
            <div class="formulario-contenedor">

                <!-- Muestra el formulario si la compra aún no se realiza -->
                <?php if (!$compraRealizada) { ?>

                    <h2>Datos del Cliente</h2>
                    <p>Complete sus datos para finalizar la compra.</p>

                    <!-- Formulario de datos personales y pago -->
                    <form method="POST" class="formulario-cliente">

                        <input
                            type="text"
                            name="nombreUsuario"
                            placeholder="Nombre completo"
                            required
                            class="input-cliente">

                        <input
                            type="email"
                            name="correo"
                            placeholder="Correo electrónico"
                            required
                            class="input-cliente">

                        <input
                            type="text"
                            name="direccion"
                            placeholder="Dirección de envío"
                            required
                            class="input-cliente">

                        <input
                            type="text"
                            name="titular"
                            placeholder="Nombre del titular de la tarjeta"
                            required
                            class="input-cliente">

                        <!-- Selección de tipo de tarjeta -->
                        <select name="marca_tarjeta" class="input-cliente" required>
                            <option value="">Selecciona tipo de tarjeta</option>
                            <option value="Visa">Visa</option>
                            <option value="Mastercard">Mastercard</option>
                        </select>

                        <!-- Últimos 4 dígitos de la tarjeta -->
                        <input
                            type="text"
                            name="ultimos4"
                            placeholder="Últimos 4 dígitos de la tarjeta"
                            maxlength="4"
                            pattern="[0-9]{4}"
                            required
                            class="input-cliente">

                        <input
                            type="text"
                            name="cvv"
                            placeholder="CVV"
                            maxlength="3"
                            pattern="[0-9]{3}"
                            required
                            class="input-cliente">

                        <input
                            type="month"
                            name="vencimiento"
                            required
                            class="input-cliente">

                        <button
                            type="submit"
                            class="btn-confirmar">
                            Confirmar Compra
                        </button>

                    </form>

                <!-- Muestra el mensaje de éxito si la compra ya fue guardada en MySQL -->
                <?php } else { ?>

                    <h2>✅ ¡Compra realizada correctamente!</h2>
                    <p>Gracias por comprar en <strong>VerdeVivo 🌱</strong>.</p>
                    <p>Tu pedido fue registrado y ya puedes consultar tu historial de compras.</p>
                    <br>

                    
                    <a href="Usuario.php" class="btn-comprar">
                        Ver historial de compras
                    </a>
                    <br><br>
                    <a href="catalogo.php" class="btn-comprar">
                        Seguir comprando
                    </a>

                <?php } ?>

            </div>
        </section>
    </main>

    <?php include "includes/footer.php"; ?>

</body>

</html>

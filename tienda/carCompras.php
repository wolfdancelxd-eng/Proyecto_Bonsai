<?php
// Inicia la sesión para mantener los productos del carrito al cambiar de página
session_start();

// Incluye la conexión con la base de datos bd_bonsai
require_once "conexion.php";

// Si el arreglo del carrito aún no existe en la sesión, lo crea vacío
if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

//  AGREGAR PRODUCTO AL CARRITO 
// Verifica si llegaron los datos de un producto desde card.php mediante POST
if (
    isset($_POST["nombre"]) &&
    isset($_POST["precio"]) &&
    isset($_POST["imagen"])
) {
    // Guarda los datos recibidos del formulario
    $id_producto = 1;
    if (isset($_POST["id_producto"])) {
        $id_producto = $_POST["id_producto"];
    }
    $nombre = $_POST["nombre"];
    $precio = $_POST["precio"];
    $imagen = $_POST["imagen"];

    // Bandera para saber si el producto ya estaba agregado en el carrito
    $encontrado = false;

    // Recorre el carrito actual para ver si el producto ya existe
    foreach ($_SESSION["carrito"] as &$producto) {
        if ($producto["nombre"] == $nombre) {
            // Si ya estaba en el carrito, solo aumenta su cantidad en 1
            $producto["cantidad"]++;
            $encontrado = true;
            break;
        }
    }
    unset($producto);

    // Si es un producto nuevo en el carrito, lo agrega como un nuevo elemento
    if (!$encontrado) {
        $_SESSION["carrito"][] = [
            "id_producto" => $id_producto,
            "nombre" => $nombre,
            "precio" => $precio,
            "imagen" => $imagen,
            "cantidad" => 1
        ];
    }

    // Redirige a la misma página para evitar que se duplique al recargar con F5
    header("Location: carCompras.php");
    exit;
}

//  BOTÓN (+) AUMENTAR CANTIDAD VALIDANDO STOCK 
if (isset($_POST["mas"])) {
    $indice = $_POST["indice"];
    $nombre_prod = $_SESSION["carrito"][$indice]["nombre"];

    // Consulta en MySQL cuánto stock disponible tiene ese producto
    $qStock = $conexion->prepare("SELECT stock FROM productos WHERE nombre = ?");
    $qStock->bind_param("s", $nombre_prod);
    $qStock->execute();
    $filaStock = $qStock->get_result()->fetch_assoc();

    // Solo permite aumentar la cantidad si no supera el stock de la base de datos
    if ($filaStock && $_SESSION["carrito"][$indice]["cantidad"] < $filaStock["stock"]) {
        $_SESSION["carrito"][$indice]["cantidad"]++;
    }

    header("Location: carCompras.php");
    exit;
}

//  BOTÓN (-) DISMINUIR O ELIMINAR PRODUCTO ---
if (isset($_POST["menos"])) {
    $indice = $_POST["indice"];

    // Resta 1 a la cantidad del producto seleccionado
    $_SESSION["carrito"][$indice]["cantidad"]--;

    // Si la cantidad llega a 0, elimina el producto del carrito y reordena los índices
    if ($_SESSION["carrito"][$indice]["cantidad"] <= 0) {
        unset($_SESSION["carrito"][$indice]);
        $_SESSION["carrito"] = array_values($_SESSION["carrito"]);
    }

    header("Location: carCompras.php");
    exit;
}

//   VACIAR CARRITO 
if (isset($_POST["vaciar"])) {
    $_SESSION["carrito"] = [];
}

// Controla si se presionó el botón finalizar
$mostrarFormulario = false;
if (isset($_POST["finalizar"])) {
    $mostrarFormulario = true;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito - VerdeVivo</title>
    <link rel="stylesheet" href="css/estilos_limpio.css">
</head>

<body>

    <?php include "includes/nav.php"; ?>

    <!-- Encabezado de la página del carrito -->
    <header class="hero-carrito">
        <div class="overlay"></div>
        <div class="logo">
            <h1>🛒 VerdeVivo</h1>
            <p>Tu carrito de compras</p>
        </div>
    </header>

    <main>
        <section class="carrito-section">
            <div class="carrito-container">

                <!-- COLUMNA IZQUIERDA: LISTA DE PRODUCTOS AGREGADOS -->
                <div class="carrito-tabla">
                    <h2>🛒 Productos Agregados</h2>
                    <ul>
                        <?php
                        // Verifica si hay al menos 1 producto en la sesión del carrito
                        if (count($_SESSION["carrito"]) > 0) {
                            // Recorre cada producto del carrito y dibuja su tarjeta con botones - y +
                            foreach ($_SESSION["carrito"] as $indice => $producto) {
                                echo '
                            <li>
                                <article class="producto">
                                    <img src="' . $producto["imagen"] . '" alt="producto">
                                    <div class="info-producto">
                                        <h3>' . $producto["nombre"] . '</h3>
                                        <p>Cantidad: ' . $producto["cantidad"] . '</p>
                                        <div class="precio-boton">
                                            <span class="precio">S/ ' . $producto["precio"] . '</span>
                                        </div>
                                        <form method="POST">
                                            <input type="hidden" name="indice" value="' . $indice . '">
                                            <button type="submit" name="menos" class="btn-cantidad">-</button>
                                        </form>
                                        <span>' . $producto["cantidad"] . '</span>
                                        <form method="POST">
                                            <input type="hidden" name="indice" value="' . $indice . '">
                                            <button type="submit" name="mas" class="btn-cantidad">+</button>
                                        </form>
                                    </div>
                                </article>
                            </li>';
                            }
                        } else {
                            // Si el carrito está vacío, muestra el aviso y el botón para volver al catálogo
                            echo '
                        <div class="carrito-vacio">
                            <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" alt="Carrito Vacío">
                            <h3>Tu carrito está vacío</h3>
                            <p>Agrega productos desde el catálogo</p>
                            <a class="btn-comprar" href="catalogo.php">Ir al catálogo</a>
                        </div>';
                        }
                        ?>
                    </ul>
                </div>

                <!-- COLUMNA DERECHA: RESUMEN DE PAGO -->
                <div class="resumen-carrito">
                    <h3>Resumen</h3>
                    <?php
                    // Calcula el subtotal sumando (precio * cantidad) de cada producto
                    $total = 0;
                    foreach ($_SESSION["carrito"] as $producto) {
                        $total += $producto["precio"] * $producto["cantidad"];
                    }

                    // Si hay productos en el carrito, cobra S/ 10 de envío
                    $envio = 0;
                    if ($total > 0) {
                        $envio = 10;
                    }
                    ?>
                    <div class="detalle-total">
                        <p>Subtotal</p>
                        <span>S/ <?php echo $total; ?></span>
                    </div>

                    <div class="detalle-total">
                        <p>Envío</p>
                        <span>S/ <?php echo $envio; ?></span>
                    </div>
                    <div class="detalle-total total">
                        <p>Total</p>
                        <span>S/ <?php echo $total + $envio; ?></span>
                    </div>
                    <!-- Botón que envía al formulario de confirmarCompra.php (desactivado si el total es 0) -->
                    <form method="POST" action="confirmarCompra.php">
                        <button type="submit" class="btn-finalizar" <?php if ($total == 0) echo "disabled"; ?>>
                            Finalizar Compra
                        </button>
                    </form><br><br><br>
                </div>
            </div>
            <!-- SECCIÓN INFERIOR: DATOS DEL USUARIO E HISTORIAL DESDE MYSQL -->
            <div class="usuario-carrito">
                <div class="usuario-avatar">
                    <img src="https://cdn-icons-png.flaticon.com/512/6596/6596121.png" alt="Usuario" class="avatar-img">
                    <h3 class="usuario-nombre">
                        <?php
                        // Si el cliente ya realizó una compra en esta sesión, busca su nombre en la tabla clientes
                        $clienteActual = null;
                        if (isset($_SESSION["id_cliente"])) {
                            $id_cli = $_SESSION["id_cliente"];
                            $stmtCli = $conexion->prepare("SELECT nombre_completo FROM clientes WHERE id_cliente = ?");
                            $stmtCli->bind_param("i", $id_cli);
                            $stmtCli->execute();
                            $clienteActual = $stmtCli->get_result()->fetch_assoc();
                        }

                        // Muestra el nombre del cliente o "Invitado" si aún no compra
                        if ($clienteActual) {
                            echo $clienteActual["nombre_completo"];
                        } else {
                            echo "Invitado";
                        }
                        ?>
                    </h3>
                </div>

                <h4>🛒 Últimas compras</h4>
                <ul class="historial-lista">
                    <?php
                    // Si el cliente está identificado, consulta sus últimos 10 pedidos en MySQL
                    if ($clienteActual) {
                        $stmtPed = $conexion->prepare("SELECT id_pedido, fecha, total FROM pedidos WHERE id_cliente = ? ORDER BY fecha DESC LIMIT 10");
                        $stmtPed->bind_param("i", $id_cli);
                        $stmtPed->execute();
                        $resPed = $stmtPed->get_result();

                        // Verifica si el cliente tiene pedidos registrados en la base de datos
                        if ($resPed->num_rows > 0) {

                            // Recorre cada pedido encontrado
                            while ($compra = $resPed->fetch_assoc()) {
                                echo "
                    <li class='historial-item'>
                        <strong>Fecha:</strong> " . $compra["fecha"] . "<br><br>
                        <strong>Productos:</strong><br>";

                                // Consulta los productos de ese pedido uniendo detalle_pedido con productos
                                $stmtDet = $conexion->prepare("SELECT dp.cantidad, p.nombre FROM detalle_pedido dp INNER JOIN productos p ON dp.id_producto = p.id_producto WHERE dp.id_pedido = ?");
                                $stmtDet->bind_param("i", $compra["id_pedido"]);
                                $stmtDet->execute();
                                $resDet = $stmtDet->get_result();

                                // Recorre cada producto comprado y muestra su nombre y cantidad
                                while ($producto = $resDet->fetch_assoc()) {
                                    echo "
                        • " . $producto["nombre"] . " x" . $producto["cantidad"] . "<br>";
                                }

                                // Muestra el monto total del pedido
                                echo " <br>
                      <strong>Total: S/ " . $compra["total"] . "</strong>
                    </li>";
                            }
                        } else {
                            // Mensaje si el cliente aún no tiene compras registradas
                            echo "
                <li>
                    Aún no tienes compras
                </li>";
                        }
                    } else {
                        // Mensaje si el usuario todavía no ha realizado ninguna compra (Invitado)
                        echo "
            <li>
                Aún no tienes compras
            </li>";
                    }
                    ?>
                </ul>
            </div>
            </div>
        </section>
    </main>
    <?php include "includes/footer.php"; ?>
</body>
</html>
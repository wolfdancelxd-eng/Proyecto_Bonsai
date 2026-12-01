<?php
// Iniciar la sesión para acceder a los datos del usuario guardado
session_start();

// Conectar a la base de datos bd_bonsai
require_once "conexion.php";

// Si no hay sesión iniciada con un cliente, redirige al catálogo
if (!isset($_SESSION["id_cliente"])) {
    header("Location: catalogo.php");
    exit;
}

// Captura el ID del cliente almacenado en la sesión
$id_cliente = $_SESSION["id_cliente"];

// Consulta los datos personales del cliente en la tabla clientes
$sql = "SELECT nombre_completo, correo, direccion_envio FROM clientes WHERE id_cliente = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_cliente);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

// Consulta el historial de pedidos del cliente ordenados del más reciente al más antiguo
$sql = "SELECT id_pedido, fecha, marca_tarjeta, ultimos_4_digitos, total, estado FROM pedidos WHERE id_cliente = ? ORDER BY fecha DESC";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_cliente);
$stmt->execute();
$pedidos = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuario - VerdeVivo</title>
    <link rel="stylesheet" href="css/estilos_limpio.css">
</head>
<body>
    <main class="usuario-container">
        <h1 class="usuario-titulo">👤 Mi usuario</h1>

        <?php
        // Verifica si se encontraron datos del cliente en MySQL y los muestra en pantalla
        if ($usuario) {
            echo "
            <div class='usuario-datos'>
                <h3 class='usuario-subtitulo'>Datos del cliente</h3>
                <p class='usuario-info'><strong>Nombre:</strong> ".$usuario["nombre_completo"]."</p>
                <p class='usuario-info'><strong>Correo:</strong> ".$usuario["correo"]."</p>
                <p class='usuario-info'><strong>Dirección:</strong> ".$usuario["direccion_envio"]."</p>
            </div>";
        }
        ?>
        <h2 class="historial-titulo">🛒 Historial de compras</h2>

        <!-- Lista que almacena las compras realizadas por el usuario -->
        <ul class="lista-historial">
            <?php
            // Verifica si el usuario tiene compras registradas en la base de datos
            if ($pedidos->num_rows > 0) {
                // Recorre cada pedido realizado por el cliente
                while ($compra = $pedidos->fetch_assoc()) {
                    echo "
                    <li>
                        <strong>Fecha:</strong> ".$compra["fecha"]."<br>
                        <strong>Pago:</strong> ".$compra["marca_tarjeta"]." **** ".$compra["ultimos_4_digitos"]."<br><br>
                        <strong>Productos:</strong><br>";

                    // Consulta los productos de este pedido uniendo detalle_pedido con productos (INNER JOIN)
                    $sql2 = "SELECT p.nombre, d.cantidad
                             FROM detalle_pedido d
                             INNER JOIN productos p ON d.id_producto = p.id_producto
                             WHERE d.id_pedido = ?";
                    $stmt2 = $conexion->prepare($sql2);
                    $stmt2->bind_param("i", $compra["id_pedido"]);
                    $stmt2->execute();
                    $productos = $stmt2->get_result();

                    // Recorre y muestra cada producto comprado con su cantidad
                    while ($producto = $productos->fetch_assoc()) {
                        echo "<p class='usuario-info'>".$producto["nombre"]." x".$producto["cantidad"]."</p>";
                    }

                    // Muestra el monto total pagado en este pedido
                    echo "
                        <br>
                        <strong>Total: S/ ".$compra["total"]."</strong>
                    </li>";
                }
            } else {
                // Mensaje cuando no existen compras registradas para este cliente
                echo "<li>No tienes compras realizadas.</li>";
            }
            ?>
        </ul>
        <a href="catalogo.php" class="btn-volver">Volver al catálogo</a>
    </main>
</body>
</html>

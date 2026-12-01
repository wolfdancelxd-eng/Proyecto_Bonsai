<?php
require_once "conexion.php";

if (!isset($_POST['nombre'])) {
    header("Location: editar.php");
    exit;
}

$id      = (int) ($_POST['id'] ?? 0);
$nombre  = $_POST['nombre'] ?? "";
$precio  = $_POST['precio'] ?? 0;
$stock   = (int) ($_POST['stock'] ?? 0);
$detalle = $_POST['detalle'] ?? '';
$imagen  = trim($_POST['imagen_url'] ?? '');

if (!empty($_FILES['imagen']['name'])) {
    $archivo = basename($_FILES['imagen']['name']);
    $destino = __DIR__ . "/img/" . $archivo;
    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
        $imagen = "img/" . $archivo;
    }
}

try {
    $consulta = $conexion->prepare(
        "UPDATE productos SET nombre = ?, precio = ?, detalle = ?, stock = ?, imagen = ? WHERE id_producto = ?"
    );
    $consulta->bind_param("sdsisi", $nombre, $precio, $detalle, $stock, $imagen, $id);
    $consulta->execute();
    $consulta->close();

    header("Location: index.php");
    exit;
} catch (Exception $e) {
    error_log("Error al actualizar producto $id: " . $e->getMessage());
    exit("No se pudo actualizar el producto.");
}
?>
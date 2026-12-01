<?php
require_once "conexion.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

try {
    $consulta = $conexion->prepare("DELETE FROM productos WHERE id_producto = ?");
    $consulta->bind_param("i", $id);
    $consulta->execute();
    $consulta->close();

    header("Location: index.php");
    exit;
} catch (mysqli_sql_exception $e) {
    // Código 1451: restricción de llave foránea (el producto tiene pedidos asociados)
    if ($e->getCode() === 1451) {
        echo "<script>
                alert('No se puede eliminar este producto porque ya forma parte de pedidos registrados.');
                window.location.href = 'index.php';
              </script>";
        exit;
    }
    error_log("Error al eliminar producto $id: " . $e->getMessage());
    exit("No se pudo eliminar el producto.");
}
?>
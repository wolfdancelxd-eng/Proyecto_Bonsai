<?php
require_once "conexion.php";

$nombre       = $_POST["nombre"] ?? "";
$precio       = $_POST["precio"] ?? 0;
$detalle      = $_POST["detalle"] ?? "";
$id_categoria = $_POST["id_categoria"] ?? 0;
$imagen       = "";

if (!empty($_FILES["imagen"]["name"])) {
    $archivo = basename($_FILES["imagen"]["name"]);
    $destino = __DIR__ . "/img/" . $archivo;
    if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $destino)) {
        $imagen = "img/" . $archivo;
    }
} elseif (!empty($_POST["imagen_url"])) {
    $imagen = trim($_POST["imagen_url"]);
}

try {
    $consulta = $conexion->prepare(
        "INSERT INTO productos (nombre, precio, detalle, imagen, id_categoria) VALUES (?, ?, ?, ?, ?)"
    );
    $consulta->bind_param("sdssi", $nombre, $precio, $detalle, $imagen, $id_categoria);
    $consulta->execute();
    $consulta->close();

    header("Location: index.php");
    exit;
} catch (Exception $e) {
    error_log("Error al guardar producto: " . $e->getMessage());
    exit("Error: " . $e->getMessage());
}
?>
<?php
require_once "conexion.php";

$id_categoria = $_POST['id_categoria'] ?? '';
$nombre       = $_POST['nombre'] ?? '';
$precio       = $_POST['precio'] ?? 0;
$detalle      = $_POST['detalle'] ?? '';
$imagen_url   = trim($_POST['imagen_url'] ?? '');

$imagen_final = '';

// 1. Si el usuario subió un archivo desde su dispositivo/celular
if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
    $tipo_mime = mime_content_type($_FILES['imagen']['tmp_name']);
    $permitidos = ['image/jpeg', 'image/png', 'image/webp'];

    if (in_array($tipo_mime, $permitidos, true)) {
        $binario = file_get_contents($_FILES['imagen']['tmp_name']);
        $imagen_final = 'data:' . $tipo_mime . ';base64,' . base64_encode($binario);
    }
}
// 2. Si no subió archivo pero pegó un enlace externo
elseif ($imagen_url !== '') {
    $imagen_final = $imagen_url;
}

$stmt = $conexion->prepare(
    "INSERT INTO productos (id_categoria, nombre, precio, detalle, imagen) VALUES (?, ?, ?, ?, ?)"
);
$stmt->bind_param("isdss", $id_categoria, $nombre, $precio, $detalle, $imagen_final);
$stmt->execute();

header("Location: index.php");
exit;

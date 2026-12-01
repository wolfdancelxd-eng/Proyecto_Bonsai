<?php
// Verifica si se recibió el parámetro 'id' por la URL; si no existe, redirige al inicio
if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

// Captura el ID del producto enviado por GET (asigna 0 por defecto si viniera nulo)
$id=$_GET['id']??0;

// Incluye el archivo de conexión con la base de datos bd_bonsai
require_once "conexion.php";

// Intenta consultar los datos actuales del producto seleccionado
try{
    // Prepara la consulta SELECT filtrando por id_producto
    $consulta="select * from productos where id_producto=?";
    $stmt=$conexion->prepare($consulta);
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $producto=$stmt->get_result();

    // Extrae la fila encontrada y guarda cada columna en variables individuales
    $fila=$producto->fetch_assoc();
    $nombre=$fila['nombre'];
    $precio=$fila['precio'];
    $stock=$fila['stock'];
    $detalle=$fila['detalle'];
    //echo $nombre."<br>".$precio."</br>".$stock;

}
catch(Exception $e){
    // Si ocurre un error en la consulta, detiene la ejecución y muestra el mensaje
    die($e->getMessage());
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>nuevo Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL"
        crossorigin="anonymous"></script>
</head>

<body>
    <main class="p-5 col-6 mt-5">
        <div class="mb-5">
            <h2>gestion de productos</h2>
            <h4>registrar nuevo productos</h4>
        </div>
            <?php
                // Obtiene la ruta de la imagen actual del producto
                $ruta = $fila['imagen'] ?? '';

                // Si la imagen no es una URL externa ni empieza con 'img/', le antepone la carpeta 'img/'
                if ($ruta !== '' && !str_starts_with($ruta, "http") && !str_starts_with($ruta, "img/")) {
                       $ruta = "img/" . $ruta;
                }
            ?>
        <form action="actualizar.php" method="post" enctype="multipart/form-data">

            <!-- Campo oculto que envía el ID del producto a modificar -->
            <input type="hidden" name="id" value="<?=$id?>">

                <!-- Muestra una vista en miniatura de la imagen actual del producto -->
                <div class="mb-3">
                    <label class="form-label">Imagen actual</label><br>
                        <?php if ($ruta !== ''): ?>
                            <img src="<?= $ruta ?>" alt="imagen actual"
                                style="max-height:140px; border-radius:8px;">
                        <?php else: ?>
                            <p class="text-muted">Sin imagen</p>
                        <?php endif; ?>
                </div>

            <div class="input-group mb-3">
                <input type="file" class="form-control" name="imagen" id="imagen" accept="image/png, image/jpeg">
                <label class="input-group-text" for="imagen">Upload</label>
            </div>

            <div class="mb-3">
                <label class="form-label">O pega un link de imagen</label>
                <input type="text" class="form-control" name="imagen_url" id="imagen_url" placeholder="https://..." value="<?= $ruta ?>">
            </div>

            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Nombre producto</label>
                <input type="text" class="form-control" name="nombre" value="<?=$nombre?>">
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">precio</label>
                <input type="number" class="form-control" name="precio" step="0.1" value="<?=$precio?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <input type="text" class="form-control" name="detalle" id="detalle"  value="<?=$detalle?>">
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">stock</label>
                <input type="number" class="form-control" name="stock" value="<?=$stock?>">
            </div>

            <button type="submit" class="btn-solid theme-primary">guardar</button>
            <a type="submit" class="btn-solid theme-secondary" href="index.php">volver</a>
        </form>

         <div class="model">
        <h2>MODELADO</h2>
        <section class="card" >
            <img src="<?= $ruta ?>" class="card-img-top" alt="img" width="100%" height="240px" id="src-imagen">
<div class="card-body">
    <h4 class="card-title" id="tx-nombre"><?= $nombre ?></h4>
    <p class="card-text" id="tx-precio">S/ <?= $precio ?></p>
    <p class="card-text" id="tx-detalle"><?= $detalle ?></p>
    <a href="#" class="btn-solid theme-primary">Comprar</a>
</div>
        </section>
    </div>
</div>
</main>
    <script src="js/script.js"></script>
</body>
</html>

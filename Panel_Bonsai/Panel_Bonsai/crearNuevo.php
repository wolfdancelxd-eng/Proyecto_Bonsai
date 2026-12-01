<?php
// Incluye el archivo de conexión con la base de datos bd_bonsai
require_once "conexion.php";

// Consulta el ID y nombre de todas las categorías para llenar el menú desplegable
$categorias = $conexion->query("select id_categoria, nombre from categorias");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://jsdelivr.net" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <link rel="stylesheet" href="css/panel.css">
</head>
<body>
    
    
    <header class="nvp">
        <h1>Crear nuevo producto</h1>
        <p><b>Se generara un nuevo producto en el catalogo de <a href="#"alt="enlace a la pagina de verde vivo">VerdeVivo.com</a></b></p>
    </header>
    <main class="p-4  mt-3">
        <div class=" mb-5">
            <h2>gestion de productos</h2>
            <h4>registrar nuevo productos</h4>
        </div>
    <div class="fila">
    <form action="guardar.php" method="post" enctype="multipart/form-data">

        <div class="mb-3">
                <label class="form-label">Escoge la categoria del producto</label>
                <select class="form-select" name="id_categoria" id="id_categoria">
                    <option value="">Categorias</option>
                    <?php
                    // Recorre cada fila de categorías y crea una opción con su ID y nombre
                    while ($c = $categorias->fetch_assoc()) {
                    ?>
                        <option value="<?= $c['id_categoria'] ?>"><?= $c['nombre'] ?></option>
                    <?php } ?>
                </select>
        </div>
        
        <div class="input-group mb-3">
            <input type="file" class="form-control" name="imagen" id="imagen" accept="image/png, image/jpeg">
            <label class="input-group-text" for="imagen">Upload</label>
        </div>

        <!-- Campo alternativo para pegar la URL de una imagen de internet -->
        <div class="mb-3">
            <label class="form-label">O pega un link de imagen</label>
            <input type="text" class="form-control" name="imagen_url" id="imagen_url" placeholder="https://...">
        </div>

        <!-- Campo para el nombre del producto -->
        <div class="mb-3">
            <label class="form-label">Nombre producto</label>
            <input type="text" class="form-control" name="nombre" id="nombre">
        </div>

        <!-- Campo numérico para el precio (permite decimales con step="0.1") -->
        <div class="mb-3">
            <label class="form-label">Precio</label>
            <input type="number" class="form-control" name="precio" step="0.1" id="precio">
        </div>

        <!-- Campo de texto para la descripción del producto -->
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea class="form-control" name="detalle" id="detalle" rows="3"></textarea>
        </div>
        <button type="submit" class="btn-solid theme-primary">guardar</button>
        <a class="btn-solid theme-secondary" href="index.php">volver</a>
    </form>

    <div class="model">
        <h2>MODELADO</h2>
        <section class="card" >
            <img src="" class="card-img-top" alt="img" width="100%" height="240px" id="src-imagen">
            <div class="card-body">
                <h4 class="card-title" id="tx-nombre"></h4>
                <p class="card-text" id="tx-precio"></p>
                <p class="card-text" id="tx-detalle"></p>
                <a href="#" class="btn-solid theme-primary">Comprar</a>
            </div>
        </section>
    </div>
</div>
    </main>
    
    <script src="js/script.js">
        
    </script>
</body>
</html>

<?php
// Incluye el archivo de conexión con la base de datos bd_bonsai
require_once "conexion.php";

// Consulta el ID y nombre de todas las categorías para llenar el menú desplegable
$categorias = $conexion->query("select id_categoria, nombre from categorias");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear nuevo producto - VerdeVivo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="css/panel.css">
</head>
<body>
    <header class="nvp">
        <h1>Crear nuevo producto</h1>
        <p><b>Se generara un nuevo producto en el catalogo de <a href="#" alt="enlace a la pagina de verde vivo">VerdeVivo.com</a></b></p>
    </header>

    <main class="p-4 mt-3">
        <div class="mb-5">
            <h2>gestion de productos</h2>
            <h4>registrar nuevo productos</h4>
        </div>

        <div class="fila">
            <form action="guardar.php" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label" for="id_categoria">Escoge la categoria del producto</label>
                    <select class="form-select" name="id_categoria" id="id_categoria" required>
                        <option value="">Categorias</option>
                        <?php
                        // Recorre cada fila de categorías y crea una opción con su ID y nombre
                        while ($c = $categorias->fetch_assoc()) {
                        ?>
                            <option value="<?= $c['id_categoria'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="input-group mb-3">
                    <input type="file" class="form-control" name="imagen" id="imagen" accept="image/png, image/jpeg, image/webp">
                    <label class="input-group-text" for="imagen">Upload</label>
                </div>

                <!-- Campo alternativo para pegar la URL de una imagen de internet -->
                <div class="mb-3">
                    <label class="form-label" for="imagen_url">O pega un link de imagen</label>
                    <input type="text" class="form-control" name="imagen_url" id="imagen_url" placeholder="https://...">
                </div>

                <!-- Campo para el nombre del producto -->
                <div class="mb-3">
                    <label class="form-label" for="nombre">Nombre producto</label>
                    <input type="text" class="form-control" name="nombre" id="nombre" required>
                </div>

                <!-- Campo numérico para el precio (permite decimales con step="0.1") -->
                <div class="mb-3">
                    <label class="form-label" for="precio">Precio</label>
                    <input type="number" class="form-control" name="precio" step="0.1" id="precio" required>
                </div>

                <!-- Campo de texto para la descripción del producto -->
                <div class="mb-3">
                    <label class="form-label" for="detalle">Descripción</label>
                    <textarea class="form-control" name="detalle" id="detalle" rows="3"></textarea>
                </div>

                <button type="submit" class="btn-solid theme-primary">guardar</button>
                <a class="btn-solid theme-secondary" href="index.php">volver</a>
            </form>

            <div class="model">
                <h2>MODELADO</h2>
                <section class="card">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='240' viewBox='0 0 400 240'%3E%3Crect width='400' height='240' fill='%23e9ecef'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' font-family='sans-serif' font-size='16' fill='%236c757d'%3EVista previa del producto%3C/text%3E%3C/svg%3E" class="card-img-top" alt="Vista previa" width="100%" height="240px" id="src-imagen">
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

    <script src="js/script.js"></script>
</body>
</html>

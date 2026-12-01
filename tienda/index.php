<?php
// Incluye el archivo de conexión con la base de datos bd_bonsai
require_once "conexion.php";

// Consulta todas las categorías disponibles para llenar el filtro del menú
$categorias = $conexion->query("SELECT * FROM categorias");

// Consulta los primeros 4 productos de la base de datos para mostrarlos como destacados
$destacados = $conexion->query("SELECT * FROM productos LIMIT 4");
?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VerdeVivo - Plantas Ornamentales</title>

    <link rel="stylesheet" href="css/estilos_limpio.css">

</head>

<body>
<nav>
<img class="logo" src="img/bitmap.png" alt="" height="70px">
        <ul>
            <li><!--FILTRO -->
                <form action="catalogo.php" method="GET">

                    <select name="categoria" class="categorias">

                        <option value="">Todas las categorías</option>

                        <?php
                    // Recorre cada categoría obtenida de MySQL para crear las opciones del filtro
                    while ($op = $categorias->fetch_assoc()) {
                    ?>
                        <option value="<?= $op['id_categoria'] ?>"><?= $op['nombre'] ?></option>
                    <?php } ?>

                    </select>

                    <button type="submit" class="btn-comprar">
                        Buscar
                    </button>

                </form>
            </li>
            <li><a href="index.php">Inicio</a></li>

            <li><a href="catalogo.php">Catálogo</a></li>

            <li><a href="nosotros.php">Nosotros</a></li>

            <li><a href="contacto.php">Contacto</a></li>

            <li><a href="carCompras.php">🛒 Carrito</a></li>

        </ul>

</nav>

    <header>
        
        <div class="overlay"></div>

        <div class="logo">

            <h1>🌱 VerdeVivo</h1>

            <p>
                Plantas Ornamentales, Bonsáis y Maceteros
            </p>

        </div>

    </header>

    <section class="banner">

        <h2>Decora tus espacios con naturaleza</h2>

        <p>
            Descubre una colección exclusiva de bonsáis,
            plantas ornamentales, semillas y accesorios
            para transformar tu hogar.
        </p>

        <a href="catalogo.php" class="btn">
            Ver Productos
        </a>

    </section>

        <section class="beneficios">

            <h2>¿Por qué elegir VerdeVivo?</h2>

            <div class="contenedor-beneficios">

                <div class="beneficio-card">

                    <h3>🌿 Calidad Garantizada</h3>

                    <p>
                        Seleccionamos cuidadosamente cada planta.
                    </p>

                </div>

                <div class="beneficio-card">

                    <h3>🚚 Entrega Segura</h3>

                    <p>
                        Protegemos cada producto durante el envío.
                    </p>

                </div>

                <div class="beneficio-card">

                    <h3>💚 Asesoría Gratuita</h3>

                    <p>
                        Te ayudamos a cuidar tus plantas.
                    </p>

                </div>

            </div>
        </section>
    <main>
        <section class="productos-destacados">
            <h2>Productos Destacados</h2>
            <p class="subtitulo">
                Productos naturales seleccionados especialmente para ti
            </p>
            <div class="contenedor-productos">
                <?php
                // Recorre los 4 productos destacados e incluye su plantilla visual (card.php)
                while ($producto = $destacados->fetch_assoc()) {
                    include "includes/card.php";
                }
                ?>
            </div>
        </section>
    </main>

    <?php
include "includes/footer.php"
?>
</body>

</html>

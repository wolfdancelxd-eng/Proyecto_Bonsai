<?php
// Incluye el archivo de conexión a la base de datos bd_bonsai
require_once "conexion.php";

// Consulta todas las categorías disponibles para llenar el menú desplegable (filtro)
$categorias = $conexion->query("SELECT id_categoria, nombre FROM categorias");

// Inicializa la variable para guardar la categoría seleccionada por el usuario
$id_categoria = "";

// Verifica si se envió una categoría mediante la URL (método GET) al presionar Buscar
if (isset($_GET["categoria"])) {
    $id_categoria = $_GET["categoria"];
}

// Si el usuario eligió una categoría específica, filtra los productos usando consulta preparada
if ($id_categoria != "") {
    // Une productos con categorias (INNER JOIN) y filtra por el ID seleccionado
    $stmt = $conexion->prepare("SELECT p.*, c.nombre AS categoria_nombre FROM productos p INNER JOIN categorias c ON p.id_categoria = c.id_categoria WHERE p.id_categoria = ?");
    $stmt->bind_param("i", $id_categoria);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    // Si no seleccionó categoría ("Todas las categorías"), trae todos los productos de la base de datos
    $resultado = $conexion->query("SELECT p.*, c.nombre AS categoria_nombre FROM productos p INNER JOIN categorias c ON p.id_categoria = c.id_categoria");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo - VerdeVivo</title>
    <!-- Enlaza la hoja de estilos principal del proyecto -->
    <link rel="stylesheet" href="css/estilos_limpio.css">
</head>
<body>
<nav>
    <img class="logo" src="img/bitmap.png" alt="Logo VerdeVivo" height="70px">
    <ul>
        <!-- Formulario de búsqueda y filtrado por categoría -->
        <li>
            <form method="GET">
                <select name="categoria" class="categorias">
                    <option value="">Todas las categorías</option>
                    <?php
                    // Recorre las categorías obtenidas de MySQL y crea cada opción del select
                    while ($opcion = $categorias->fetch_assoc()) {
                    ?>
                        <option value="<?= $opcion['id_categoria'] ?>" <?php if ($id_categoria == $opcion['id_categoria']) { echo "selected"; } ?>>
                            <?= $opcion['nombre'] ?>
                        </option>
                    <?php } ?>
                </select>
                <button type="submit" class="btn-comprar">Buscar</button>
            </form>
        </li>
        <!-- Enlaces principales del sitio web -->
        <li><a href="index.php">Inicio</a></li>
        <li><a href="catalogo.php">Catálogo</a></li>
        <li><a href="nosotros.php">Nosotros</a></li>
        <li><a href="contacto.php">Contacto</a></li>
        <li><a href="carCompras.php">🛒 Carrito</a></li>
    </ul>
</nav>

<!-- ================= ENCABEZADO DE PORTADA ================= -->
<header>
    <div class="overlay"></div>
    <div class="logo">
        <h1>🌱 VerdeVivo</h1>
        <p>Catálogo de Productos</p>
    </div>
</header>

<main>
    <section class="productos-destacados">
        <h2>Nuestros Productos</h2>
        <p class="subtitulo">Encuentra plantas, bonsáis y accesorios para decorar tus espacios.</p>
        
        <div class="contenedor-productos">
            <?php
            // Recorre cada fila devuelta por MySQL e incluye la plantilla visual de tarjeta (card.php)
            while ($producto = $resultado->fetch_assoc()) {
                include 'includes/card.php';
            }
            ?>
        </div>
    </section>
</main>
<?php
// Incluye el pie de página reutilizable
include "includes/footer.php";
?>
</body>
</html>

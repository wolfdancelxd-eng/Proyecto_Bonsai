<?php
// Incluye el archivo de conexión con la base de datos bd_bonsai
require_once "conexion.php";

// Bandera para saber si el formulario ya se envió correctamente
$enviado = false;

// Verifica si se enviaron los datos del formulario mediante POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibe los campos escritos por el usuario
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $asunto = $_POST["asunto"];
    $mensaje = $_POST["mensaje"];

    // Une el asunto y el mensaje para guardarlos juntos en la columna mensaje
    $textoCompleto = $asunto . ": " . $mensaje;

    // 1. Verifica si el usuario ya existe en la tabla clientes para cumplir la llave foránea (nombre, correo)
    $check = $conexion->prepare("SELECT id_cliente FROM clientes WHERE nombre_completo = ? AND correo = ?");
    $check->bind_param("ss", $nombre, $correo);
    $check->execute();

    // Si el usuario no existe aún en clientes, lo registra con dirección por defecto
    if ($check->get_result()->num_rows == 0) {
        $dir = "Consulta web";
        $cli = $conexion->prepare("INSERT INTO clientes (nombre_completo, correo, direccion_envio) VALUES (?, ?, ?)");
        $cli->bind_param("sss", $nombre, $correo, $dir);
        $cli->execute();
    }

    // 2. Inserta el mensaje en la tabla mensajes_contacto
    $msg = $conexion->prepare("INSERT INTO mensajes_contacto (nombre, correo, mensaje) VALUES (?, ?, ?)");
    $msg->bind_param("sss", $nombre, $correo, $textoCompleto);
    $msg->execute();

    // Cambia la bandera a verdadero para mostrar el aviso de confirmación en pantalla
    $enviado = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - VerdeVivo</title>
    <!-- Enlaza la hoja de estilos principal -->
    <link rel="stylesheet" href="css/estilos_limpio.css">
</head>
<body> 
 
<?php
// Incluye la barra de navegación
include "includes/nav.php";
?>
    <header>
        <div class="overlay"></div>
        <div class="logo">
            <h1>🌱 VerdeVivo</h1>
            <p>Estamos para ayudarte</p>
        </div>
    </header>

<main>
    <h3 class="hero-contacto">Siempre al servicio del cliente</h3>

    <!-- Sección de tarjetas con datos de contacto de la tienda -->
    <section class="beneficios">

        <h2>Información de Contacto</h2>

        <div class="contenedor-beneficios">

            <div class="info-card">
                <h3>📍 Dirección</h3>
                <p>Av. Los Jardines 123</p>
            </div>

            <div class="info-card">
                <h3>📞 Teléfono</h3>
                <p>999 999 999</p>
            </div>

            <div class="info-card">
                <h3>📧 Correo</h3>
                <p>info@verdevivo.com</p>
            </div>

        </div>

    </section>

    <!-- Sección del formulario para enviar consultas a la base de datos -->
    <section class="contacto-section">
        <h2>Contáctanos</h2>

        <?php
        // Muestra el mensaje de confirmación si el formulario fue enviado
        if ($enviado) {
        ?>
            <p style="color: green; font-weight: bold; text-align: center; margin-bottom: 15px;">
                ✅ ¡Mensaje enviado correctamente!
            </p>
        <?php } ?>

        <!-- Formulario que envía los datos por método POST a este mismo archivo -->
        <form method="POST" action="contacto.php" class="contacto-form">

            <input type="text" name="nombre" placeholder="Nombre completo" required>

            <input type="email" name="correo" placeholder="Correo electrónico" required>

            <input type="text" name="asunto" placeholder="Asunto" required>

            <textarea name="mensaje" rows="6" placeholder="Escribe tu mensaje..." required></textarea>

            <button type="submit" class="btn">
                Enviar Mensaje
            </button>

        </form>

    </section>

    <!-- Mapa de ubicación de Google Maps -->
    <iframe
        class="mapa"
        src="https://google.com"
        allowfullscreen
        loading="lazy">
    </iframe>

</main>

<?php
// Incluye el pie de página
include "includes/footer.php";
?>

</body>
</html>

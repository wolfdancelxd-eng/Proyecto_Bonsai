<?php
    require_once "conexion.php";
    $resultado=$conexion->query("select * from productos");
     $filtro = $_GET['categoria'] ?? 0;

    if ($filtro > 0) {
        $stmt = $conexion->prepare("select * from productos where id_categoria = ?");
        $stmt->bind_param("i", $filtro);
        $stmt->execute();
        $resultado = $stmt->get_result();
    } else {
        $resultado = $conexion->query("select * from productos");
    }

    $categoria = $conexion->query("select id_categoria, nombre from categorias");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PANEL Bonsai</title>
    <link rel="stylesheet" href="css/panel.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
</head>
<body>
    <div class="categorias">
    <h2><b>Buscar por categorias</b></h2>

    <form method="get" class="d-flex align-items-center gap-2 m-0">
        <select class="form-select bg-dark text-500 border-success shadow-sm rounded-3"
                name="categoria" id="categoria">
            <option value="0">Todas</option>
            <?php while($opcion = $categoria->fetch_assoc()){ ?>
                <option value="<?= $opcion['id_categoria'] ?>"
                    <?= $filtro == $opcion['id_categoria'] ? 'selected' : '' ?>>
                    <?= $opcion['nombre'] ?>
                </option>
            <?php } ?>
        </select>
        <button type="submit" class="btn-solid theme-success">Filtrar</button>
    </form>

    <a href="crearNuevo.php" class="btn-solid theme-success"><b>+Añadir Producto</b></a>
</div>
    <header class="principal">
        <h2><b class="bnv">Bienvenido</b> al panel 
            <br>de
            <br> administracion de <b>VerdeVivo</b></h2>
        <nav>

        </nav>
    </header>
    <main class="">
        
        
        <div class="descripcion">
            <h3>ESTA PAGINA PERMITIRA CONFIGURAR EL CATALOGO DE LA PAGINA PRINCIPAL DE VERDE VIVO 
                ASI COMO AGREGAR PRODUCTOS NUEVOS O GESTIONAR REPORTES 
            </h3>
        </div>
        <div class="fondo">    
        <div class="d-flex align-content-stretch flex-wrap">
            <div class="row g-5 ">
        <?php
        while($fila=$resultado->fetch_assoc()){ ?>
        <?php
                $ruta = $fila["imagen"];

                if (str_starts_with($ruta, "http")) {
                    $ruta = $ruta;
                } else {
                    $ruta = $ruta;
                }
        ?>
            <section class="card" style="max-width: 310px">
            <img src="<?php echo $ruta;?>" class="card-img-top" alt="img" width="100%" height="240px">
            <div class="card-body">
            <h4 class="card-title"><?=$fila['nombre'] ?></h4>
            <p class="card-text"><?= $fila['detalle'] ?></p>
            <p class="card-text"><?= $fila['precio'] ?></p>
            <a class="btn-solid theme-warning"href="editar.php?id=<?=$fila['id_producto']?>"><i class='bi bi-pencil-square'>editar</i></a>
            <a href="eliminar.php?id=<?= $fila['id_producto'] ?>" class="btn-solid theme-danger" onclick="return confirm('¿Eliminar este producto?')">eliminar</a>
            
        </div>
        </section>
        <?php }?>
        </div>
    </div>
</div>
    </main>
    <footer>

    </footer>
</body>
</html>
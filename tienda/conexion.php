<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Carga variables desde un archivo .env local si existe (útil en desarrollo en Windows)
$rutaEnv = __DIR__ . '/.env';
if (file_exists($rutaEnv)) {
    $lineas = file($rutaEnv, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lineas as $linea) {
        $linea = trim($linea);
        if ($linea === '' || str_starts_with($linea, '#') || !str_contains($linea, '=')) {
            continue;
        }
        [$clave, $valor] = explode('=', $linea, 2);
        $clave = trim($clave);
        $valor = trim($valor, " \t\n\r\0\x0B\"'");
        if (getenv($clave) === false) {
            putenv("$clave=$valor");
            $_ENV[$clave] = $valor;
        }
    }
}

function obtenerEnv(string $nombre, string $porDefecto = ''): string {
    $valor = getenv($nombre);
    if ($valor !== false && $valor !== '') {
        return $valor;
    }
    return $_ENV[$nombre] ?? $porDefecto;
}

$servidor   = obtenerEnv('DB_HOST', 'localhost');
$puerto     = (int) obtenerEnv('DB_PORT', '3306');
$bd         = obtenerEnv('DB_NAME', 'bd_bonsai');
$user       = obtenerEnv('DB_USER', 'root');
$contrasena = obtenerEnv('DB_PASSWORD', '');
$usarSsl    = filter_var(obtenerEnv('DB_SSL', 'false'), FILTER_VALIDATE_BOOLEAN);

try {
    $conexion = mysqli_init();
    if (!$conexion) {
        throw new Exception("No se pudo inicializar MySQLi.");
    }

    $banderas = 0;

    if ($usarSsl) {
        // Ruta estándar de certificados raíz en Linux/Docker (Debian/Ubuntu)
        $caCert = '/etc/ssl/certs/ca-certificates.crt';
        if (file_exists($caCert)) {
            $conexion->ssl_set(null, null, $caCert, null, null);
        } else {
            $conexion->ssl_set(null, null, null, null, null);
        }
        $banderas = MYSQLI_CLIENT_SSL;
    }

    $conexion->real_connect($servidor, $user, $contrasena, $bd, $puerto, null, $banderas);
    $conexion->set_charset("utf8mb4");
} catch (Exception $e) {
    error_log("Error de conexión a la BD: " . $e->getMessage());
    exit("No se pudo conectar con la base de datos de la tienda.");
}
?>
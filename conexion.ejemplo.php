<?php
// Copia este archivo como conexion.php y pon tus datos. conexion.php NO se sube a Git.
$servidor   = 'localhost';
$usuario    = 'TU_USUARIO';
$contrasena = 'TU_CONTRASENA';
$base       = 'cuentas_claras';

try {
    $conexion = new mysqli($servidor, $usuario, $contrasena, $base);
    $conexion->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('No se pudo conectar a la base de datos.');
}

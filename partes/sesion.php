<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require __DIR__ . '/../conexion.php';

function e($texto) { return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8'); }
function ir($pagina) { header("Location: $pagina"); exit; }
function aviso($texto, $tipo = 'exito') { $_SESSION['aviso'] = [$texto, $tipo]; }

// Guardia: devuelve el id del usuario o lo manda al login
function guardia() {
    if (empty($_SESSION['usuario_id'])) ir('login.php');
    return $_SESSION['usuario_id'];
}

// Consulta preparada: $tipos usa i (entero), s (texto), d (decimal)
function consulta($sql, $tipos, ...$valores) {
    global $conexion;
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param($tipos, ...$valores);
    $stmt->execute();
    return $stmt;
}
function filas($sql, $tipos, ...$valores) {
    return consulta($sql, $tipos, ...$valores)->get_result()->fetch_all(MYSQLI_ASSOC);
}
function categorias($uid) {
    return filas('SELECT id, nombre FROM categorias WHERE usuario_id = ? ORDER BY nombre', 'i', $uid);
}

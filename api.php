<?php
require 'partes/sesion.php';
header('Content-Type: application/json; charset=utf-8');
if (empty($_SESSION['usuario_id'])) {
    http_response_code(401);
    exit(json_encode(['error' => 'Inicia sesión']));
}
$uid = $_SESSION['usuario_id'];
$q = trim((string) ($_GET['q'] ?? ''));
$like = '%' . addcslashes($q, '%_\\') . '%';
$mes = (string) ($_GET['mes'] ?? '');
$cat = (int) ($_GET['categoria'] ?? 0);

$movimientos = filas("SELECT m.id, m.tipo, m.monto, m.fecha, m.descripcion, c.nombre AS categoria
    FROM movimientos m
    JOIN categorias c ON c.id = m.categoria_id AND c.usuario_id = m.usuario_id
    WHERE m.usuario_id = ?
      AND (? = '' OR m.descripcion LIKE ? OR c.nombre LIKE ?)
      AND (? = '' OR DATE_FORMAT(m.fecha, '%Y-%m') = ?)
      AND (? = 0 OR m.categoria_id = ?)
    ORDER BY m.fecha DESC, m.id DESC", 'isssssii', $uid, $q, $like, $like, $mes, $mes, $cat, $cat);

$total = filas('SELECT COUNT(*) AS n FROM movimientos WHERE usuario_id = ?', 'i', $uid)[0]['n'];
echo json_encode(['total' => $total, 'movimientos' => $movimientos]);

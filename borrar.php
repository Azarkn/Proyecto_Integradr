<?php
require 'partes/sesion.php';
$uid = guardia();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s = consulta('DELETE FROM movimientos WHERE id = ? AND usuario_id = ?', 'ii', (int) ($_POST['id'] ?? 0), $uid);
    if ($s->affected_rows) aviso('Movimiento borrado.');
    else aviso('No se encontró el movimiento.', 'error');
}
ir('index.php');

<?php
require 'partes/sesion.php';
$uid = guardia();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $nombre = trim($_POST['nombre'] ?? '');
    try {
        if (isset($_POST['borrar'])) {
            consulta('DELETE FROM categorias WHERE id = ? AND usuario_id = ?', 'ii', $id, $uid);
            aviso('Categoría borrada.');
        } elseif ($nombre === '' || strlen($nombre) > 50) {
            aviso('Escribe un nombre de hasta 50 caracteres.', 'error');
        } else {
            if ($id) consulta('UPDATE categorias SET nombre = ? WHERE id = ? AND usuario_id = ?', 'sii', $nombre, $id, $uid);
            else consulta('INSERT INTO categorias (nombre, usuario_id) VALUES (?, ?)', 'si', $nombre, $uid);
            aviso('Categoría guardada.');
        }
    } catch (mysqli_sql_exception $ex) {
        aviso($ex->getCode() === 1451 ? 'No se puede borrar: tiene movimientos.' : 'No se pudo guardar (¿nombre repetido?).', 'error');
    }
    ir('categorias.php');
}
require 'partes/cabecera.php';
?>
<section class="tarjeta">
  <h1>Categorías</h1>
  <form method="post"><label>Nueva <input name="nombre" maxlength="50" required></label><button>Agregar</button></form>
  <ul>
  <?php foreach (categorias($uid) as $c): ?>
    <li>
      <form method="post">
        <input type="hidden" name="id" value="<?= e($c['id']) ?>">
        <input name="nombre" maxlength="50" required value="<?= e($c['nombre']) ?>">
        <button>Guardar</button>
        <button class="peligro" name="borrar" formnovalidate onclick="return confirm('¿Borrar categoría?')">Borrar</button>
      </form>
    </li>
  <?php endforeach; ?>
  </ul>
</section>
<?php require 'partes/pie.php'; ?>

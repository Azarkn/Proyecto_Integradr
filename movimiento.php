<?php
require 'partes/sesion.php';
$uid = guardia();
$id = (int) ($_GET['id'] ?? 0);
$m = ['tipo' => 'gasto', 'monto' => '', 'fecha' => date('Y-m-d'), 'categoria_id' => 0, 'descripcion' => ''];
if ($id) {
    $r = filas('SELECT * FROM movimientos WHERE id = ? AND usuario_id = ?', 'ii', $id, $uid);
    if (!$r) { aviso('Ese movimiento no existe.', 'error'); ir('index.php'); }
    $m = $r[0];
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['tipo', 'monto', 'fecha', 'categoria_id', 'descripcion'] as $campo) {
        $m[$campo] = trim((string) ($_POST[$campo] ?? ''));
    }
    $cat = (int) $m['categoria_id'];
    $f = DateTime::createFromFormat('Y-m-d', $m['fecha']);
    if (!in_array($m['tipo'], ['ingreso', 'gasto'], true)) $error = 'Tipo no válido.';
    elseif (!is_numeric($m['monto']) || $m['monto'] < 0.01 || $m['monto'] > 99999999) $error = 'El monto debe ser mayor que cero.';
    elseif (!$f || $f->format('Y-m-d') !== $m['fecha']) $error = 'Fecha no válida.';
    elseif (!filas('SELECT id FROM categorias WHERE id = ? AND usuario_id = ?', 'ii', $cat, $uid)) $error = 'Elige una categoría.';
    elseif (strlen($m['descripcion']) > 150) $error = 'La descripción es demasiado larga.';
    else {
        if ($id) {
            consulta('UPDATE movimientos SET tipo = ?, monto = ?, fecha = ?, categoria_id = ?, descripcion = ? WHERE id = ? AND usuario_id = ?',
                'sdsisii', $m['tipo'], $m['monto'], $m['fecha'], $cat, $m['descripcion'], $id, $uid);
        } else {
            consulta('INSERT INTO movimientos (tipo, monto, fecha, categoria_id, descripcion, usuario_id) VALUES (?, ?, ?, ?, ?, ?)',
                'sdsisi', $m['tipo'], $m['monto'], $m['fecha'], $cat, $m['descripcion'], $uid);
        }
        aviso('Movimiento guardado.');
        ir('index.php');
    }
}
require 'partes/cabecera.php';
?>
<form method="post" class="tarjeta">
  <h1><?= $id ? 'Editar' : 'Nuevo' ?> movimiento</h1>
  <?php if ($error): ?><p class="mensaje error"><?= e($error) ?></p><?php endif; ?>
  <label>Tipo <select name="tipo">
    <option value="gasto">Gasto</option>
    <option value="ingreso" <?= $m['tipo'] === 'ingreso' ? 'selected' : '' ?>>Ingreso</option>
  </select></label>
  <label>Monto <input type="number" name="monto" step="0.01" min="0.01" required value="<?= e($m['monto']) ?>"></label>
  <label>Fecha <input type="date" name="fecha" required value="<?= e($m['fecha']) ?>"></label>
  <label>Categoría <select name="categoria_id">
  <?php foreach (categorias($uid) as $c): ?>
    <option value="<?= e($c['id']) ?>" <?= $c['id'] == $m['categoria_id'] ? 'selected' : '' ?>><?= e($c['nombre']) ?></option>
  <?php endforeach; ?>
  </select></label>
  <label>Descripción <input name="descripcion" maxlength="150" value="<?= e($m['descripcion']) ?>"></label>
  <button>Guardar</button> <a href="index.php">Cancelar</a>
</form>
<?php require 'partes/pie.php'; ?>

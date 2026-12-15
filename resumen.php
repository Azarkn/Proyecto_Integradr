<?php
require 'partes/sesion.php';
$uid = guardia();
$mes = (string) ($_GET['mes'] ?? date('Y-m'));
$totales = ['ingreso' => 0, 'gasto' => 0];
foreach (filas("SELECT tipo, SUM(monto) AS total FROM movimientos
    WHERE usuario_id = ? AND DATE_FORMAT(fecha, '%Y-%m') = ? GROUP BY tipo", 'is', $uid, $mes) as $f) {
    $totales[$f['tipo']] = $f['total'];
}
$gastos = filas("SELECT c.nombre, SUM(m.monto) AS total, COUNT(*) AS n FROM movimientos m
    JOIN categorias c ON c.id = m.categoria_id
    WHERE m.usuario_id = ? AND m.tipo = 'gasto' AND DATE_FORMAT(m.fecha, '%Y-%m') = ?
    GROUP BY c.id, c.nombre ORDER BY total DESC", 'is', $uid, $mes);
require 'partes/cabecera.php';
?>
<section class="tarjeta">
  <h1>Resumen del mes</h1>
  <form><label>Mes <input type="month" name="mes" value="<?= e($mes) ?>"></label><button>Ver</button></form>
  <p>Ingresos: <strong class="ingreso">$<?= number_format($totales['ingreso'], 2) ?></strong></p>
  <p>Gastos: <strong class="gasto">$<?= number_format($totales['gasto'], 2) ?></strong></p>
  <p>Saldo: <strong>$<?= number_format($totales['ingreso'] - $totales['gasto'], 2) ?></strong></p>
  <h2>Gasto por categoría</h2>
  <ul>
  <?php foreach ($gastos as $g): ?>
    <li><span><?= e($g['nombre']) ?> (<?= e($g['n']) ?>)</span><strong>$<?= number_format($g['total'], 2) ?></strong></li>
  <?php endforeach; ?>
  </ul>
  <?php if (!$gastos): ?><p>Sin gastos en este mes.</p><?php endif; ?>
</section>
<?php require 'partes/pie.php'; ?>

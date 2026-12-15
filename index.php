<?php
require 'partes/sesion.php';
$uid = guardia();
require 'partes/cabecera.php';
?>
<section class="tarjeta">
  <h1>Mis movimientos</h1>
  <p><a class="boton" href="movimiento.php">Nuevo movimiento</a></p>
  <p class="mensaje exito">Abajo aparecen todos los movimientos que has registrado. Para encontrar uno, escribe en “Buscar” o elige un mes o una categoría.</p>
  <form id="filtros">
    <label>Buscar <input name="q" placeholder="Ejemplo: comida"></label>
    <label>Mes <input type="month" name="mes"></label>
    <label>Categoría
      <select name="categoria"><option value="0">Todas</option>
      <?php foreach (categorias($uid) as $c): ?>
        <option value="<?= e($c['id']) ?>"><?= e($c['nombre']) ?></option>
      <?php endforeach; ?>
      </select>
    </label>
  </form>
  <h2>Lista de movimientos</h2>
  <p id="estado">Cargando…</p>
  <ul id="lista"></ul>
</section>
<?php require 'partes/pie.php'; ?>

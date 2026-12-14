<?php
require 'conexion.php';

// Cuenta las tablas de la base de datos actual
$resultado = $conexion->query('SHOW TABLES');
$total = $resultado->num_rows;

require 'partes/cabecera.php';
?>
<section class="tarjeta">
  <h1>Cuentas Claras</h1>
  <p>Registra tus ingresos y gastos para saber en qué se te va el dinero.</p>
  <p class="mensaje exito">Conexión correcta. Número de tablas: <?= htmlspecialchars((string) $total) ?>.</p>
</section>
<?php require 'partes/pie.php'; ?>

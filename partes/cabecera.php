<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cuentas Claras</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Poppins:wght@400;700&display=swap">
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header class="cabecera">
  <a class="logo" href="index.php"><strong>Cuentas</strong><span>Claras</span></a>
  <nav>
  <?php if (!empty($_SESSION['usuario_id'])): ?>
    <a href="index.php">Movimientos</a><a href="categorias.php">Categorías</a>
    <a href="resumen.php">Resumen</a><a href="salir.php">Salir</a>
  <?php else: ?>
    <a href="login.php">Iniciar sesión</a><a href="registro.php">Crear cuenta</a>
  <?php endif; ?>
  </nav>
</header>
<main>
<?php if (!empty($_SESSION['aviso'])): ?>
  <p class="mensaje <?= e($_SESSION['aviso'][1]) ?>"><?= e($_SESSION['aviso'][0]) ?></p>
  <?php unset($_SESSION['aviso']); endif; ?>

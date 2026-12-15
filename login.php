<?php
require 'partes/sesion.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = filas('SELECT id, password_hash FROM usuarios WHERE correo = ?', 's', trim($_POST['correo'] ?? ''));
    if ($u && password_verify($_POST['clave'] ?? '', $u[0]['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $u[0]['id'];
        ir('index.php');
    }
    $error = 'Correo o contraseña incorrectos.';
}
require 'partes/cabecera.php';
?>
<form method="post" class="tarjeta">
  <h1>Iniciar sesión</h1>
  <?php if ($error): ?><p class="mensaje error"><?= e($error) ?></p><?php endif; ?>
  <label>Correo <input type="email" name="correo" required></label>
  <label>Contraseña <input type="password" name="clave" required></label>
  <button>Entrar</button>
</form>
<?php require 'partes/pie.php'; ?>

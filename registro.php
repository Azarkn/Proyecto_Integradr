<?php
require 'partes/sesion.php';
$error = '';
$nombre = trim($_POST['nombre'] ?? '');
$correo = trim($_POST['correo'] ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clave = $_POST['clave'] ?? '';
    if ($nombre === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($clave) < 8) {
        $error = 'Escribe tu nombre, un correo válido y una contraseña de 8 caracteres o más.';
    } else {
        try {
            consulta('INSERT INTO usuarios (nombre, correo, password_hash) VALUES (?, ?, ?)',
                'sss', $nombre, $correo, password_hash($clave, PASSWORD_DEFAULT));
            $id = $conexion->insert_id;
            foreach (['Comida', 'Transporte', 'Escuela', 'Ocio', 'Sueldo', 'Otros'] as $cat) {
                consulta('INSERT INTO categorias (usuario_id, nombre) VALUES (?, ?)', 'is', $id, $cat);
            }
            aviso('Cuenta creada. Inicia sesión.');
            ir('login.php');
        } catch (mysqli_sql_exception $ex) {
            $error = $ex->getCode() === 1062 ? 'Ese correo ya está registrado.' : 'No se pudo crear la cuenta.';
        }
    }
}
require 'partes/cabecera.php';
?>
<form method="post" class="tarjeta">
  <h1>Crear cuenta</h1>
  <?php if ($error): ?><p class="mensaje error"><?= e($error) ?></p><?php endif; ?>
  <label>Nombre <input name="nombre" maxlength="100" required value="<?= e($nombre) ?>"></label>
  <label>Correo <input type="email" name="correo" maxlength="150" required value="<?= e($correo) ?>"></label>
  <label>Contraseña <input type="password" name="clave" minlength="8" required></label>
  <button>Registrarme</button>
</form>
<?php require 'partes/pie.php'; ?>

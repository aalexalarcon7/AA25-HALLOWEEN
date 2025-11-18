<?php
require_once __DIR__ . '/../src/auth.php';
$err = null; $ok = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  [$success, $msg] = register(trim($_POST['nombre'] ?? ''), $_POST['clave'] ?? '');
  if ($success) {
    $ok = 'Usuario creado. Ya podés iniciar sesión.';
  } else {
    $err = 'No se pudo crear: ' . htmlspecialchars($msg);
  }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Registro</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <div class="header"><h1>Registro</h1><a class="btn" href="index.php">Inicio</a></div>
  <?php if ($ok): ?><div class="flash ok"><?=$ok?></div><?php endif; ?>
  <?php if ($err): ?><div class="flash err"><?=$err?></div><?php endif; ?>
  <div class="card">
    <form method="post">
      <label>Nombre de usuario</label>
      <input name="nombre" maxlength="50" required>
      <label>Contraseña</label>
      <input name="clave" type="password" required>
      <div style="margin-top:12px"><button class="btn btn-primary">Crear cuenta</button></div>
    </form>
  </div>
</div>
</body>
</html>

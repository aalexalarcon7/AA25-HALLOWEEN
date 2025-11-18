<?php
require_once __DIR__ . '/../src/auth.php';
$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $ok = login($_POST['nombre'] ?? '', $_POST['clave'] ?? '');
  if ($ok) {
    header('Location: index.php?m=Bienvenido');
    exit;
  } else {
    $err = 'Usuario o contraseña incorrectos.';
  }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Ingresar</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <div class="header"><h1>Ingresar</h1><a class="btn" href="index.php">Inicio</a></div>
  <?php if ($err): ?><div class="flash err"><?=$err?></div><?php endif; ?>
  <div class="card">
    <form method="post">
      <label>Nombre de usuario</label>
      <input name="nombre" required>
      <label>Contraseña</label>
      <input name="clave" type="password" required>
      <div style="margin-top:12px"><button class="btn btn-primary">Entrar</button></div>
    </form>
    <p>¿No tenés cuenta? <a href="registro.php">Registrate</a></p>
  </div>
</div>
</body>
</html>

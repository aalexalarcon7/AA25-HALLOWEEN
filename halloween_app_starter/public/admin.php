<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/functions.php';
require_once __DIR__ . '/../src/csrf.php';

if (!is_admin()) {
  header('Location: index.php?m=Acceso no autorizado');
  exit;
}

$err = null; $ok = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check($_POST['csrf'] ?? '')) {
    $err = 'Token inválido. Refrescar la página.';
  } else {
    $nombre = trim($_POST['nombre'] ?? '');
    $desc = trim($_POST['descripcion'] ?? '');
    $foto_name = null;

    if (!empty($_FILES['foto']['name'])) {
      $allowed = ['image/jpeg' => '.jpg', 'image/png' => '.png', 'image/webp' => '.webp'];
      $mime = mime_content_type($_FILES['foto']['tmp_name']);
      if (!isset($allowed[$mime])) {
        $err = 'Formato no permitido.';
      } else if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
        $err = 'La imagen supera 2MB.';
      } else {
        $ext = $allowed[$mime];
        $foto_name = uniqid('foto_') . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__ . '/uploads/' . $foto_name);
      }
    }

    if (!$err) {
      [$success, $msg] = disfraz_add($nombre, $desc, $foto_name);
      if ($success) $ok = 'Disfraz agregado.'; else $err = 'Error: ' . htmlspecialchars($msg);
    }
  }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Admin – Nuevo disfraz</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <div class="header">
    <h1>Panel Admin</h1>
    <div class="nav">
      <a class="btn" href="index.php">Inicio</a>
      <a class="btn" href="logout.php">Salir</a>
    </div>
  </div>
  <?php if ($ok): ?><div class="flash ok"><?=$ok?></div><?php endif; ?>
  <?php if ($err): ?><div class="flash err"><?=$err?></div><?php endif; ?>
  <div class="card">
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="csrf" value="<?=htmlspecialchars(csrf_token())?>">
      <label>Nombre del disfraz</label>
      <input name="nombre" maxlength="50" required>
      <label>Descripción</label>
      <textarea name="descripcion" rows="4" required></textarea>
      <label>Foto (JPG, PNG, WEBP; máx 2MB)</label>
      <input type="file" name="foto" accept="image/*">
      <div style="margin-top:12px"><button class="btn btn-primary">Agregar</button></div>
    </form>
  </div>
</div>
</body>
</html>

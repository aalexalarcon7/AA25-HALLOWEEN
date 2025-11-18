<?php
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/functions.php';
require_once __DIR__ . '/../src/auth.php';

$disfraces = disfraz_all();
$user = current_user();
$flash = $_GET['m'] ?? null;
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Halloween – Votá tu disfraz favorito</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <div class="header">
    <h1>🎃 Desafío Halloween – Votación</h1>
    <div class="nav">
      <?php if ($user): ?>
        <span class="badge">Hola, <?=htmlspecialchars($user['nombre'])?></span>
        <?php if ($user['is_admin']): ?>
          <a class="btn" href="admin.php">Admin</a>
        <?php endif; ?>
        <a class="btn" href="logout.php">Salir</a>
      <?php else: ?>
        <a class="btn" href="login.php">Ingresar</a>
        <a class="btn btn-primary" href="registro.php">Registrarme</a>
      <?php endif; ?>
    </div>
  </div>

  <?php if ($flash): ?>
    <div class="flash ok"><?=htmlspecialchars($flash)?></div>
  <?php endif; ?>

  <div class="card">
    <p>Elegí tu favorito. Un usuario puede votar una sola vez por cada disfraz.</p>
    <div class="grid">
      <?php foreach ($disfraces as $d): ?>
        <div class="disfraz card">
          <?php if ($d['foto']): ?>
            <img src="<?= 'uploads/' . htmlspecialchars($d['foto']) ?>" alt="Foto de <?=htmlspecialchars($d['nombre'])?>">
          <?php else: ?>
            <img src="https://picsum.photos/seed/<?= (int)$d['id'] ?>/600/400" alt="Disfraz">
          <?php endif; ?>
          <h3><?=htmlspecialchars($d['nombre'])?></h3>
          <p><?=nl2br(htmlspecialchars($d['descripcion']))?></p>
          <div style="display:flex;align-items:center;justify-content:space-between;margin-top:8px">
            <span class="badge">🗳️ <?=$d['votos']?> votos</span>
            <?php if ($user): ?>
              <form method="post" action="vote.php" style="margin:0">
                <input type="hidden" name="id_disfraz" value="<?=$d['id']?>">
                <button class="btn btn-primary">Votar</button>
              </form>
            <?php else: ?>
              <a class="btn" href="login.php">Ingresá para votar</a>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="footer">Hecho con 💀 para la semana de Halloween</div>
</div>
</body>
</html>

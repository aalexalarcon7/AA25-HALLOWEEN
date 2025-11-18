<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/functions.php';

if (!is_logged()) {
  header('Location: login.php');
  exit;
}
$id_disfraz = (int)($_POST['id_disfraz'] ?? 0);
if ($id_disfraz <= 0) {
  header('Location: index.php?m=Disfraz inválido');
  exit;
}
[$ok, $msg] = vote($_SESSION['user']['id'], $id_disfraz);
if ($ok) {
  header('Location: index.php?m=¡Voto contado!');
} else {
  header('Location: index.php?m=' . urlencode($msg ?: 'No se pudo votar'));
}
exit;

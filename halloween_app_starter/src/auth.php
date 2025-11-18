<?php
require_once __DIR__ . '/db.php';
session_start();

function current_user() {
  return $_SESSION['user'] ?? null;
}

function is_logged() : bool {
  return !!current_user();
}

function is_admin() : bool {
  return is_logged() && !empty($_SESSION['user']['is_admin']);
}

function login($nombre, $clave) : bool {
  $pdo = db();
  $st = $pdo->prepare('SELECT * FROM usuarios WHERE nombre = ? LIMIT 1');
  $st->execute([$nombre]);
  $u = $st->fetch();
  if ($u && password_verify($clave, $u['clave_hash'])) {
    $_SESSION['user'] = ['id' => (int)$u['id'], 'nombre' => $u['nombre'], 'is_admin' => (int)$u['is_admin']];
    return true;
  }
  return false;
}

function register($nombre, $clave) : array {
  $pdo = db();
  // primer usuario con nombre "admin" será admin
  $is_admin = strtolower($nombre) === 'admin' ? 1 : 0;
  $hash = password_hash($clave, PASSWORD_DEFAULT);
  try {
    $st = $pdo->prepare('INSERT INTO usuarios (nombre, clave_hash, is_admin) VALUES (?, ?, ?)');
    $st->execute([$nombre, $hash, $is_admin]);
    return [true, null];
  } catch (PDOException $e) {
    return [false, $e->getMessage()];
  }
}

function logout() {
  session_destroy();
}
?>
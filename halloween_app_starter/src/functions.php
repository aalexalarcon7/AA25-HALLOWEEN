<?php
// src/functions.php
require_once __DIR__ . '/db.php';

function disfraz_all() : array {
  $pdo = db();
  $st = $pdo->query('SELECT id, nombre, descripcion, votos, foto FROM disfraces WHERE eliminado = 0 ORDER BY votos DESC, id DESC');
  return $st->fetchAll();
}

function disfraz_add($nombre, $descripcion, $foto_path = null) : array {
  $pdo = db();
  $st = $pdo->prepare('INSERT INTO disfraces (nombre, descripcion, foto) VALUES (?, ?, ?)');
  try {
    $st->execute([$nombre, $descripcion, $foto_path]);
    return [true, null];
  } catch (PDOException $e) {
    return [false, $e->getMessage()];
  }
}

function vote($id_usuario, $id_disfraz) : array {
  $pdo = db();
  try {
    $pdo->beginTransaction();
    // inserta voto único
    $st = $pdo->prepare('INSERT INTO votos (id_usuario, id_disfraz) VALUES (?, ?)');
    $st->execute([$id_usuario, $id_disfraz]);
    // suma 1
    $st2 = $pdo->prepare('UPDATE disfraces SET votos = votos + 1 WHERE id = ?');
    $st2->execute([$id_disfraz]);
    $pdo->commit();
    return [true, null];
  } catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    // error por voto duplicado
    if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
      return [false, 'Ya votaste este disfraz.'];
    }
    return [false, $e->getMessage()];
  }
}
?>
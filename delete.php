<?php
require_once 'config.php'; require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: admin.php'); exit; }
$id = (int)($_POST['id'] ?? 0);
$q = db()->prepare('SELECT image FROM parts WHERE id=?'); $q->execute([$id]); $image = $q->fetchColumn();
db()->prepare('DELETE FROM parts WHERE id=?')->execute([$id]);
if ($image && is_file(__DIR__.'/uploads/'.$image)) unlink(__DIR__.'/uploads/'.$image);
header('Location: admin.php?deleted=1'); exit;

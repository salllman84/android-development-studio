<?php require __DIR__.'/../config.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
if ($id) {
  $stmt = $pdo->prepare('DELETE FROM posts WHERE id=?');
  $stmt->execute([$id]);
}
header('Location: /admin/dashboard.php');
exit;
?>

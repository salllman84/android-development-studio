<?php require __DIR__.'/../config.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM posts WHERE id=?');
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post) { die('Post not found'); }
$err='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $slug  = trim($_POST['slug'] ?? '');
  $content = $_POST['content'] ?? '';
  $status = $_POST['status'] ?? 'draft';
  if (!$title || !$slug) { $err = 'Title and slug are required.'; }
  else {
    $stmtU = $pdo->prepare("UPDATE posts SET title=?, slug=?, content=?, status=?, updated_at=NOW(), published_at = CASE WHEN ?='published' THEN COALESCE(published_at, NOW()) ELSE NULL END WHERE id=?");
    try {
      $stmtU->execute([$title,$slug,$content,$status,$status,$id]);
      header('Location: /admin/dashboard.php'); exit;
    } catch (Exception $e) { $err = 'Slug may already exist.'; }
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Post</title>
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div class="admin-wrap">
  <h1>Edit Post</h1>
  <?php if ($err): ?><p style="color:#d93025;"><?= e($err) ?></p><?php endif; ?>
  <form method="post">
    <div class="form-field"><label>Title<br><input name="title" value="<?= e($post['title']) ?>" required></label></div>
    <div class="form-field"><label>Slug (unique)<br><input name="slug" value="<?= e($post['slug']) ?>" required></label></div>
    <div class="form-field"><label>Content (HTML allowed)<br><textarea name="content" rows="14"><?= e($post['content']) ?></textarea></label></div>
    <div class="form-field"><label>Status<br>
      <select name="status">
        <option value="draft" <?= $post['status']==='draft'?'selected':'' ?>>draft</option>
        <option value="published" <?= $post['status']==='published'?'selected':'' ?>>published</option>
      </select>
    </label></div>
    <div class="toolbar">
      <button class="btn btn-primary" type="submit">Save</button>
      <a class="btn" href="/admin/dashboard.php">Cancel</a>
    </div>
  </form>
</div>
</body>
</html>

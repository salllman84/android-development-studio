<?php require __DIR__.'/../config.php';
require_login();
$err = '';$msg='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $slug  = trim($_POST['slug'] ?? '');
  $content = $_POST['content'] ?? '';
  $status = $_POST['status'] ?? 'draft';
  if (!$title || !$slug) { $err = 'Title and slug are required.'; }
  else {
    $stmt = $pdo->prepare("INSERT INTO posts (title,slug,content,status,published_at) VALUES (?,?,?,?, CASE WHEN ?='published' THEN NOW() ELSE NULL END)");
    try {
      $stmt->execute([$title, $slug, $content, $status, $status]);
      header('Location: /admin/dashboard.php'); exit;
    } catch (Exception $e) { $err = 'Slug already exists or error occurred.'; }
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>New Post</title>
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div class="admin-wrap">
  <h1>New Post</h1>
  <?php if ($err): ?><p style="color:#d93025;"><?= e($err) ?></p><?php endif; ?>
  <form method="post">
    <div class="form-field"><label>Title<br><input name="title" required></label></div>
    <div class="form-field"><label>Slug (unique, URL‑safe)<br><input name="slug" required></label></div>
    <div class="form-field"><label>Content (HTML allowed)<br><textarea name="content" rows="14" placeholder="<p>Your post HTML…</p>"></textarea></label></div>
    <div class="form-field"><label>Status<br>
      <select name="status"><option value="draft">draft</option><option value="published">published</option></select>
    </label></div>
    <div class="toolbar">
      <button class="btn btn-primary" type="submit">Publish / Save</button>
      <a class="btn" href="/admin/dashboard.php">Cancel</a>
    </div>
  </form>
</div>
</body>
</html>

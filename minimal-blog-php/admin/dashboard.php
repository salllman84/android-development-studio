<?php require __DIR__.'/../config.php';
require_login();
$stmt = $pdo->query("SELECT id,title,slug,status,updated_at,published_at,created_at FROM posts ORDER BY COALESCE(updated_at, created_at) DESC");
$posts = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard</title>
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div class="admin-wrap">
  <div style="display:flex;justify-content:space-between;align-items:center;">
    <h1>Dashboard</h1>
    <div>
      <a class="btn" href="/admin/post-new.php">New Post</a>
      <a class="btn" href="/admin/logout.php">Logout</a>
    </div>
  </div>
  <table class="table">
    <thead><tr><th>Title</th><th>Status</th><th>Slug</th><th>Updated</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($posts as $p): ?>
      <tr>
        <td><?= e($p['title']) ?></td>
        <td><span class="badge"><?= e($p['status']) ?></span></td>
        <td><?= e($p['slug']) ?></td>
        <td><?= e($p['updated_at'] ?: $p['created_at']) ?></td>
        <td>
          <a class="btn" href="/admin/post-edit.php?id=<?= (int)$p['id'] ?>">Edit</a>
          <a class="btn" href="/admin/delete.php?id=<?= (int)$p['id'] ?>" onclick="return confirm('Delete this post?');">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>

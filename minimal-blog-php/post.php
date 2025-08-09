<?php require __DIR__.'/config.php';
$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM posts WHERE slug = ? AND status='published' LIMIT 1");
$stmt->execute([$slug]);
$post = $stmt->fetch();
if (!$post) { http_response_code(404); die('Post not found'); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($post['title']) ?></title>
  <link rel="stylesheet" href="/assets/style.css">
  <meta name="description" content="<?= e(excerpt($post['content'])) ?>">
</head>
<body>
<header>
  <div class="container" style="display:flex;justify-content:space-between;align-items:center;">
    <div class="site-title">Minimal Blog</div>
    <nav class="nav">
      <a class="btn" href="/">Home</a>
      <a class="btn" href="/admin/login.php">Admin</a>
    </nav>
  </div>
</header>
<div class="container">
  <article>
    <h1 style="font-size:36px;margin:10px 0 6px;"><?= e($post['title']) ?></h1>
    <?php if ($post['published_at']): ?>
      <div class="meta">Published <?= date('M j, Y', strtotime($post['published_at'])) ?></div>
    <?php endif; ?>
    <div style="margin-top:16px;line-height:1.7;">
      <?= $post['content'] ?>
    </div>
  </article>
</div>
<footer>
  <div class="container">© <?= date('Y') ?> Minimal Blog</div>
</footer>
</body>
</html>

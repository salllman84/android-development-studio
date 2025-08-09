<?php require __DIR__.'/config.php';
$q = trim($_GET['q'] ?? '');
$like = "%".$q."%";
$stmt = $pdo->prepare("SELECT id,title,slug,content,published_at FROM posts WHERE status='published' AND (title LIKE ? OR content LIKE ?) ORDER BY published_at DESC LIMIT 50");
$stmt->execute([$like, $like]);
$posts = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Search: <?= e($q) ?></title>
  <link rel="stylesheet" href="/assets/style.css">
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
  <form class="searchbar" action="/search.php" method="get">
    <input type="text" name="q" placeholder="Search posts…" value="<?= e($q) ?>">
    <button type="submit">Search</button>
  </form>

  <h2>Results</h2>
  <?php if (!$posts): ?>
    <p>No posts found.</p>
  <?php endif; ?>
  <?php foreach ($posts as $p): ?>
    <article class="post">
      <h2><a href="/post.php?slug=<?= e($p['slug']) ?>"><?= e($p['title']) ?></a></h2>
      <div class="meta">Published <?= date('M j, Y', strtotime($p['published_at'])) ?></div>
      <p><?= e(excerpt($p['content'])) ?></p>
      <a class="btn" href="/post.php?slug=<?= e($p['slug']) ?>">Read</a>
    </article>
  <?php endforeach; ?>
</div>
<footer>
  <div class="container">© <?= date('Y') ?> Minimal Blog</div>
</footer>
</body>
</html>

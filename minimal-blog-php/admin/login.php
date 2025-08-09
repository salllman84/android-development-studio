<?php require __DIR__.'/../config.php';
if (is_logged_in()) { header('Location: /admin/dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';
  $stmt = $pdo->prepare('SELECT id, password_hash, name FROM users WHERE email = ?');
  $stmt->execute([$email]);
  $user = $stmt->fetch();
  if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    header('Location: /admin/dashboard.php'); exit;
  } else { $error = 'Invalid credentials'; }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login</title>
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div class="admin-wrap">
  <h1>Sign in</h1>
  <?php if ($error): ?><p style="color:#d93025;"><?= e($error) ?></p><?php endif; ?>
  <form method="post">
    <div class="form-field"><label>Email<br><input type="email" name="email" required></label></div>
    <div class="form-field"><label>Password<br><input type="password" name="password" required></label></div>
    <button class="btn btn-primary" type="submit">Login</button>
  </form>
</div>
</body>
</html>

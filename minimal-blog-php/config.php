<?php
$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_NAME = getenv('DB_NAME') ?: 'blogcms';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';

try {
  $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (Exception $e) {
  die('DB connection failed: ' . htmlspecialchars($e->getMessage()));
}

if (session_status() === PHP_SESSION_NONE) { session_start(); }

function is_logged_in(): bool { return !empty($_SESSION['user_id']); }
function require_login() { if (!is_logged_in()) { header('Location: /admin/login.php'); exit; } }
function e(string $str): string { return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); }
function excerpt(string $html, int $len=160): string {
  $text = trim(strip_tags($html));
  if (mb_strlen($text) <= $len) return $text;
  return mb_substr($text, 0, $len) . '…';
}
?>

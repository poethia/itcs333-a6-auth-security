<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/../src/users.php';
require __DIR__ . '/../src/csrf.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!is_string($token) || !csrf_validate($token)) {
        http_response_code(403);
        exit('Invalid CSRF token');
    }
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        http_response_code(400);
        $error = 'Username and password are required.';
    } elseif (!user_create($username, $password)) {
        http_response_code(409);
        $error = 'Username already taken.';
    } else {
        header('Location: login.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Register</title></head>
<body>
  <h1>Register</h1>
  <?php if ($error): ?><p><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
    <input name="username" placeholder="Username" required>
    <input name="password" type="password" placeholder="Password" required>
    <button type="submit">Register</button>
  </form>
  <a href="login.php">Login</a>
</body>
</html>
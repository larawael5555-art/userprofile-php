<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit;
}

$errors = [];
$old = ['email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $old = ['email' => $email];

    if ($email === '' || $password === '') {
        $errors['general'] = 'Please enter both email and password.';
    } else {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors['general'] = 'Incorrect email or password.';
        } else {
            $_SESSION['user_id'] = $user['id'];
            header('Location: profile.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Log In — User Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="auth-wrap">
  <div class="auth-card">
    <p class="brand-mark">Project 5 / User Profile</p>
    <div class="card-panel">
      <h2>Welcome back</h2>
      <p class="subhead">Log in to view and manage your profile.</p>

      <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-error-custom mb-3"><?= htmlspecialchars($errors['general']) ?></div>
      <?php endif; ?>

      <form action="login.php" method="POST" novalidate>
        <div class="mb-3">
          <label class="form-label" for="email">Email</label>
          <input type="text" class="form-control" id="email" name="email" value="<?= htmlspecialchars($old['email']) ?>">
        </div>
        <div class="mb-4">
          <label class="form-label" for="password">Password</label>
          <input type="password" class="form-control" id="password" name="password">
        </div>
        <button type="submit" class="btn btn-primary-solid w-100">Log In</button>
      </form>

      <div class="demo-note">
        Demo account — email: <strong>demo@example.com</strong>, password: <strong>password123</strong>
      </div>
    </div>

    <div class="auth-footer">
      Don't have an account? <a href="register.php">Register</a>
    </div>
  </div>
</div>

</body>
</html>

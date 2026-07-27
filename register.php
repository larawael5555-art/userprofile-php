<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit;
}

$errors = [];
$old = ['full_name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = [
        'full_name' => trim($_POST['full_name'] ?? ''),
        'email'     => trim($_POST['email'] ?? ''),
    ];
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($old['full_name'] === '') {
        $errors['full_name'] = 'Full name is required.';
    }
    if ($old['email'] === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if ($password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (mb_strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters.';
    }
    if ($confirm !== $password) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $pdo = get_db_connection();

        $check = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $check->execute(['email' => $old['email']]);
        if ($check->fetch()) {
            $errors['email'] = 'An account with this email already exists.';
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO users (full_name, email, password_hash) VALUES (:full_name, :email, :password_hash)'
            );
            $stmt->execute([
                'full_name'     => $old['full_name'],
                'email'         => $old['email'],
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);

            $_SESSION['user_id'] = (int)$pdo->lastInsertId();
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
<title>Register — User Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="auth-wrap">
  <div class="auth-card">
    <p class="brand-mark">Project 5 / User Profile</p>
    <div class="card-panel">
      <h2>Create your account</h2>
      <p class="subhead">Sign up to get your own profile.</p>

      <form action="register.php" method="POST" novalidate>
        <div class="mb-3">
          <label class="form-label" for="full_name">Full Name</label>
          <input type="text" class="form-control <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
                 id="full_name" name="full_name" value="<?= htmlspecialchars($old['full_name']) ?>">
          <?php if (isset($errors['full_name'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['full_name']) ?></div><?php endif; ?>
        </div>
        <div class="mb-3">
          <label class="form-label" for="email">Email</label>
          <input type="text" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                 id="email" name="email" value="<?= htmlspecialchars($old['email']) ?>">
          <?php if (isset($errors['email'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['email']) ?></div><?php endif; ?>
        </div>
        <div class="mb-3">
          <label class="form-label" for="password">Password</label>
          <input type="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                 id="password" name="password">
          <div class="form-hint">At least 8 characters.</div>
          <?php if (isset($errors['password'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['password']) ?></div><?php endif; ?>
        </div>
        <div class="mb-4">
          <label class="form-label" for="confirm_password">Confirm Password</label>
          <input type="password" class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                 id="confirm_password" name="confirm_password">
          <?php if (isset($errors['confirm_password'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['confirm_password']) ?></div><?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary-solid w-100">Create Account</button>
      </form>
    </div>

    <div class="auth-footer">
      Already have an account? <a href="login.php">Log in</a>
    </div>
  </div>
</div>

</body>
</html>

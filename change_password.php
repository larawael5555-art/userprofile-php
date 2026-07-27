<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

$user = require_login();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post = [
        'current_password' => $_POST['current_password'] ?? '',
        'new_password'      => $_POST['new_password'] ?? '',
        'confirm_password'  => $_POST['confirm_password'] ?? '',
    ];

    $errors = validate_password_change($post, $user['password_hash']);

    if (empty($errors)) {
        try {
            $pdo = get_db_connection();
            $stmt = $pdo->prepare('UPDATE users SET password_hash = :password_hash WHERE id = :id');
            $stmt->execute([
                'password_hash' => password_hash($post['new_password'], PASSWORD_DEFAULT),
                'id'            => $user['id'],
            ]);
            flash_set('success', 'Your password has been changed.');
            header('Location: profile.php');
            exit;
        } catch (PDOException $e) {
            $errors['general'] = 'Could not change your password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Change Password — User Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="topbar">
  <div class="page py-0">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <p class="brand-mark mb-0">Project 5 / User Profile</p>
        <h1>My Profile</h1>
      </div>
      <a class="nav-link" href="profile.php">← Back to Profile</a>
    </div>
  </div>
</header>

<div class="page">
  <div class="card-panel">
    <h2>Change Password</h2>
    <p class="subhead">Enter your current password, then choose a new one.</p>

    <?php if (!empty($errors['general'])): ?>
      <div class="alert alert-error-custom mb-3"><?= htmlspecialchars($errors['general']) ?></div>
    <?php endif; ?>

    <form action="change_password.php" method="POST" novalidate>

      <div class="mb-3">
        <label class="form-label" for="current_password">Current Password</label>
        <input type="password" class="form-control <?= isset($errors['current_password']) ? 'is-invalid' : '' ?>"
               id="current_password" name="current_password">
        <?php if (isset($errors['current_password'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['current_password']) ?></div><?php endif; ?>
      </div>

      <div class="mb-3">
        <label class="form-label" for="new_password">New Password</label>
        <input type="password" class="form-control <?= isset($errors['new_password']) ? 'is-invalid' : '' ?>"
               id="new_password" name="new_password">
        <div class="form-hint">At least 8 characters.</div>
        <?php if (isset($errors['new_password'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['new_password']) ?></div><?php endif; ?>
      </div>

      <div class="mb-4">
        <label class="form-label" for="confirm_password">Confirm New Password</label>
        <input type="password" class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
               id="confirm_password" name="confirm_password">
        <?php if (isset($errors['confirm_password'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['confirm_password']) ?></div><?php endif; ?>
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary-solid">Update Password</button>
        <a href="profile.php" class="btn btn-outline-soft">Cancel</a>
      </div>

    </form>
  </div>
</div>

</body>
</html>

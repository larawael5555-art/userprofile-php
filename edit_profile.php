<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

$user = require_login();

$errors = [];
$old = [
    'full_name' => $user['full_name'],
    'email'     => $user['email'],
    'phone'     => $user['phone'] ?? '',
    'bio'       => $user['bio'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = [
        'full_name' => trim($_POST['full_name'] ?? ''),
        'email'     => trim($_POST['email'] ?? ''),
        'phone'     => trim($_POST['phone'] ?? ''),
        'bio'       => trim($_POST['bio'] ?? ''),
    ];

    $errors = validate_profile($old);

    // Email must stay unique across other accounts
    if (empty($errors['email'])) {
        $pdo = get_db_connection();
        $check = $pdo->prepare('SELECT id FROM users WHERE email = :email AND id != :id');
        $check->execute(['email' => $old['email'], 'id' => $user['id']]);
        if ($check->fetch()) {
            $errors['email'] = 'This email is already used by another account.';
        }
    }

    if (empty($errors)) {
        try {
            $pdo = get_db_connection();
            $stmt = $pdo->prepare(
                'UPDATE users SET full_name = :full_name, email = :email, phone = :phone, bio = :bio WHERE id = :id'
            );
            $stmt->execute([
                'full_name' => $old['full_name'],
                'email'     => $old['email'],
                'phone'     => $old['phone'] !== '' ? $old['phone'] : null,
                'bio'       => $old['bio'] !== '' ? $old['bio'] : null,
                'id'        => $user['id'],
            ]);
            flash_set('success', 'Your profile has been updated.');
            header('Location: profile.php');
            exit;
        } catch (PDOException $e) {
            $errors['general'] = 'Could not update your profile. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile — User Profile</title>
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
    <h2>Edit Profile</h2>
    <p class="subhead">Update your personal information.</p>

    <?php if (!empty($errors['general'])): ?>
      <div class="alert alert-error-custom mb-3"><?= htmlspecialchars($errors['general']) ?></div>
    <?php endif; ?>

    <form action="edit_profile.php" method="POST" novalidate>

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
        <label class="form-label" for="phone">Phone <span class="text-muted fw-normal">(optional)</span></label>
        <input type="text" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
               id="phone" name="phone" value="<?= htmlspecialchars($old['phone']) ?>">
        <?php if (isset($errors['phone'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['phone']) ?></div><?php endif; ?>
      </div>

      <div class="mb-4">
        <label class="form-label" for="bio">Bio <span class="text-muted fw-normal">(optional)</span></label>
        <textarea class="form-control <?= isset($errors['bio']) ? 'is-invalid' : '' ?>"
                  id="bio" name="bio" rows="3" maxlength="255"><?= htmlspecialchars($old['bio']) ?></textarea>
        <div class="form-hint">Up to 255 characters.</div>
        <?php if (isset($errors['bio'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['bio']) ?></div><?php endif; ?>
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary-solid">Save Changes</button>
        <a href="profile.php" class="btn btn-outline-soft">Cancel</a>
      </div>

    </form>
  </div>
</div>

</body>
</html>

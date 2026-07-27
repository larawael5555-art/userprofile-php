<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

$user = require_login();
$flash = flash_get();

$initial = strtoupper(substr($user['full_name'], 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile — User Profile</title>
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
      <a class="nav-link muted" href="logout.php">Log Out</a>
    </div>
  </div>
</header>

<div class="page">

  <?php if ($flash): ?>
    <div class="alert <?= $flash['type'] === 'success' ? 'alert-success-custom' : 'alert-error-custom' ?> mb-4" role="alert">
      <?= htmlspecialchars($flash['message']) ?>
    </div>
  <?php endif; ?>

  <div class="card-panel">
    <div class="profile-header">
      <div class="avatar-circle"><?= htmlspecialchars($initial) ?></div>
      <div>
        <h2><?= htmlspecialchars($user['full_name']) ?></h2>
        <p class="profile-email"><?= htmlspecialchars($user['email']) ?></p>
      </div>
    </div>

    <div class="profile-field">
      <div class="label">Full Name</div>
      <div class="value"><?= htmlspecialchars($user['full_name']) ?></div>
    </div>
    <div class="profile-field">
      <div class="label">Email</div>
      <div class="value"><?= htmlspecialchars($user['email']) ?></div>
    </div>
    <div class="profile-field">
      <div class="label">Phone</div>
      <div class="value"><?= $user['phone'] !== null && $user['phone'] !== '' ? htmlspecialchars($user['phone']) : '<span class="text-muted">Not set</span>' ?></div>
    </div>
    <div class="profile-field">
      <div class="label">Bio</div>
      <div class="value"><?= $user['bio'] !== null && $user['bio'] !== '' ? htmlspecialchars($user['bio']) : '<span class="text-muted">Not set</span>' ?></div>
    </div>
    <div class="profile-field">
      <div class="label">Member Since</div>
      <div class="value"><?= htmlspecialchars(date('M j, Y', strtotime($user['created_at']))) ?></div>
    </div>

    <div class="action-row">
      <a href="edit_profile.php" class="btn btn-primary-solid">Edit Profile</a>
      <a href="change_password.php" class="btn btn-outline-soft">Change Password</a>
    </div>
  </div>

</div>

</body>
</html>

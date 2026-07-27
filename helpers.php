<?php
// Shared helpers: auth guard, flash messaging, validation

function require_login(): array {
    if (empty($_SESSION['user_id'])) {
        flash_set('error', 'Please log in to continue.');
        header('Location: login.php');
        exit;
    }
    $pdo = get_db_connection();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
    $stmt->execute(['id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user) {
        session_destroy();
        header('Location: login.php');
        exit;
    }
    return $user;
}

function flash_set(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function flash_get(): ?array {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function validate_profile(array $data): array {
    $errors = [];

    $full_name = trim($data['full_name'] ?? '');
    $email     = trim($data['email'] ?? '');
    $phone     = trim($data['phone'] ?? '');
    $bio       = trim($data['bio'] ?? '');

    if ($full_name === '') {
        $errors['full_name'] = 'Full name is required.';
    } elseif (mb_strlen($full_name) < 2) {
        $errors['full_name'] = 'Full name must be at least 2 characters.';
    }

    if ($email === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }

    if ($phone !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        $errors['phone'] = 'Enter a valid phone number.';
    }

    if (mb_strlen($bio) > 255) {
        $errors['bio'] = 'Bio must be 255 characters or fewer.';
    }

    return $errors;
}

function validate_password_change(array $data, string $current_hash): array {
    $errors = [];

    $current = $data['current_password'] ?? '';
    $new     = $data['new_password'] ?? '';
    $confirm = $data['confirm_password'] ?? '';

    if ($current === '') {
        $errors['current_password'] = 'Current password is required.';
    } elseif (!password_verify($current, $current_hash)) {
        $errors['current_password'] = 'Current password is incorrect.';
    }

    if ($new === '') {
        $errors['new_password'] = 'New password is required.';
    } elseif (mb_strlen($new) < 8) {
        $errors['new_password'] = 'New password must be at least 8 characters.';
    }

    if ($confirm === '') {
        $errors['confirm_password'] = 'Please confirm your new password.';
    } elseif ($new !== '' && $confirm !== $new) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    if ($new !== '' && $current !== '' && $new === $current) {
        $errors['new_password'] = 'New password must be different from the current password.';
    }

    return $errors;
}

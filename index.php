<?php
session_start();
header('Location: ' . (!empty($_SESSION['user_id']) ? 'profile.php' : 'login.php'));
exit;

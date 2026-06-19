<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user'] = $user;
        $_SESSION['last_activity'] = time();

        if ($user['role'] == 'agent') {
            header("Location: dashboard.php");
        } else {
            header("Location: profile.php");
        }
        exit;

    } else {
        header("Location: index.php?error=1");
        exit;
    }
}


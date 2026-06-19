<?php

session_start();

$sessionTimeout = 1800;

if (isset($_SESSION['user'], $_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > $sessionTimeout) {
    session_unset();
    session_destroy();
    session_start();
}

if (isset($_SESSION['user'])) {
    $_SESSION['last_activity'] = time();
}

$pdo = new PDO(
    "mysql:host=localhost;dbname=gestion_bibliotheque;charset=utf8mb4",
    "root",
    "",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);


<?php

function isLoggedIn() {
    return isset($_SESSION['user']);
}

function currentUser() {
    return $_SESSION['user'] ?? null;
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function borrowingStatus($borrowing) {
    if (!empty($borrowing['returned_at'])) {
        return 'Retourne';
    }

    if (!empty($borrowing['due_date']) && $borrowing['due_date'] < date('Y-m-d')) {
        return 'En retard';
    }

    return 'En cours';
}

function borrowingStatusClass($borrowing) {
    $status = borrowingStatus($borrowing);

    if ($status === 'Retourne') {
        return 'status-returned';
    }

    if ($status === 'En retard') {
        return 'status-late';
    }

    return 'status-current';
}

function isAgent() {
    return isLoggedIn() && currentUser()['role'] === 'agent';
}

function isLecteur() {
    return isLoggedIn() && currentUser()['role'] === 'lecteur';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: /mini_projet_gestion_biblioo/index.php");
        exit;
    }
}

function requireAgent() {
    if (!isAgent()) {
        header("Location: /mini_projet_gestion_biblioo/access_denied.php");
        exit;
    }
}

function requireLecteur() {
    if (!isLecteur()) {
        header("Location: /mini_projet_gestion_biblioo/access_denied.php");
        exit;
    }
}




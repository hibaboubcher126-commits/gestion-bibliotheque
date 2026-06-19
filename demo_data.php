<?php
require_once 'config.php';

$password = password_hash('123456', PASSWORD_DEFAULT);

function findOrCreateUser($pdo, $username, $email, $password, $role) {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        return $user['id'];
    }

    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $email, $password, $role]);

    return $pdo->lastInsertId();
}

function findOrCreateBook($pdo, $title, $author, $isbn, $category, $publishedYear, $quantity) {
    $stmt = $pdo->prepare("SELECT id FROM books WHERE isbn = ?");
    $stmt->execute([$isbn]);
    $book = $stmt->fetch();

    if ($book) {
        return $book['id'];
    }

    $stmt = $pdo->prepare("
        INSERT INTO books (title, author, isbn, category, published_year, quantity)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$title, $author, $isbn, $category, $publishedYear, $quantity]);

    return $pdo->lastInsertId();
}

$agent_id = findOrCreateUser($pdo, 'admin', 'admin@gmail.com', $password, 'agent');
$reader1_id = findOrCreateUser($pdo, 'hiba', 'hiba@gmail.com', $password, 'lecteur');
$reader2_id = findOrCreateUser($pdo, 'imane', 'imane@gmail.com', $password, 'lecteur');

$book1_id = findOrCreateBook($pdo, 'Le Petit Prince', 'Antoine de Saint-Exupery', 'ISBN001', 'Roman', 1943, 4);
$book2_id = findOrCreateBook($pdo, 'Algorithmique', 'Thomas Cormen', 'ISBN002', 'Informatique', 2009, 2);

$stmt = $pdo->prepare("SELECT COUNT(*) FROM borrowings WHERE book_id = ? AND reader_id = ?");
$stmt->execute([$book1_id, $reader1_id]);

if ($stmt->fetchColumn() == 0) {
    $stmt2 = $pdo->prepare("INSERT INTO borrowings (book_id, reader_id, agent_id, due_date, returned_at) VALUES (?, ?, ?, ?, ?)");
    $stmt2->execute([$book1_id, $reader1_id, $agent_id, date('Y-m-d', strtotime('+14 days')), date('Y-m-d H:i:s')]);
}

$stmt->execute([$book2_id, $reader2_id]);

if ($stmt->fetchColumn() == 0) {
    $stmt2 = $pdo->prepare("INSERT INTO borrowings (book_id, reader_id, agent_id, due_date, returned_at) VALUES (?, ?, ?, ?, ?)");
    $stmt2->execute([$book2_id, $reader2_id, $agent_id, date('Y-m-d', strtotime('+14 days')), null]);
}

echo "Demo data inserted successfully!";


<?php
require_once 'config.php';
require_once 'helpers.php';

requireLogin();
requireAgent();

$user = currentUser();

$stmtUsers = $pdo->prepare("SELECT COUNT(*) FROM users");
$stmtUsers->execute();
$usersCount = $stmtUsers->fetchColumn();

$stmtBooks = $pdo->prepare("SELECT COUNT(*) FROM books");
$stmtBooks->execute();
$booksCount = $stmtBooks->fetchColumn();

$stmtBorrowingsCount = $pdo->prepare("SELECT COUNT(*) FROM borrowings");
$stmtBorrowingsCount->execute();
$borrowingsCount = $stmtBorrowingsCount->fetchColumn();

$stmtAvailableBooks = $pdo->prepare("SELECT COALESCE(SUM(quantity), 0) FROM books");
$stmtAvailableBooks->execute();
$availableBooksCount = $stmtAvailableBooks->fetchColumn();

$stmtCurrentBorrowings = $pdo->prepare("SELECT COUNT(*) FROM borrowings WHERE returned_at IS NULL");
$stmtCurrentBorrowings->execute();
$currentBorrowingsCount = $stmtCurrentBorrowings->fetchColumn();

$stmtLateBorrowings = $pdo->prepare("SELECT COUNT(*) FROM borrowings WHERE returned_at IS NULL AND due_date < CURDATE()");
$stmtLateBorrowings->execute();
$lateBorrowingsCount = $stmtLateBorrowings->fetchColumn();

$stmt = $pdo->prepare("
    SELECT borrowings.*, books.title, users.username AS reader_name
    FROM borrowings
    JOIN books ON borrowings.book_id = books.id
    JOIN users ON borrowings.reader_id = users.id
    ORDER BY borrowings.borrowed_at DESC
    LIMIT 5
");
$stmt->execute();
$borrowings = $stmt->fetchAll();

include 'partials/header.php';
include 'partials/sidebar.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><i class="fas fa-chart-line"></i> Dashboard Bibliotheque</h1>
        <p class="page-subtitle">Vue generale de la gestion des livres, lecteurs et emprunts.</p>
    </div>
    <div class="page-actions">
        <a href="books/create.php" class="btn-custom btn-primary"><i class="fas fa-plus"></i> Ajouter Livre</a>
        <a href="borrowings/create.php" class="btn-custom btn-secondary"><i class="fas fa-book"></i> Nouvel Emprunt</a>
    </div>
</div>

<div class="card">
    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-icon"><i class="fas fa-users"></i></span>
            <div class="stat-content">
                <p class="stat-label">Utilisateurs</p>
                <p class="stat-number"><?php echo $usersCount; ?></p>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon"><i class="fas fa-book"></i></span>
            <div class="stat-content">
                <p class="stat-label">Livres differents</p>
                <p class="stat-number"><?php echo $booksCount; ?></p>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon"><i class="fas fa-circle-check"></i></span>
            <div class="stat-content">
                <p class="stat-label">Livres disponibles</p>
                <p class="stat-number"><?php echo $availableBooksCount; ?></p>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon"><i class="fas fa-book-open-reader"></i></span>
            <div class="stat-content">
                <p class="stat-label">Emprunts en cours</p>
                <p class="stat-number"><?php echo $currentBorrowingsCount; ?></p>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon"><i class="fas fa-clock-rotate-left"></i></span>
            <div class="stat-content">
                <p class="stat-label">Total emprunts</p>
                <p class="stat-number"><?php echo $borrowingsCount; ?></p>
            </div>
        </div>

        <div class="stat-card">
            <span class="stat-icon"><i class="fas fa-triangle-exclamation"></i></span>
            <div class="stat-content">
                <p class="stat-label">En retard</p>
                <p class="stat-number"><?php echo $lateBorrowingsCount; ?></p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="h5 mb-1">Liste des emprunts recents</h3>
            <p class="text-muted mb-0">Suivi des emprunts en cours et retournes.</p>
        </div>
    </div>

    <table class="table-custom">
        <thead>
            <tr>
                <th>ID</th>
                <th>Livre</th>
                <th>Lecteur</th>
                <th>Date limite</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($borrowings as $b): ?>
            <tr>
                <td><?php echo e($b['id']); ?></td>
                <td><?php echo e($b['title']); ?></td>
                <td><?php echo e($b['reader_name']); ?></td>
                <td><?php echo e($b['due_date'] ?? '-'); ?></td>
                <td>
                    <span class="status-badge <?php echo borrowingStatusClass($b); ?>"><?php echo e(borrowingStatus($b)); ?></span>
                </td>
            </tr>
            <?php endforeach; ?>

            <?php if (count($borrowings) == 0): ?>
            <tr>
                <td colspan="5">Aucun emprunt pour le moment.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</div>
<?php include 'partials/footer.php'; ?>




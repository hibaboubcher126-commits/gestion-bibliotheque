<?php
require_once 'config.php';
require_once 'helpers.php';

requireLogin();
requireLecteur();

$user = currentUser();

$stmt = $pdo->prepare("
    SELECT borrowings.*, books.title, books.author, books.isbn
    FROM borrowings
    JOIN books ON borrowings.book_id = books.id
    WHERE borrowings.reader_id = ?
");
$stmt->execute([$user['id']]);
$borrowings = $stmt->fetchAll();

include 'partials/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><i class="fas fa-user-circle"></i> Profile Lecteur</h1>
        <p class="page-subtitle">Vos informations personnelles et l'historique des emprunts.</p>
    </div>
    <div class="page-actions">
        <a href="logout.php" class="btn-custom btn-danger"><i class="fas fa-sign-out-alt"></i> Deconnexion</a>
    </div>
</div>

<div class="card">
    <div class="detail-list">
        <div class="detail-item">
            <strong>Nom utilisateur</strong>
            <span><?php echo $user['username']; ?></span>
        </div>
        <div class="detail-item">
            <strong>Email</strong>
            <span><?php echo $user['email']; ?></span>
        </div>
        <div class="detail-item">
            <strong>Role</strong>
            <span><?php echo ucfirst($user['role']); ?></span>
        </div>
    </div>
</div>

<div class="card">
    <h3 class="mb-3">Mes emprunts</h3>
    <table class="table-custom">
        <thead>
            <tr>
                <th>ID</th>
                <th>Livre</th>
                <th>Auteur</th>
                <th>Date emprunt</th>
                <th>Date retour</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($borrowings as $b): ?>
            <tr>
                <td><?php echo $b['id']; ?></td>
                <td><?php echo $b['title']; ?></td>
                <td><?php echo $b['author']; ?></td>
                <td><?php echo $b['borrowed_at']; ?></td>
                <td><?php echo $b['returned_at'] ?? '-'; ?></td>
                <td><span class="status-badge"><?php echo $b['returned_at'] == null ? 'En cours' : 'Retourne'; ?></span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'partials/footer.php'; ?>



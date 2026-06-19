<?php
require_once 'config.php';

include 'partials/header.php';
?>

<div class="content">
    <div class="card" style="max-width: 720px; margin: 0 auto; text-align: center;">
        <span class="stat-icon" style="margin: 0 auto; display: inline-flex;"><i class="fas fa-lock"></i></span>
        <h1 style="margin-top: 1rem;">Acces refuse</h1>
        <p style="color: var(--muted);">Vous n'avez pas le droit d'acceder a cette page.</p>
        <a href="index.php" class="btn-custom btn-outline"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
</div>

<?php include 'partials/footer.php'; ?>


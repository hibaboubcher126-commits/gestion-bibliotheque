<?php include 'partials/header.php'; ?>

<div class="login-page">
    <div class="login-card">
        <h2>Connectez-vous</h2>
        <p class="login-subtitle">Bienvenue dans votre espace bibliotheque.</p>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">Email ou mot de passe incorrect.</div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" placeholder="" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input id="password" type="password" name="password" placeholder="" required>
            </div>

            <button type="submit" class="btn-custom btn-primary">
                SE CONNECTER
            </button>
        </form>
    </div>
</div>

<?php include 'partials/footer.php'; ?>






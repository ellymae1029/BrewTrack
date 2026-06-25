<?php
$pageTitle = 'Login';
use App\Helpers\Url;
?>
<div class="auth-page">
    <div class="form-card auth-card reveal">
        <div class="auth-header">
            <h1>☕ BrewTrack</h1>
            <p class="page-subtitle">Sign in to manage inventory &amp; waste</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= Url::to('login') ?>" class="post-form">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control"
                       value="<?= htmlspecialchars($old['email'] ?? '') ?>" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">Sign In</button>
            </div>
        </form>

        <p class="auth-hint">Demo accounts: admin@brewtrack.local / password</p>
    </div>
</div>

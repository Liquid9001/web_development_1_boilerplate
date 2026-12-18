<?php
$pageTitle = 'Log in — Game Collection Manager';
$navMode = 'public';
require __DIR__ . '/partials/start.php';
?>

<main class="auth-layout">
    <section class="auth-card" aria-labelledby="login-title">
        <p class="eyebrow">WELCOME BACK</p>
        <h1 id="login-title">Log in</h1>
        <p>Pick up where you left off in your game library.</p>

        <button class="btn action-button action-secondary steam-button" type="button">Continue with Steam</button>
        <div class="auth-divider">or log in with email</div>

        <form class="auth-form demo-form">
            <div class="form-field">
                <label for="login-email">Email</label>
                <input class="form-control" id="login-email" name="email" type="email" autocomplete="email" placeholder="you@example.com">
            </div>
            <div class="form-field">
                <label for="login-password">Password</label>
                <input class="form-control" id="login-password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password">
            </div>
            <button class="btn action-button action-primary auth-submit" type="button">Log in</button>
        </form>
        <p class="auth-switch">New here? <a href="/register">Create an account</a></p>
        <p class="section-note text-center">Frontend preview only. Login is not connected yet.</p>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
<?php require __DIR__ . '/partials/end.php'; ?>

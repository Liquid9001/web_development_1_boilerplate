<?php
$pageTitle = 'Create an account — Game Collection Manager';
$navMode = 'public';
require __DIR__ . '/partials/start.php';
?>

<main class="auth-layout">
    <section class="auth-card" aria-labelledby="register-title">
        <p class="eyebrow">START YOUR COLLECTION</p>
        <h1 id="register-title">Create an account</h1>
        <p>Set up your space for every game you play.</p>

        <form class="auth-form demo-form">
            <div class="form-field">
                <label for="register-email">Email</label>
                <input class="form-control" id="register-email" name="email" type="email" autocomplete="email" placeholder="you@example.com">
            </div>
            <div class="form-field">
                <label for="register-password">Password</label>
                <input class="form-control" id="register-password" name="password" type="password" autocomplete="new-password" placeholder="Create a password">
            </div>
            <button class="btn action-button action-primary auth-submit" type="button">Create account</button>
        </form>
        <p class="auth-switch">Already have an account? <a href="/login">Log in</a></p>
        <p class="section-note text-center">Frontend preview only. Account creation is not connected yet.</p>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
<?php require __DIR__ . '/partials/end.php'; ?>

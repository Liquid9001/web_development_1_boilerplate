<?php
$pageTitle = 'Player Profile — Game Collection Manager';
$navMode = 'public';
$safeUsername = htmlspecialchars($profileUsername, ENT_QUOTES, 'UTF-8');
require __DIR__ . '/partials/start.php';
?>

<main class="page-shell">
    <div class="page-heading"><div><p class="eyebrow">PUBLIC PLAYER PROFILE · EXAMPLE</p><h1 class="page-title">Player collection</h1></div><span class="preview-label">Demo profile</span></div>
    <section class="profile-overview">
        <div class="profile-avatar" aria-hidden="true">P</div>
        <div><h1><?= $safeUsername ?></h1><p>Public collection · 128 games</p></div>
    </section>

    <section class="dashboard-section" aria-labelledby="profile-library-title">
        <div class="dashboard-section-title"><h2 id="profile-library-title">Public collection</h2><span class="muted-copy">3 sample games shown</span></div>
        <div class="game-grid">
            <article class="game-card"><img src="/assets/img/baldurs_gate.jfif" alt="Baldur's Gate 3 cover art" loading="lazy"><div class="game-card-info"><div><strong>Baldur's Gate 3</strong><span>Adventure · RPG</span></div><span class="game-rating">★★★★★</span></div></article>
            <article class="game-card"><img src="/assets/img/cyberpunk.jfif" alt="Cyberpunk 2077 cover art" loading="lazy"><div class="game-card-info"><div><strong>Cyberpunk 2077</strong><span>Action · RPG</span></div><span class="game-rating">★★★★☆</span></div></article>
            <article class="game-card"><img src="/assets/img/the_witcher.jfif" alt="The Witcher 3: Wild Hunt cover art" loading="lazy"><div class="game-card-info"><div><strong>The Witcher 3: Wild Hunt</strong><span>Adventure · RPG</span></div><span class="game-rating">★★★★★</span></div></article>
        </div>
    </section>

    <section class="dashboard-section friend-details" aria-labelledby="friend-details-title">
        <div class="section-heading"><h2 id="friend-details-title">Friend view example</h2><span class="preview-label">Friends only</span></div>
        <div class="friend-summary"><span>Favorite games: <strong>Baldur's Gate 3, Hades II</strong></span><span>Games you both like: <strong>12</strong></span><span>Shared ratings: <strong>4.8 / 5 average</strong></span></div>
    </section>
    <p class="section-note">This is a fictional example profile. It does not show real player data.</p>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
<?php require __DIR__ . '/partials/end.php'; ?>

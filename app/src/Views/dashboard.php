<?php
$pageTitle = 'My Game Library — Game Collection Manager';
$navMode = 'account';
require __DIR__ . '/partials/start.php';
?>

<main class="page-shell">
    <div class="page-heading">
        <div><p class="eyebrow">PERSONAL DEMO DASHBOARD</p><h1 class="page-title">My Game Library</h1></div>
        <button class="btn btn-sm small-button green-button" type="button">＋ Add a game</button>
    </div>

    <section class="stats-grid" id="stats" aria-label="Collection statistics">
        <article class="stat-card stat-green"><strong>305</strong><span>Games</span></article>
        <article class="stat-card stat-blue"><strong>42</strong><span>Completed</span></article>
        <article class="stat-card"><strong>18</strong><span>Backlog</span></article>
    </section>

    <section class="progress-panel" aria-label="Completion progress">
        <div class="progress-label"><span>Completion progress</span><strong>13.8%</strong></div>
        <div class="progress-track"><div class="progress-value"></div></div>
    </section>

    <div class="badge-row" aria-label="Example achievements">
        <span class="achievement-badge">✦ No Life</span>
        <span class="achievement-badge">◉ Century Club</span>
        <span class="achievement-badge">♜ All-Rounder</span>
        <span class="achievement-badge">🏅 Dedicated Player</span>
        <span class="achievement-badge">✧ High Standards</span>
        <span class="achievement-badge">▣ Picky Eater</span>
        <span class="section-note">6 of 20 example badges</span>
    </div>

    <section class="dashboard-section" id="library">
        <div class="dashboard-section-title"><h2>Your Library</h2><span class="preview-label">Spotlight · Sample data</span></div>
        <div class="dashboard-tools" aria-label="Library filters and search">
            <button class="btn btn-sm filter-pill is-active" type="button">All Games <span>305</span></button>
            <button class="btn btn-sm filter-pill" type="button">Playing <span>3</span></button>
            <button class="btn btn-sm filter-pill" type="button">Completed <span>42</span></button>
            <button class="btn btn-sm filter-pill" type="button">Backlog <span>18</span></button>
            <input class="form-control dashboard-search" type="search" placeholder="Search games..." aria-label="Search games">
        </div>
        <div class="game-grid">
            <article class="game-card"><img src="/assets/img/baldurs_gate.jfif" alt="Baldur's Gate 3 cover art" loading="lazy"><div class="game-card-info"><div><strong>Baldur's Gate 3</strong><span>Playing · Steam</span></div><span class="game-rating">★★★★★</span></div></article>
            <article class="game-card"><img src="/assets/img/cyberpunk.jfif" alt="Cyberpunk 2077 cover art" loading="lazy"><div class="game-card-info"><div><strong>Cyberpunk 2077</strong><span>Backlog · GOG</span></div><span class="game-rating">★★★★☆</span></div></article>
            <article class="game-card"><img src="/assets/img/the_witcher.jfif" alt="The Witcher 3: Wild Hunt cover art" loading="lazy"><div class="game-card-info"><div><strong>The Witcher 3: Wild Hunt</strong><span>Completed · Steam</span></div><span class="game-rating">★★★★★</span></div></article>
        </div>
    </section>

    <section class="dashboard-section" id="backlog">
        <div class="dashboard-section-title"><h2>Your Backlog</h2><span class="muted-copy">18 games waiting</span></div>
        <div class="dashboard-callout">
            <div><strong>Not sure what to play next?</strong><span>Pick a random game from your backlog.</span></div>
            <div class="callout-actions"><button class="btn btn-sm small-button" type="button">🎲 Surprise Me</button><button class="btn btn-sm small-button green-button" type="button">Connect Steam</button></div>
        </div>
    </section>

    <section class="dashboard-section" id="friends">
        <div class="dashboard-callout">
            <div><strong>Compare games with friends</strong><span>Find games you both own and enjoy.</span></div>
            <a class="btn btn-sm small-button" href="/profile/sample-player">View example profile →</a>
        </div>
    </section>
    <p class="section-note">All names and numbers on this page are example data.</p>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
<?php require __DIR__ . '/partials/end.php'; ?>

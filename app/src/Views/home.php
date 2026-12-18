<?php
$pageTitle = 'Game Collection Manager — All your games. One place.';
$navMode = 'public';
require __DIR__ . '/partials/start.php';
?>

<main>
    <section class="landing-hero container-fluid">
        <p class="eyebrow">YOUR GAMES, ALL IN ONE PLACE</p>
        <h1>All your games. <span>One place.</span></h1>
        <p>Track your library, manage your backlog, and discover games you share with friends.</p>
        <div class="button-row">
            <a class="btn action-button action-primary" href="/login">Log in <span aria-hidden="true">↗</span></a>
            <a class="btn action-button action-secondary" href="/games">Explore games</a>
        </div>
    </section>

    <section class="section-wrap section-panel collection-preview" aria-labelledby="preview-title">
        <div class="section-heading">
            <h2 id="preview-title">Your personal library</h2>
            <span class="preview-label">Preview</span>
        </div>
        <div class="cover-grid">
            <article class="cover-card">
                <img src="/assets/img/baldurs_gate.jfif" alt="Baldur's Gate 3 cover art" loading="lazy">
                <div class="cover-caption"><strong>Baldur's Gate 3</strong><span>Adventure · RPG</span></div>
            </article>
            <article class="cover-card">
                <img src="/assets/img/cyberpunk.jfif" alt="Cyberpunk 2077 cover art" loading="lazy">
                <div class="cover-caption"><strong>Cyberpunk 2077</strong><span>Action · RPG</span></div>
            </article>
            <article class="cover-card">
                <img src="/assets/img/the_witcher.jfif" alt="The Witcher 3: Wild Hunt cover art" loading="lazy">
                <div class="cover-caption"><strong>The Witcher 3: Wild Hunt</strong><span>Adventure · RPG</span></div>
            </article>
        </div>
        <p class="section-note">Example collection preview. Your library is private unless you choose to share it.</p>
    </section>

    <section class="section-wrap content-section" id="features">
        <p class="eyebrow">BUILT FOR YOUR COLLECTION</p>
        <h2>Everything you play, in one place.</h2>
        <div class="feature-grid">
            <article class="feature-card"><span class="feature-symbol" aria-hidden="true">▦</span><h3>Manage your library</h3><p>Bring games from different stores into one personal collection.</p></article>
            <article class="feature-card"><span class="feature-symbol" aria-hidden="true">↗</span><h3>Connect Steam</h3><p>Import your Steam games and keep your library together.</p></article>
            <article class="feature-card"><span class="feature-symbol" aria-hidden="true">◷</span><h3>Keep a useful backlog</h3><p>Track what you want to play, what you are playing, and what you have finished.</p></article>
            <article class="feature-card"><span class="feature-symbol" aria-hidden="true">♡</span><h3>Compare with friends</h3><p>Find games you both own and see what your friends enjoy.</p></article>
        </div>
    </section>

    <section class="section-wrap content-section" id="how-it-works">
        <p class="eyebrow">HOW IT WORKS</p>
        <h2>Start with the games you already love.</h2>
        <div class="steps-grid">
            <article class="step-card"><span class="step-number">01</span><h3>Create your account</h3><p>Sign in with Steam or create an account with your email.</p></article>
            <article class="step-card"><span class="step-number">02</span><h3>Add your games</h3><p>Connect Steam or add games to your collection when you are ready.</p></article>
            <article class="step-card"><span class="step-number">03</span><h3>Make it yours</h3><p>Organize your backlog, rate games, and compare collections with friends.</p></article>
        </div>
    </section>

    <section class="section-wrap content-section" id="news">
        <p class="eyebrow">THE LATEST</p>
        <h2>News and updates</h2>
        <div class="news-grid">
            <article class="news-card"><time>Update · Coming soon</time><h3>A home for your game library</h3><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc vitae justo sed arcu.</p></article>
            <article class="news-card"><time>Community · Coming soon</time><h3>Find more games in common</h3><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer at orci non.</p></article>
            <article class="news-card"><time>What's next · Coming soon</time><h3>Your next adventure awaits</h3><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec consequat, erat at.</p></article>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
<?php require __DIR__ . '/partials/end.php'; ?>

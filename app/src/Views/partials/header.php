<header class="site-header">
    <nav class="site-nav container-fluid" aria-label="Main navigation">
        <a class="brand" href="/" aria-label="Game Collection Manager home">
            <span class="brand-mark" aria-hidden="true">G</span>
            <span>Game Collection Manager</span>
        </a>

        <?php if (($navMode ?? 'public') === 'account'): ?>
            <div class="account-nav-links">
                <a href="/dashboard#library">Library</a>
                <a href="/dashboard#backlog">Backlog</a>
                <a href="/profile/sample-player">Friends</a>
                <a href="/dashboard#stats">Stats</a>
                <a href="/profile/sample-player">Profile</a>
            </div>
            <div class="site-nav-actions">
                <button class="theme-toggle" type="button" aria-label="Switch to light mode" title="Switch theme">◐</button>
                <a class="nav-login" href="/">Log out</a>
            </div>
        <?php else: ?>
            <form class="player-search" role="search">
                <span aria-hidden="true">⌕</span>
                <input type="search" name="player" placeholder="Find a player" aria-label="Find a player by username">
            </form>
            <div class="site-nav-actions">
                <a class="nav-feature-link" href="/#features">Features</a>
                <button class="theme-toggle" type="button" aria-label="Switch to light mode" title="Switch theme">◐</button>
                <a class="nav-login" href="/login">Log in</a>
            </div>
        <?php endif; ?>
    </nav>
</header>

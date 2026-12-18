# Plan: Game Collection Pages

Spec: [./spec.md](./spec.md)

Build the public landing page and static example pages for login, registration, dashboard, public profile, and the future games catalog placeholder.

## Technical context

- PHP 8.5 with FastRoute; `app/public/index.php` maps routes to controller methods, and `nginx.conf` sends unknown paths to the front controller while serving files under `app/public/` directly.
- `HomeController::home()` currently loads `app/src/Views/home.php`.
- Existing game art is in `app/public/assets/img/`: `baldurs_gate.jfif`, `cyberpunk.jfif`, and `the_witcher.jfif`.
- Bootstrap `6.0.0-alpha.2` is required. Add it as an exact dependency in `app/package.json`; a Node script copies its CSS into the public asset tree. No Node or npm executable is available in the current environment, so installation and asset generation require a Node/npm environment.
- Pages are static examples. No authentication, account data, Steam integration, live search, or game catalog data is added.

## Target structure

- Change `app/public/index.php` with FastRoute entries for `/`, `/login`, `/register`, `/dashboard`, `/profile/{username}`, and `/games`.
- Add `app/src/Controllers/PageController.php` for the static pages other than `/`.
- Change `app/src/Controllers/HomeController.php` only if needed to share page rendering behavior.
- Change `app/src/Views/home.php`; add `login.php`, `register.php`, `dashboard.php`, `profile.php`, and `games.php` under `app/src/Views/`.
- Add shared view partials under `app/src/Views/partials/` for the document head, navigation, and footer.
- Replace `app/public/assets/home.css` and `home.js` with shared `site.css` and `site.js`; retain the existing images under `app/public/assets/img/`.
- Add `app/package.json`, generated `app/package-lock.json`, and `app/scripts/copy-bootstrap.mjs`.
- Generate and track `app/public/assets/vendor/bootstrap.min.css` from the exact npm dependency. `app/node_modules/` remains generated and ignored.

## Implementation details

- Route map:
  - `GET /` → `HomeController::home`
  - `GET /login` → `PageController::login`
  - `GET /register` → `PageController::register`
  - `GET /dashboard` → `PageController::dashboard` (public demo route; no authentication)
  - `GET /profile/{username}` → `PageController::profile`, with the route username escaped before rendering
  - `GET /games` → `PageController::games` (Coming soon)
- Keep page templates in `app/src/Views/`; use shared partials for common HTML metadata, assets, and navigation/footer markup. Use a distinct navigation state for public and account pages.
- Landing page: dark-first styling with the existing light/dark switch; top navigation with player-search field, Features, and Log in; hero with **Log in** and **Explore games**; a short-scroll collection preview using the three existing images; feature and How it works sections; and a News and Updates placeholder section.
- Login page: visual-only **Continue with Steam** control, email and password fields, and a link to `/register`.
- Registration page: visual-only email and password fields. Do not invent a username/display-name field or uniqueness rule.
- Dashboard: demo stats (305 games, 42 completed, 18 backlog), completion progress, badges, featured games, filters, backlog, **Surprise Me**, and **Connect Steam**. Use **Library**, **Backlog**, **Friends**, **Stats**, and **Profile** as navigation labels. Controls are visual-only.
- Public profile: show a sample public collection; show favorite/shared-like/rating details as friend-only example content. Do not use real account data.
- Games page: concise **Coming soon** placeholder; do not build game browsing or add-to-library behavior.
- Theme control in `site.js` toggles `data-theme` on the root element and persists the selection in `localStorage`, using dark as the initial theme.
- `app/package.json` pins `bootstrap` to `6.0.0-alpha.2` and defines `build:assets` to run the copy script. The script copies `node_modules/bootstrap/dist/css/bootstrap.min.css` to `public/assets/vendor/bootstrap.min.css`. Load the generated local CSS before `site.css` on every page; do not use a CDN.

## Implementation order

1. Add the npm manifest and CSS copy script; install the exact Bootstrap version and generate the public CSS asset when Node/npm is available.
2. Add the shared page partials, shared CSS, and theme script; migrate the landing page to the shared assets and use the provided game images.
3. Add `PageController` and the FastRoute entries for login, registration, dashboard, profile, and Coming soon pages.
4. Build the static account, profile, and Coming soon views with the shared visual style and the specified demo content.
5. Verify the routes, links, local Bootstrap asset, responsive layouts, and dark/light theme against `spec.md`.

## Out of scope

- Backend, persistence, real authentication, Steam OAuth/import, or user-specific data.
- Functional search, dashboard filters, **Surprise Me**, **Connect Steam**, or form submissions.
- Live game browsing or adding games to a collection.
- Contentful integration; the News and Updates content remains placeholder text.
- Username/display-name policy or username collision handling.

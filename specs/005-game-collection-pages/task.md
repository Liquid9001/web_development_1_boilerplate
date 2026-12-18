# Tasks: Game Collection Pages

Plan: [./plan.md](./plan.md) · Spec: [./spec.md](./spec.md)

## Bootstrap assets and shared theme

- [x] Add `app/package.json` with an exact `bootstrap` dependency at `6.0.0-alpha.2` and a `build:assets` script.
- [x] Add `app/scripts/copy-bootstrap.mjs` to copy Bootstrap's minified CSS to `app/public/assets/vendor/bootstrap.min.css`.
- [x] Run `npm install bootstrap@6.0.0-alpha.2` in `app/` and generate the tracked `app/package-lock.json` and public Bootstrap CSS asset.
- [x] Add shared `site.css` and `site.js`; default to dark mode and persist the light/dark switch selection.
- [x] Migrate the landing page from `home.css` and `home.js` to the shared assets, then remove the old files.
- [x] Use the provided images `baldurs_gate.jfif`, `cyberpunk.jfif`, and `the_witcher.jfif` in sample game cards.

## Public landing and placeholder catalog

- [x] Keep `/` as the public landing page with English copy, player search, Features and Log in navigation, and **Log in** / **Explore games** actions.
- [x] Add the hero, sample library preview, feature highlights, How it works, and News and Updates placeholder sections.
- [x] Make **Explore games** link to `/games` and show a Coming soon page there.
- [x] Keep all preview content clearly identified as sample content.

## Account and profile pages

- [x] Add `PageController` and FastRoute routes for `/login`, `/register`, `/dashboard`, `/profile/{username}`, and `/games`.
- [x] Add shared PHP view partials for common document metadata, navigation, and footer.
- [x] Add a visual-only `/login` page with Steam and email/password options plus a link to `/register`.
- [x] Add a visual-only `/register` page with email and password fields; do not add a username/display-name field.
- [x] Add a directly accessible `/dashboard` demo page with the specified stats, progress, badges, game sections, filters, backlog, **Surprise Me**, **Connect Steam**, and dashboard navigation labels.
- [x] Add a sample `/profile/{username}` view with a public collection and friend-only example details; escape the route username before output.
- [x] Keep authentication, forms, search, Steam actions, filters, and **Surprise Me** non-functional.

## Verify

- [x] Confirm `app/package.json` and `app/package-lock.json` pin Bootstrap to `6.0.0-alpha.2`, and all pages load the local generated CSS rather than a CDN.
- [x] Confirm `/`, `/login`, `/register`, `/dashboard`, `/profile/sample-player`, and `/games` render their intended views.
- [x] Confirm game image paths resolve and no private or live user data appears in demo views.
- [x] Confirm the dark theme is the initial theme and the switch changes to light and persists the selection.
- [ ] Review the pages at desktop and mobile widths against the acceptance criteria in `spec.md`.

## Goal

Create an English public landing page and a set of account pages for Game Collection Manager, using a shared dark gaming visual style and making the product clear to visitors.

## Requirements

- Keep **Game Collection Manager** as the working name. Use English for the interface and code.
- Use a shared dark visual style with blue and green accents. Dark mode is the default, and visitors can switch to light mode.
- The public landing page explains the product, shows a small sample library preview, and presents the main features and how the product works. Feature highlights include managing a game library, connecting Steam, maintaining a backlog, and comparing games with friends. A short scroll reveals the preview.
- Keep **Log in** and **Explore games** on the landing page. Do not put a **Create account** button beside them; account creation belongs on a separate page linked from the login page.
- Create separate login, account creation, and personal dashboard views. Login and account creation are frontend-only and do not authenticate users.
- The login page offers Steam login or login with email and password.
- The account creation page is available at `/register` and asks for email and password. The username/display-name field and username collision policy are deferred for later research.
- Add a News and Updates section to the landing page with placeholder text. Contentful integration is not included in this frontend work.
- The landing page preview uses demo content only and does not show a real user's private collection or statistics.
- Use the example game images in `app/public/assets/img/` for the landing-page collection preview and other relevant sample game cards.
- Provide a player search in the top navigation. Include an example public player profile view that can be reached by a known username or direct link. It shows the player's public collection; friends can also see favorites, games they both like, and ratings.
- **Explore games** leads to a simple **Coming soon** page. The future game-browsing and add-to-library experience, including adding games not imported through Steam, is not part of this work.
- The signed-in dashboard uses the navigation labels **Library**, **Backlog**, **Friends**, **Stats**, and **Profile**. It includes collection statistics, completion progress, badges, featured or favorite games, library search and filters, a backlog, **Surprise Me**, and a **Connect Steam** control.
- Dashboard library filters include **All Games**, **Playing**, **Completed**, and **Backlog**. The dashboard includes **Compare Games with Friends**.
- Dashboard example counts such as 305 games, 42 completed, and 18 in backlog are placeholders; a signed-in user's dashboard will show that user's data.
- Search, dashboard filters, **Surprise Me**, Steam login/connection, and account forms are visual controls only; their behavior will be added later.
- Use Bootstrap `6.0.0-alpha.2` for the frontend.
- Backend implementation is planned for later.

## Acceptance Criteria

- Visitors can understand the product from the landing page, and a short scroll reveals a small preview of the signed-in library.
- The public landing page, login page, account creation page, and personal dashboard are separate views with a consistent dark visual style and blue and green accents.
- Dark mode is initially active, and the theme control switches to light mode.
- The landing-page preview contains only clearly presented sample content.
- The dashboard presents the requested collection, progress, badge, backlog, and friend-comparison features with placeholder data until backend integration exists.
- The landing page includes a News and Updates section with placeholder text.
- Sample game cards use the images available in `app/public/assets/img/`.
- Separate login and account creation pages are available as frontend examples. Login presents Steam and email/password options; `/register` asks for email and password.
- The account dashboard uses **Library**, **Backlog**, **Friends**, **Stats**, and **Profile** navigation and shows the **Connect Steam** control.
- A sample public profile view shows a public collection and additional friend-only comparison details.
- The player search is present in the top navigation; its search behavior is deferred.
- The **Explore games** button opens a **Coming soon** page rather than a game catalog.
- All visible interface copy is in English.

## Out of Scope

- Backend implementation and live account or game data.
- Live game browsing and adding games to a collection.
- Final decisions about usernames/display names, including uniqueness and collisions.

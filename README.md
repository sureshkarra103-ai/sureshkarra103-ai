# Local Waste Exchange Marketplace

Waste listing/discovery marketplace. **Authentication is the only PHP that
renders a page** (`login.php`, `register.php`, `logout.php`); every other
page is plain `.html`. The dynamic pages (dashboard, marketplace, listings,
requests, rewards) are static HTML that call a small JSON API under `/api/`
using `fetch()`, and that API checks the same PHP session set at login.

## How the pieces fit together

- `login.php` / `register.php` — real server-side auth: prepared
  statements, `password_hash`/`password_verify`, PHP session. On success
  they redirect to `dashboard.html`.
- `logout.php` — destroys the session, redirects to `login.php`.
- `config.php` — MySQL connection, shared by the auth pages and the API.
- `api/_guard.php` — starts the session and exposes `require_login()`,
  which any endpoint calls if it needs a logged-in user. Returns JSON
  (`401`) instead of an HTTP redirect, since it's called by `fetch()`.
- `api/*.php` — one JSON endpoint per feature (whoami, dashboard,
  marketplace, add-waste, my-listings, requests, rewards). Same queries
  and validation as before, just returning JSON instead of rendering HTML.
- `*.html` — static pages. Each includes `assets/app.js`, which:
  - fills the nav's login/logout state via `api/whoami.php`
  - on pages that require login (dashboard, add-waste, my-listings,
    requests, rewards), calls `requireAuth()` first and bounces guests to
    `login.php` if there's no active session — the client-side equivalent
    of the old `auth_check.php`.
  - talks to the JSON API with `apiGet()` / `apiPost()` and renders the
    result into the page.

Because the HTML pages and the PHP/API live on the same origin, the
browser sends the PHP session cookie automatically with every `fetch()` —
no tokens or extra setup needed.

## Run with XAMPP

1. Copy this folder to `C:/xampp/htdocs/wasteproj`.
2. Start Apache and MySQL.
3. In phpMyAdmin, import `database.sql`.
4. Visit `http://localhost/wasteproj/register.php`, create an account —
   you'll land on `dashboard.html`.
5. `index.html`, `marketplace.html`, etc. can also be opened directly, but
   they still need to be served by Apache (not opened as `file://`) so the
   `fetch()` calls to `api/*.php` work.

If your MySQL root user has a password, update `$pass` in `config.php`.

> GitHub Pages cannot run PHP. Use PHP hosting for the live full-stack
> version; GitHub can still host the source repository.

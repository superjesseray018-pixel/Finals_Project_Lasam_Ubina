Social Blogging Platform — Laravel Final Project

Overview
- Feature-rich blogging platform with social features: profiles, posts, follows, comments, likes, notifications, discovery, scheduling, versioning.

What's scaffolded here
- Model & migration templates for core entities: profiles, posts, tags, comments, follows, likes, notifications, post_versions, post_analytics.
- Basic route stubs in `routes/web.php` and `routes/api.php`.

Local setup (run where PHP + Composer are installed)

1) Create a new Laravel app (recommended) or install dependencies into this folder:

```bash
composer create-project --prefer-dist laravel/laravel .
cp .env.example .env
php artisan key:generate
composer install
npm install
npm run dev
php artisan migrate
```

2) Configure `.env` (DB connection, broadcast driver)
3) Run migrations: `php artisan migrate`
4) Seeders: later (we'll add factories and seeders for dev data)

Notes
- All code must be original or documented if third-party packages are used.
- Next steps I can do now: install Laravel skeleton, implement auth scaffolding, wire database, and build controllers + APIs.

Files added/created as templates (edit before running in a real Laravel install):
- `app/Models/*.php` model stubs
- `database/migrations/*` migration templates
- `routes/web.php`, `routes/api.php`
- `.env.example`, `.gitignore`, `composer.json` (minimal)

If you want, I can now either (A) run `composer create-project` here (requires composer on this machine), or (B) continue implementing controllers, policies, and frontend scaffolding. Which do you prefer?
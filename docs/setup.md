# Setup

## Prerequisites

- PHP 8.2+
- Composer
- SQLite (default) or PostgreSQL

## Quick Start

```bash
# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate

# Start the dev server
php artisan serve
```

Visit `http://localhost:8000` — you'll see the landing page with a "Login with GitHub" button.

## GitHub OAuth Setup

1. Go to https://github.com/settings/developers and create a **New OAuth App**
2. Fill in:
   - **Application name**: anything
   - **Homepage URL**: `http://localhost:8000`
   - **Authorization callback URL**: `http://localhost:8000/auth/github/callback`
3. Copy the **Client ID** and **Client Secret** into `.env`:

```env
GITHUB_CLIENT_ID=your_client_id
GITHUB_CLIENT_SECRET=your_client_secret
GITHUB_REDIRECT_URL=/auth/github/callback
```

No need to restart the server — Laravel reads `.env` on every request.

## Database

### SQLite (default)

Works out of the box — no additional setup needed. The database file lives at `database/database.sqlite`.

### PostgreSQL

To switch to PostgreSQL, update `.env`:

```env
DB_CONNECTION=pgsql
DB_URL="postgresql://user:password@host:5432/database"
```

Requires the `pdo_pgsql` PHP extension.

> `DB_URL` lets you configure the entire connection in a single string. When set, it overrides the individual `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` variables.

## Routes

| Method | Path | Auth | Description |
|--------|------|------|-------------|
| `GET` | `/` | No | Landing page (guest) or redirect to dashboard (auth) |
| `GET` | `/dashboard` | Yes | Dashboard with user metrics |
| `GET` | `/auth/github/redirect` | No | Redirect to GitHub OAuth |
| `GET` | `/auth/github/callback` | No | GitHub OAuth callback |
| `POST` | `/logout` | Yes | Log out |

## What's Inside

- **Laravel 13** — latest framework with PHP 8 attributes (`#[Fillable]`, `#[Hidden]`), streamlined bootstrap, Vite
- **Socialite** — GitHub OAuth login
- **SQLite / PostgreSQL** — `DB_URL` connection string support
- **Tailwind CSS** — via Vite and the default Laravel starter kit
- **Public landing + authenticated dashboard** — guest vs logged-in experience

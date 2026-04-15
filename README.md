# Recruitment site

PHP + MySQL app for job postings (companies) and applications (applicants).

**Intended use:** Deploy only in **isolated lab or training environments** you control, with **explicit authorization** (e.g. penetration testing exercises, secure-development demos). Do not expose this stack to the public internet or production networks unless it has been hardened and scoped like any other application under test.

## Run with Docker (recommended)

Requires [Docker Desktop](https://www.docker.com/products/docker-desktop/) running.

```bash
docker compose up --build
```

Then open **http://localhost:8081/** (default host port). Links to applicant and company login.

If you see `bind: ... 8080` or `8081` already in use, set another port when starting:

`$env:HOST_WEB_PORT="8888"; docker compose up --build` (PowerShell) or `HOST_WEB_PORT=8888 docker compose up --build` (bash).

- MySQL is on port **3306** (user `recruitment`, password `recruitment`, database `recruitment_site`).
- First boot imports `recruitment_site.sql`. To re-import from scratch: `docker compose down -v` then `docker compose up --build`.

Environment variables for the PHP app (set automatically in Compose):

| Variable | Default in Compose |
|----------|--------------------|
| `DB_HOST` | `db` |
| `DB_NAME` | `recruitment_site` |
| `DB_USER` | `recruitment` |
| `DB_PASS` | `recruitment` |

## Run without Docker

1. Install PHP **with `pdo_mysql`** and MySQL (e.g. [Laragon](https://laragon.org/) or [XAMPP](https://www.apachefriends.org/) on Windows).
2. Create database `recruitment_site` and user matching `config/Database.php` (or set `DB_*` env vars).
3. Import `recruitment_site.sql`.
4. From this project root:

```bash
php -S localhost:8080 -t .
```

Open **http://localhost:8080/**.

## Notes

- All app URLs use root paths like `/api/...`, so the document root must be this folder (as in the commands above).
- Seed accounts in the SQL dump use hashed passwords; use **Sign up** to create test users or update passwords in the database.

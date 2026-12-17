# ZibaTime – Run & Host Guide

## A) Run on any Windows PC (double‑click)
1. Download the project (GitHub → **Code → Download ZIP**) and unzip it.
2. Make sure PHP 8.2+ exists: install **XAMPP**, or copy the portable `php` folder to `.tools\php`.
3. **Double‑click `START_ZIBATIME.bat`.**  
   First run it creates `.env`, a SQLite database and demo data automatically, then opens http://127.0.0.1:8000.
4. Demo logins are on the Sign‑in page (quick role chips). Close the black window to stop.

Manual alternative: `composer install` → copy `.env.example` to `.env` (set `DB_CONNECTION=sqlite`) → `php artisan key:generate` → `php artisan migrate --seed` → `php artisan serve`.

## B) Can GitHub host it?
**GitHub Pages cannot run PHP/Laravel** (static files only). GitHub is where the *code* lives; a teacher can:
- open https://github.com/hossainimasoum/ziba-timeak and **Download ZIP**, then follow section A, or
- use **GitHub Codespaces** (free monthly quota): *Code → Codespaces → Create*, then run `composer install && cp .env.example .env && php artisan key:generate && php artisan migrate --seed && php artisan serve` and open the forwarded port 8000.

## C) Free real hosting (no money)
| Option | Good for | Notes |
|---|---|---|
| **Render.com** (free web service, Docker) | Public demo link for the teacher | Connect the GitHub repo, use SQLite; sleeps when idle, data resets on redeploy |
| **InfinityFree / 000webhost‑style PHP hosts** | Free PHP + MySQL | Upload files, import `database/schema/mysql_database.sql`, set `.env` DB values, point domain to `/public` |
| **Cloudflare quick tunnel** (what we use now) | Instant demo from your own PC | `cloudflared tunnel --url http://127.0.0.1:8000`; works only while your PC is on |

Tip for presentations: the Cloudflare tunnel is the quickest; Render is best for a link that stays online.

## D) Commit rule
Every change is committed with a clear message **before** every `git push`.

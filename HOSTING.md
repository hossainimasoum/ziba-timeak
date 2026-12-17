# ZibaTime – Run & Free Hosting Guide (Iran-Ready)

All fonts (`Vazirmatn`, `Cormorant Garamond`), Tailwind runtime, and salon/stylist photographs are self-hosted locally inside `public/`, so ZibaTime loads with **zero external CDNs** and works reliably even under strict Iranian internet filtering.

---

## A) Run on Any Windows PC in 1 Click (Offline / Iran-Safe)
1. Download the project (`https://github.com/hossainimasoum/ziba-timeak` → **Code → Download ZIP**) and unzip it.
2. Ensure PHP 8.2+ is installed (**XAMPP** or portable `.tools\php`).
3. Double-click **`START_ZIBATIME.bat`**.
   - Creates `.env`, generates `APP_KEY`, creates & seeds `database/database.sqlite`, and opens `http://127.0.0.1:8000`.

---

## B) Best 100% Free Forever Hosting (No Credit Card, Permanent Database, Accessible) — **Alwaysdata.com**
Unlike US hosts that block Iranian IPs under OFAC rules or wipe containers on sleep, **Alwaysdata** (France/EU) has a **lifetime free plan** (no credit card, PHP 8.3, MySQL + SQLite, SSH, never sleeps, permanent database):

1. Create a free account at `https://www.alwaysdata.com/en/register/` (choose account name e.g. `zibatime` → your live URL will be **`https://zibatime.alwaysdata.net`**).
2. In Alwaysdata Admin Panel:
   - **Environment → PHP:** choose **PHP 8.3**.
   - **Advanced → SSH:** enable SSH access (or open the built-in **Web SSH** terminal in the browser).
3. Run this single command inside SSH:
   ```bash
   bash <(curl -fsSL https://raw.githubusercontent.com/hossainimasoum/ziba-timeak/main/deploy-alwaysdata.sh)
   ```
4. In **Web → Sites → Edit default site**:
   - Set **Type** to `PHP`
   - Set **Root / Public directory** to `/home/<your-account>/zibatime/public`
5. *(Optional for real Gmail emails)* Edit `/home/<your-account>/zibatime/.env` and fill in `MAIL_USERNAME` and `MAIL_PASSWORD` (Gmail App Password).

---

## C) Domestic Iranian Cloud Hosting (Zero VPN Inside Iran) — **Liara.ir**
This repository includes [`liara.json`](liara.json) pre-configured for PHP 8.3 + persistent `database` and `storage` disks:
```bash
npm i -g @liara/cli
liara login
liara deploy
```

---

## D) 1-Click Docker Cloud Deploy (**Render.com** / **Railway**)
This repository includes [`Dockerfile`](Dockerfile), [`docker/entrypoint.sh`](docker/entrypoint.sh), and [`render.yaml`](render.yaml):
1. Open Render.com → **New → Blueprint** (or **Web Service**) → connect `hossainimasoum/ziba-timeak`.
2. Render automatically reads `render.yaml` & `Dockerfile`, runs migrations + seed data, and publishes your live `https://zibatime.onrender.com` URL.
*(Note: Render is US-based, so users inside Iran may need a VPN to open `*.onrender.com`.)*

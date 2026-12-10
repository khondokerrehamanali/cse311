# CaponeVault Database

**Banking Financial Crime Investigation & Monitoring System**

A database-backed system that flags suspicious banking activity, organizes evidence, and helps compliance officers track investigations.

**Live Website:**  
https://project.modulecrafter.com/

## Local Setup (Docker)

1. Copy `.env.example` to `.env` (optional, uses defaults if omitted):
   ```bash
   cp .env.example .env
   ```
2. Start MySQL and phpMyAdmin:
   ```bash
   docker compose up -d
   ```
   Use `docker compose stop` / `docker compose start` to pause or resume later.
   phpMyAdmin is available at `http://127.0.0.1:8080` (user: `root`, empty password).
3. Start the PHP server in the project root:
   ```bash
   php -S 127.0.0.1:8000
   ```
   (If `php` is not in your `PATH`, use `path/to/php -S 127.0.0.1:8000`, e.g. XAMPP's `php` binary.)
4. Open `http://127.0.0.1:8000` in your browser.

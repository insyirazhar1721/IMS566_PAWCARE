PAWCARE — Laravel 12 + MySQL, original PHP starter design
1. Extract the entire ZIP to a NEW folder (do not merge with old projects).
2. Start MySQL in Laragon. Open PAWCARE-LARAVEL in VS Code.
3. In VS Code PowerShell run: .\RUN-PAWCARE.bat
4. Open http://127.0.0.1:8001. Keep terminal open.
The script creates a separate local database pawcare_final, runs migrations and seeds demo records once. No SQL import required. Default local MySQL: root, blank password, port 3306. If different, copy .env.example to .env and edit DB settings before running. If port 8001 is busy, stop old server first.
Local demo: admin / 0000, staff / 1111, customer / 1234. Change all demo passwords before publishing. Donation payment is simulated. Export PDF uses browser Print > Save as PDF.
GitHub: commit source only (never .env, vendor, uploads or database exports). Railway: root directory / if project contents are at repository root. Configure APP_KEY, APP_ENV=production, APP_DEBUG=false, APP_URL, DB_CONNECTION=mysql, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD, SESSION_DRIVER=file, CACHE_STORE=file. Use Railway MySQL variable references. Existing database schema may differ: use a new database or review migrations before deploying. Do not run demo seeder on public production without replacing demo credentials. Uploaded files need persistent storage on Railway. No deployment performed here.

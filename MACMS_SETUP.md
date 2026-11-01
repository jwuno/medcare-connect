# MACMS Setup / Safe Upgrade Guide

## 1. Put the project in Laragon

1. Extract the ZIP to `C:\laragon\www\macms`.
2. Keep your previous project folder as a backup until you have verified MACMS.
3. Copy your existing V5 `.env` into the MACMS folder so your current `APP_KEY` and local database credentials are preserved. Do not replace a working `.env` with the example unless necessary.
4. Confirm that `DB_DATABASE=medical_assistance_v5` if you intend to continue using the existing database. The database name does not need to be renamed to `macms`.
5. Back up the `medical_assistance_v5` database before migrating.

## 2. Preserve uploaded documents

The ZIP intentionally excludes uploaded client files for privacy.

- If your existing files are already in `storage/app/private/documents/`, copy that folder's contents from the old project into `C:\laragon\www\macms\storage\app\private\documents\`, preserving all subfolders.
- If the database still references files in the old public `storage/app/public/application-documents/` disk, first copy the old files into the MACMS project's `storage/app/public/application-documents/`. Then run `php artisan documents:migrate-private --dry-run` to review the proposed copies. If the list is correct, run `php artisan documents:migrate-private`. Do not use `--delete-public` until every file has been verified and backed up.
- Do not put applicant documents in `public/` or expose them with public URLs.

## 3. Install dependencies and apply safe migrations

Open a terminal in `C:\laragon\www\macms` and run:

```bash
composer install
npm ci
php artisan config:clear
php artisan migrate:status
php artisan migrate
php artisan optimize:clear
npm run build
```

`php artisan migrate` is additive for this release; it adds document replacement/history timestamps. It does not reset the database or reseed users. Do **not** run `php artisan migrate:fresh --seed` on the existing database.

If `npm ci` is unavailable due to a local Node/npm issue, the ZIP includes the existing Vite build output for Blade pages to load, but source changes to CSS/JS will require a successful frontend build.

## 4. Open the site

Start Laragon's Apache/Nginx and MySQL services. If Laragon auto-creates virtual hosts, open `http://macms.test`; otherwise configure the virtual host or use `php artisan serve` and set `APP_URL` accordingly. If `.env` was copied from V5, update only `APP_NAME` and `APP_URL` if desired; retain the existing database settings and `APP_KEY`.

## 5. Final verification checklist

- Applicant bottom navbar is absent; the header profile menu contains account information, Change Password, and Log out.
- Applicant, personnel, supervisor, and System Admin password changes verify the current password against the correct account guard.
- Personnel can claim an unassigned case but cannot reassign or release it. Supervisors can claim, reassign, and release with confirmation/reason. System Admin cannot claim, reassign, or release.
- When a document is marked For Compliance, only the document(s) flagged for correction can be replaced. Other accepted documents remain unchanged. The old file remains in history and the replacement is reviewed as a new version.
- Daily/Weekly/Monthly report grouping changes the chart, date filters constrain the report, and CSV export uses the selected period/grouping.
- Verify old document downloads before deleting any old project or public uploads.

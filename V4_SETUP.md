# Medical Assistance Case Management System — V4 Setup

This is the rewritten V4 based on the PSWDO/adviser-aligned workflow.

## Requirements

- Laragon
- PHP 8.2+
- Composer
- Node.js / npm
- MySQL

## Setup

1. Extract the project under `C:\laragon\www\`.
2. Open Laragon Terminal and enter the project folder.
3. Install PHP dependencies:

```bash
composer install
```

4. Create `.env`:

```bash
copy .env.example .env
php artisan key:generate
```

5. Create a MySQL database named `medical_assistance_v4` and set these values in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=medical_assistance_v4
DB_USERNAME=root
DB_PASSWORD=
```

6. Create the V4 database:

```bash
php artisan migrate:fresh --seed
```

7. Link uploaded files:

```bash
php artisan storage:link
```

8. Install/build frontend assets:

```bash
npm install
npm run build
```

9. Clear caches:

```bash
php artisan optimize:clear
```

10. Open the Laragon virtual host, normally:

`http://medical-assistance-system-v4.test`

## Seeded personnel accounts

**Administrator**
- Username: `admin`
- Password: `password`

**Personnel**
- Username: `personnel`
- Password: `password`

Change these before using real data.

## Applicant flow

```text
Create Applicant Account
        ↓
Login
        ↓
Create Application
        ↓
Choose self / existing client / new client
        ↓
Client + medical assistance details
        ↓
Family composition
        ↓
Upload supporting documents
        ↓
Submit
        ↓
PSWDO checking / compliance / rechecking
        ↓
Verified
        ↓
Approved for Endorsement to PGO
        ↓
PGO Funding Status
```

## Important

The digital upload does not automatically replace original/physical document submission. Social-worker assessment and PGO funding decisions remain outside automated system decision-making.

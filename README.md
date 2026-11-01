# MACMS — Medical Assistance Case Management System

Laravel-based medical assistance case management system with an applicant portal for the Provincial Social Welfare and Development Office (PSWDO).

## Included

- Applicant portal with required Medical Certificate, Hospital Bill/Statement of Account, and Valid ID uploads.
- Specific-document compliance requests and replacement uploads with historical file preservation.
- Personnel case review and document verification.
- Supervisor workload oversight, case reassignment/release, audit history, and date/grouping-based reports with CSV export.
- System Admin personnel-account management.
- Private document storage and authorized document downloads.
- Password change and forced password change after authorized resets.

## Setup

Read `MACMS_SETUP.md` before running migrations. This project is configured to be compatible with the existing `medical_assistance_v5` database by default. Back up the database and private uploads first. Do not run `php artisan migrate:fresh` against an existing database.

The ZIP excludes `.env` and uploaded client documents for security. Keep your existing `.env` settings and copy existing private document files as explained in the setup guide.

# MACMS Revision Files

These are complete replacement files and new files from the revised MACMS working copy. Copy each file into the same relative path under `C:\laragon\www\macms`. Do not overwrite your `.env` file. The uploaded original project and SQL export were left unchanged.

## Deployment

1. Back up the current project folder and database first.
2. Copy the replacement files to their matching paths, preserving folders.
3. Confirm `.env` points to the intended database, then run `php artisan migrate` from `C:\laragon\www\macms`.
4. Run `php artisan optimize:clear`.
5. Do not run `php artisan migrate:fresh`.
6. Test applicant portal submission, walk-in intake, document compliance, early closure, PGO Funding timestamps, supervisor reports, GIS printing, and the post-endorsement download lock.

## Validation performed in the working copy

- PHP syntax validation passed for 55 files in `app`, `routes`, and `database/migrations`.
- Laravel route listing succeeded and displayed 46 routes.
- In-memory Blade compilation succeeded for 53 templates.
- `php artisan test` and `php artisan view:cache` could not run because this execution environment lacks the PHP `DOMDocument` extension.
- The database migration was not executed against your local database. Back up first and run it locally.

## Files

- `MACMS_BUSINESS_RULES.md`
- `app/Http/Controllers/ApplicantApplicationController.php`
- `app/Http/Controllers/ApplicantPortalController.php`
- `app/Http/Controllers/ApplicantPwaController.php`
- `app/Http/Controllers/DocumentDownloadController.php`
- `app/Http/Controllers/PersonnelApplicationController.php`
- `app/Http/Controllers/PersonnelApplicationDocumentController.php`
- `app/Http/Controllers/PersonnelApplicationReviewController.php`
- `app/Http/Controllers/PersonnelApplicationStatusController.php`
- `app/Http/Controllers/SupervisorDashboardController.php`
- `app/Http/Controllers/SupervisorReportController.php`
- `app/Models/AdditionalDocumentRequest.php`
- `app/Models/Application.php`
- `app/Models/Client.php`
- `app/Services/BeneficiaryIdentityMatcher.php`
- `database/migrations/2026_10_25_000001_add_case_identity_and_eligibility_fields.php`
- `resources/views/applicant/application/compliance.blade.php`
- `resources/views/applicant/application/create.blade.php`
- `resources/views/applicant/pwa/reapplication.blade.php`
- `resources/views/personnel/applications/index.blade.php`
- `resources/views/personnel/applications/show.blade.php`
- `resources/views/personnel/applications/walk-in-create.blade.php`
- `resources/views/supervisor/reports/index.blade.php`
- `routes/web.php`

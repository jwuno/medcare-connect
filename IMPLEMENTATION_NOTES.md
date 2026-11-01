# PSWDO V5 Implementation Notes

This revision is based on the supplied V5 source. It uses additive migrations and does not reset the database.

## Before running
1. Keep a backup of the project folder and database.
2. Preserve your existing `.env` file. It is intentionally not included in this ZIP.
3. In the project folder, run `npm install` and `npm run build` so the Blade/UI changes are reflected in the compiled Vite assets.
4. Run `php artisan migrate`. Do **not** run `php artisan migrate:fresh` on a database containing test or real data.

## Move existing uploaded documents to private storage
After the migrations have completed:
1. Run `php artisan documents:migrate-private --dry-run` and review the output.
2. Run `php artisan documents:migrate-private --delete-public`. This deletes each public original only after its private copy has been verified by size.
3. Check all warnings and test authenticated downloads before manually cleaning up any remaining files. Files that could not be verified are retained.

New uploads are stored on the private `private_documents` disk. Use the authenticated download route from the application rather than public `/storage` links.

## Implemented in this revision
- `admin` and password-change middleware aliases.
- Asia/Manila timezone.
- Additive account-control, assignment-history, audit-log, and report-index migrations.
- Active-account checks at login; first-login/reset password-change flag.
- Personnel account create/edit, activate/deactivate, reset-password controls; open cases are reassigned before account deactivation.
- Atomic case claim with row lock, claim confirmation, reassignment/release reason, assignment history, and audit logging.
- Required remarks and confirmation for Endorsement/PGO Funding transitions.
- Private document storage/download authorization and a migration command for existing files.
- Supervisor reports with date presets/custom dates and aggregate CSV export (no client names).
- Password change screen, workload/admin/report navigation, responsive dashboard cards, and compact collapsible family/history sections.
- Removed unused Breeze auth route file and unused standard Breeze auth controllers/views.

## Validation performed
- PHP syntax check passed for project PHP files.
- Laravel route list loaded successfully.
- 49 Blade templates compiled to PHP successfully and the compiled PHP syntax checks passed.

## Still requires a local functional test
This environment did not complete `npm ci`, and the PHP runtime here lacks the DOM extension used by Laravel's console output renderer. Therefore, a production Vite rebuild and live database/browser acceptance test were not completed here. Please test login, account reset/change, case claiming/reassignment, document uploads/downloads, stage changes, and report exports locally after applying the migrations.

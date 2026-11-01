# MACMS Revision Implementation Notes

This update implements the agreed applicant, personnel, walk-in, eligibility, and GIS revisions against the uploaded MACMS source project.

## Main changes

- Philippine mobile number validation: `09` followed by nine digits (11 digits total). Adult beneficiaries must have a number on record; children may omit it. Representatives must provide one.
- Structured beneficiary and representative addresses are stored in separate columns while the existing combined `address` field remains populated for compatibility.
- Representative basic information is collected when an applicant applies for another person. The representative's valid ID is selected/uploaded in the required-document section, not as a separate representative ID field.
- Portal representative restrictions are linked to the authenticated account using `representative_user_id`. Walk-in representative restrictions use a normalized identity key based on full name, birthdate, and sex. These checks are separate from beneficiary-specific eligibility checks.
- The internal status value remains `pgo_funding` for backward compatibility, but its displayed label is **Awaiting for Assistance Release**.
- The three-month reapplication period starts only when the applicant/account holder confirms actual receipt. The confirmation timestamp is stored in `assistance_received_at`. Authorized PSWDO personnel can confirm or reverse a confirmation with remarks and an audit event.
- Applicant portal pages show the PGO call note and receipt-confirmation action. In-app notifications include receipt reminders and application deadline reminders.
- A scheduled command expires `submitted` applications after seven days and `for_compliance` applications seven days after the latest compliance request. Expired records are retained and are not deleted.
- Walk-in intake now uses dropdown civil status, optional representative details, physical document receipt records, required housing/expense/classification information, and encoder attribution.
- Housing, expenses, and beneficiary classification are validated on both online and walk-in submissions. Fields with `Other` options require a specification.
- User-facing labels use **Beneficiary**. Existing database/model names such as `clients`, `client_id`, and `Application::client()` are intentionally retained to avoid a risky database-wide rename.
- Relationship to Client is removed from the GIS print output.
- The duplicate sidebar logout controls are removed; profile dropdown logout remains.

## Deployment to the existing Laragon project

1. Back up `C:\laragon\www\macms` and export the current MySQL database before replacing files.
2. Extract this ZIP directly into `C:\laragon\www\macms` and allow it to overwrite matching source files. Do not delete the existing `.env`, `vendor`, `node_modules`, `storage\app\private`, or uploaded documents.
3. Open PowerShell in the project directory and run:

   ```powershell
   php artisan optimize:clear
   php artisan migrate
   php artisan route:list
   ```

4. Do **not** run `php artisan migrate:fresh` or reset the database.
5. The seven-day expiration job is scheduled hourly. Laravel's scheduler must run for automatic expiration to occur. For a local test session, run this in a separate terminal:

   ```powershell
   php artisan schedule:work
   ```

   For regular Windows use, configure Windows Task Scheduler to run `php artisan schedule:run` once per minute using the PHP executable from Laragon.
6. Test the applicant portal and walk-in intake with test records before using the changes for live cases.

## Important data and policy notes

- Existing PGO-stage records are **not** automatically given an assistance-received date. Their applicants must confirm actual receipt before a new three-month countdown is created. PSWDO should verify older cases against its records.
- Existing portal representative applications gain reliable account linkage only for new submissions. Older applications cannot be safely assigned a representative DOB/identity key when those details were never collected.
- Walk-in identity matching is a matching aid, not government-ID verification. Name, birthdate, and sex can still produce false matches or misses; PSWDO should validate the identity-matching policy.
- An application marked `expired` remains in the database and application history. It can be resubmitted subject to beneficiary eligibility and unresolved-case checks.
- The receipt-confirmation control records the applicant/account holder's declaration. Personnel can correct or reverse it, and the correction is recorded in application history and audit logs.

## Verification performed in the build environment

- PHP syntax checks passed for application PHP files, routes, and migrations.
- Laravel route registration passed; the new applicant confirmation, personnel correction, walk-in, and expiration command routes/command are discoverable.
- Blade templates compiled successfully using Laravel's Blade compiler.
- Full automated tests and database migration execution could not be completed in this build environment because the PHP runtime lacks the DOM and database PDO extensions and no project `.env`/MySQL connection was included.
- Vite production build could not be completed in this environment because the uploaded `node_modules` lacks the platform-specific Rolldown native binding. No CSS or JavaScript source files were changed in this update.

# Proposal Defense System Update

This revision builds on the existing PSWDO Medical Assistance Case Management System.

## Implemented in this revision

### Applicant PWA foundation
- Mobile-first applicant home page at `/applicant`
- PWA manifest and theme metadata
- Service worker registration and basic offline cache shell
- Digital General Intake entry point
- Documentary Requirements page
- Application Status Inquiry using Full Name + Birthday + Contact Number
- Authenticated Notifications page derived from application records
- Authenticated Reapplication Eligibility page using the 3-month waiting period

### PSWDO Case Assignment and Workload Monitoring
- Applications can be assigned to a social worker/personnel account
- Assigned worker and assignment date are stored with the application
- Personnel can view the assigned worker on an application review page
- Personnel can change or clear an assignment
- Social Worker Workload page shows active case counts per worker
- Workload page can drill down to cases assigned to a selected worker
- Dashboard includes a Social Worker Workload summary

## Database change

A new migration was added:
`2026_09_27_150000_add_case_assignment_to_applications.php`

It adds:
- `assigned_social_worker_id`
- `assigned_at`
- index for worker/status workload queries

## Documentation alignment to update

Add these personnel functions to the proposal/use-case documentation:
- Assign Cases
- Monitor Social Worker Workload

The existing `Manage Cases` function can remain and cover case records, while `Assign Cases` and `Monitor Social Worker Workload` remain atomic personnel functions.

## Important scope boundary

The system does not automatically decide whether an applicant deserves assistance. Assignment and workload monitoring support PSWDO personnel. Counseling, verification, assessment, social investigation, case study, approval, and release remain personnel/office processes.

## Local setup reminder

Run the new migration in the developer's actual configured database environment:

`php artisan migrate`

Then create or use personnel/social-worker accounts. Accounts with role `personnel` or `social_worker` are available for case assignment.

The audit environment could not execute Laravel database migrations because the PHP database drivers (PDO MySQL/SQLite) are unavailable there. PHP syntax checks and Laravel route registration checks were completed successfully.

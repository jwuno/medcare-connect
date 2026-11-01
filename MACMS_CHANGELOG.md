# MACMS Change Log

## Applicant document intake
- Replaced free-text document naming with three fixed upload slots: Medical Certificate, Hospital Bill / Statement of Account, and Valid ID.
- Added a controlled Valid ID type list and server-side allow-list validation.
- Server assigns the required document names rather than trusting the browser-submitted labels.

## Compliance
- Clarified that additional documents are only uploaded when PSWDO specifically requests them.
- Added an optional PGO/PCO Letter selection and an Other (please specify) option.
- Fixed handling of the optional additional-document row so an empty row is ignored and a partially completed row produces a validation message.

## Applicant portal and password recovery
- Removed the fixed bottom navigation bar from the applicant PWA.
- Replaced implied self-service/email reset expectations with clear instructions for authorized password reset, matching the project's no-email workflow.
- Updated the requirements page to match the fixed document intake.

## Supervisor workspace
- Removed the workload progress bars from the supervisor dashboard.
- Kept current-stage totals, personnel case counts, recent applications, and office reports because they support workload monitoring.

## Data and packaging
- Added a non-destructive migration for document replacement lineage and compliance request/resubmission timestamps. The existing `application_documents.document_type` field continues to store document labels.
- No destructive database commands are required.
- `.env`, cached rendered views/logs, `node_modules`, and uploaded client documents are excluded from the ZIP for security and portability. Copy your local `.env` and private document storage from the previous project as explained in `MACMS_SETUP.md`.

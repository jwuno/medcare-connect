# V4 Change Log

## Major structural changes from V3

- Account holder and medical assistance client are separate concepts.
- Added `clients` table.
- One applicant account can manage multiple applications for multiple clients.
- Added relationship-to-client field.
- Reapplication eligibility is per client.
- Reapplication waiting period is three months from application submission date.
- Removed manual age input; age is derived from birthdate.
- Added future-date validation for birthdate.
- Replaced broad/duplicated application statuses with one internal workflow stage.
- Applicant and personnel interfaces translate the same internal stage differently.
- Added `application_documents` for uploaded digital copies and personnel checking.
- Compliance remarks are recorded on document/application workflow actions.
- Added status history for case progression.
- Kept one assigned social worker per case.
- Added Approved for Endorsement to PGO stage.
- Added PGO funding tracking fields without turning the system into a PGO system.
- Applicant account registration does not require email.
- Removed public status lookup from the main V4 workflow; authenticated applicants see their own cases.
- Removed the old funded-date-based reapplication logic.
- Removed the old `ApplicationRequirement` model/table workflow.
- Removed old release/funded application stages from PSWDO workflow.

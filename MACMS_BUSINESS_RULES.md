# MACMS Business Rules — Revision Set (Draft for PSWDO Confirmation)

This document records the intended system behavior implemented in the revision set. It is not a substitute for formal PSWDO policy approval.

## Beneficiary, representative, and submitting account

- **Beneficiary** means the person receiving medical assistance.
- **Representative** means the person acting on behalf of the beneficiary.
- **Submitting account / personnel creator** records which portal account submitted an application or which PSWDO personnel entered a walk-in application.
- One beneficiary may have applications submitted by different representatives over time. Eligibility is determined from the beneficiary's application history, not from the representative account's history.
- Applicant accounts only see beneficiaries already associated with that account in the existing-beneficiary dropdown. To reference a beneficiary first registered by another representative, the applicant must enter the PSWDO beneficiary code; the full beneficiary registry is not exposed to portal accounts.
- Name and birthdate matches are treated as possible duplicates. MACMS does not automatically merge records. New submissions are stopped for an exact normalized-name/birthdate match so staff can verify the existing record.

## Required documents

Every application must include all four documents: Medical Certificate, Hospital Bill / Statement of Account, Valid ID, and Certificate of Indigency. The server validates the requirement independently of the browser form. The ID record states whether the uploaded ID belongs to the beneficiary or representative. PSWDO must confirm its accepted-ID policy, especially for minors or cases where the beneficiary cannot present an ID.

## Reapplication and unresolved cases

- A beneficiary's three-calendar-month waiting period starts only when the applicant/account holder confirms actual receipt of assistance. The confirmation is recorded in `assistance_received_at`; reaching the PGO release stage alone does not start the countdown.
- A beneficiary with an application still in processing, or any unresolved-case flag, cannot submit another application.
- An application may be closed as `rejected`, `withdrawn`, or `cancelled` with required remarks and an audit/status-history event. These terminal statuses do not start a new three-month period and do not clear an existing unresolved-case flag.
- Only authorized personnel may mark an unresolved case and later clear that flag. Clearing the flag does not bypass the three-month waiting period or other eligibility checks.
- Existing applications already at the assistance-release stage do not receive an automatic receipt-confirmation date. Their applicant/account holder must confirm actual receipt before the three-month countdown begins.

## Proposed strict-chain representation rule — requires PSWDO confirmation

When a person represents a beneficiary and that beneficiary's receipt of assistance is confirmed, the representative is temporarily blocked from applying **for themselves** during that beneficiary's applicable three-month waiting period. They may still represent another eligible beneficiary, subject to that beneficiary's own eligibility and unresolved-case checks. A different representative cannot bypass the beneficiary's waiting period. When the relevant period ends, the original representative may apply for themselves if their own beneficiary record is eligible and no unresolved-case restriction remains. Eligibility is recalculated automatically; old records are not deleted and no manual reset is required.

For portal submissions, the representative is linked to the authenticated applicant account using `representative_user_id`. For walk-in submissions, the application records representative full name, date of birth, and sex and uses a SHA-256 identity key derived from those normalized details to match a person across applications. This is an internal matching key, not government-ID verification. PSWDO should validate the matching policy before production use.

## Compliance and document history

- Personnel may request a correction to an existing document by marking it **For Compliance** and recording clear remarks.
- Personnel may also create a specific additional-document request with a document name and reason. Applicants can upload only against the requests recorded for their application; there is no generic optional upload field.
- A replaced file remains in the database as history and is marked `replaced`; the replacement links to the previous file. Historical replaced files cannot be reviewed again.
- Documents cannot be reviewed or downloaded after the application reaches **Approved for Endorsement to PGO** or **Awaiting for Assistance Release** (internal status value `pgo_funding`). GIS printing remains available from the application record.

## Walk-in applications and reporting

- PSWDO personnel can create walk-in applications using the same required document and eligibility checks. The record stores `submission_channel = walk_in` and `created_by_user_id` for attribution.
- Supervisor reports distinguish current workflow-stage snapshots from period-based events. Submission, compliance, verification, endorsement, assistance-release-stage, and additional-document request counts are based on their recorded dates/events.

## Deployment caution

Back up the existing database and project before applying changes. Run the new migration with `php artisan migrate`; do not use `migrate:fresh` against the existing database. Validate the business rules and representative identity handling with PSWDO before production use.

## Application validity

- Applications in `submitted` expire seven days after submission if they have not entered active review.
- Applications in `for_compliance` expire seven days after the latest compliance request if the requested documents are not submitted. Each new compliance request refreshes the deadline.
- Expiration changes the status to `expired`; records and status history are retained. Expired cases are excluded from active workload counts and do not by themselves start a reapplication waiting period.
- The expiration command is scheduled hourly and requires the Laravel scheduler to be running in the deployment environment.

## Walk-in attribution and terminology

- Walk-in records store the PSWDO encoder in `created_by_user_id` and `user_id`; the beneficiary remains the recipient of assistance.
- The user-facing term is **Beneficiary**. Existing database table/column names such as `clients`, `client_id`, and Eloquent relationship names are retained for compatibility.

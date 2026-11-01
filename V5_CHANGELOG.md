# V5 Change Log

V5 is a connected refinement of the V4 foundation.

## Applicant portal
- Reworked application target selection:
  - Myself
  - Someone Else
  - Existing/New Client is shown only for Someone Else.
- Relationship to Client is required for Someone Else.
- Added conditional “Other — Please specify” inputs for applicable fields.
- Added subtle gray input guidance/placeholders and format examples.
- Prevented future birthdates and retained automatic age calculation.
- Added client-specific reapplication flow using the three-month period from application submission date.
- Added applicant compliance resubmission:
  - PSWDO compliance remarks are visible.
  - Applicant can replace requested documents.
  - Applicant can add a requested document.
  - Submission moves the application to Rechecking.
- Added applicant status history and direct compliance actions.

## Personnel case management
- Kept one internal workflow with personnel-facing terminology:
  - Pending for Checking
  - Checking Application
  - For Compliance
  - Pending for Rechecking
  - Verified
  - Approved for Endorsement to PGO
  - PGO Funding
- Added process-level modules/filters for Checking, Verified, Endorsement to PGO, and PGO Funding.
- Kept one assigned social worker per case.
- Document checking remains independent from the overall application stage.
- Removed PGO information entry fields; the system only tracks the PGO Funding workflow stage.
- Preserved status history and compliance remarks.

## Scope boundaries retained
- No automatic eligibility determination.
- No automatic assistance amount calculation.
- No automatic approval.
- No replacement of physical/original document submission.
- No invented PSWDO personnel hierarchy or level system.
- No PGO financial management system.
- Official PSWDO classification/requirement lists should replace provisional UI option lists once confirmed.

## Current UI cleanup revision
- Removed the personnel-side PGO information entry form and its update route/action.
- Kept `PGO Funding` as a workflow stage only.
- Replaced the large full-width application process buttons with compact status/process filters.
- Reduced unnecessary vertical spacing on the personnel Applications page so case records appear sooner.

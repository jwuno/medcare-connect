# V5 Workflow Rules and Distinctions

This file documents the workflow rules implemented in V5 so future changes do not accidentally duplicate or bypass the intended process.

## 1. Account holder vs. client

- `users` represents the account holder who logs into the applicant portal.
- `clients` represents the person who will receive the medical assistance.
- One applicant account can manage applications for more than one client.
- A client may be a minor; the account holder can manage the application for them.
- `applications.user_id` records who submitted/manages the application.
- `applications.client_id` records the actual client/beneficiary.
- `relationship_to_client` records the account holder's relationship to the client.
- Applicant history identifies the client and relationship instead of treating the account holder as the beneficiary automatically.

## 2. Application-for flow

- `Myself` automatically means relationship `Self`.
- `Someone Else` requires a relationship.
- `Existing Client` and `New Client` are choices for the client record only and are shown when applying for someone else.
- Existing clients must already be connected to the same applicant account.
- A new client is created only from the new-client path.
- If a new client has the same name and birthdate as an existing client already connected to the account, V5 stops the submission and tells the user to select `Existing Client` instead. This is a simple duplicate safeguard, not an automated identity-matching system.

## 3. Reapplication

- Waiting period: 3 months.
- The waiting period is calculated from the application's `submitted_at` date.
- Eligibility is evaluated per client, not per account holder.
- Reapplication must use the existing client record when the person is already connected to the account.
- The system does not use funding date as the basis for the 3-month waiting period.

## 4. Workflow stages

Internal stages:

1. `submitted`
2. `checking`
3. `for_compliance`
4. `rechecking`
5. `verified`
6. `approved_for_endorsement`
7. `pgo_funding`

Applicant-facing wording is different from personnel-facing wording so the two interfaces are not unnecessarily duplicative.

`Resubmitted` is an action/history event, not a permanent stage. Compliance submission moves the application from `for_compliance` to `rechecking`.

## 5. Allowed stage transitions

- Submitted -> Checking
- Submitted -> For Compliance
- Checking -> For Compliance
- Checking -> Verified
- For Compliance -> Rechecking
- Rechecking -> For Compliance
- Rechecking -> Verified
- Verified -> Approved for Endorsement to PGO
- Approved for Endorsement to PGO -> PGO Funding
- PGO Funding has no further workflow transition in the current scope.

The system does not allow personnel to skip workflow stages.

## 6. Document checking

- Digital uploads are stored separately from the application status.
- Documents can be checked/verified independently.
- An application cannot become `Verified` until all uploaded documents are verified.
- If a document is marked for compliance, the applicant must provide a replacement upload before the application can return to rechecking.
- Digital upload does not automatically replace any original/physical document that PSWDO requires.

## 7. Personnel assignment

- One application has at most one assigned social worker.
- A regular personnel account can claim an unassigned case for themselves.
- A regular personnel account cannot take over a case already assigned to another worker.
- An administrator can assign or reassign cases.
- Regular personnel status/document actions are restricted to their assigned cases.
- Administrators can manage cases across personnel assignments.
- The system does not invent Level 1/2/3 or other unconfirmed PSWDO hierarchy.

## 8. PGO boundary

- `Approved for Endorsement to PGO` means the PSWDO-side workflow has reached the endorsement stage.
- It does not mean PGO funding has been approved.
- The system tracks the PGO Funding workflow stage only; it does not collect PGO funding details.
- The system does not perform PGO funding decisions or calculations.

## 9. Date restrictions

- Client birthdate cannot be in the future.
- PGO funding date cannot be in the future.
- Family member ages are limited to 0-120 when entered manually.
- Application age is derived from the client's birthdate; applicants do not enter the client's age as a separate identity field.

## 10. "Other" fields

Where a controlled choice has an `Other` option, selecting `Other` reveals a `Please specify` field and the field becomes required.

This behavior is used for applicable fields such as:
- Relationship to Client
- Civil Status
- Religion
- Educational Attainment
- House Type
- House Ownership
- Cooking Method
- Comfort Room
- Special/Social Classification

The final official option lists should be confirmed with PSWDO. V5 does not claim that its current sample lists are the final official classification list.

## 11. Input guidance

Helpful gray guidance is provided for format-sensitive fields. Examples include:
- Full name
- Mobile number
- Birthdate
- Complete address
- Occupation
- Monthly income
- File types for document uploads

Labels remain visible; placeholders/helper text are not used as substitutes for labels.

## 12. Family composition

- Family members belong to the application, not the client master record.
- Blank starter rows are ignored.
- A partially completed family row must provide both the family member name and relationship.
- Family members are stored in `application_family_members`.

## 13. Applicant account creation

- Applicant accounts do not require email.
- Username is used for applicant login.
- One account can manage multiple applications.
- The account is not itself the medical assistance client.

## 14. Administrator

- Administrators use the personnel login.
- Administrators have a dedicated admin dashboard.
- The admin dashboard can create PSWDO personnel accounts without requiring email.
- Admin can monitor workflow counts, view applications, and use personnel case-management functions.
- Applicant account creation remains an applicant-facing process; the admin dashboard is primarily for personnel account management.

## 15. Scope boundaries

V5 does not:
- automatically decide eligibility;
- automatically calculate or recommend an assistance amount;
- replace social-worker assessment;
- replace physical/original document submission;
- operate as the PGO funding system;
- invent an unconfirmed personnel hierarchy;
- expose unrestricted public client search;
- create separate permanent statuses for every action/event.

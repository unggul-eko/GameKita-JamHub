# GameKita JamHub — Use Case Description v1.0

**Dokumen ID:** GKJH-UCD-001  
**Versi:** 1.0  
**Status:** Draft untuk Review  
**Tanggal:** 22 November 2026  
**Acuan:** GameKita JamHub SRS v1.0 dan Use Case Diagram v1.0

> Dokumen ini menjelaskan setiap use case pada diagram. Persyaratan dan business rules mengikuti SRS yang telah disetujui. Butir berlabel **Asumsi/TBD** belum dianggap keputusan final.

## 1. Tujuan dan ruang lingkup

Dokumen Use Case Description (UCD) merinci interaksi aktor dengan GameKita JamHub. Setiap deskripsi memuat tujuan, aktor, prioritas, requirement terkait, pemicu, prasyarat, alur utama, alur alternatif/exception, kondisi akhir, dan catatan validasi. Cakupan mencakup discovery empat kategori opportunity, integrasi sumber eksternal, pembentukan tim dan recruitment, serta partisipasi internal/eksternal.

## 2. Konvensi dan aktor

| Aktor | Deskripsi |
|---|---|
| **Visitor** | Pengunjung yang belum login. Akses publik untuk daftar/detail opportunity masih asumsi A-01. |
| **Member** | Pengguna terdaftar dengan role global Member; mengelola profil, skill, opportunity, tim, dan partisipasi. |
| **Team Captain / Ketua Tim** | Member yang sedang menjadi ketua pada tim tertentu. Ini status/relasi tingkat tim, bukan role global. |
| **Admin** | Role global yang mengelola opportunity, organizer, sumber eksternal, verifikasi, sinkronisasi, dan keputusan pendaftaran internal. |
| **Panitia / Event Approver** | Calon pemberi persetujuan pendaftaran internal. Model delegasi hak akses belum diputuskan (A-02). |
| **Daily Scheduler** | Pemicu sistem eksternal yang menjalankan sinkronisasi otomatis harian. |
| **External Event Source** | API, feed, atau halaman publik yang menjadi sumber data opportunity. |
| **Official Organizer Website** | Platform resmi penyelenggara yang menerima pendaftaran eksternal. |

**Notasi prioritas:** P0 = wajib untuk penerimaan MVP; P1 = diinginkan jika waktu memungkinkan.  
**Status:** Asumsi/TBD berarti perlu validasi sebelum implementasi.  
**Batas sistem:** seluruh use case di dalam boundary “GameKita JamHub System”; aktor eksternal berada di luar boundary.

## 3. Ringkasan use case

| ID | Use Case | Aktor utama | Prioritas | Requirement |
|---|---|---|---|---|
| UC-01 | Register, Log In, and Log Out | Member (prospective or registered) | P0 | FR-AUTH-01, FR-AUTH-02 |
| UC-02 | Manage Profile and Skills | Member | P0 | FR-PROF-01, FR-PROF-02, FR-PROF-03 |
| UC-03 | Browse, Search, and Filter Opportunities | Visitor (A-01, unconfirmed), Member | P0 | FR-OPP-01, FR-OPP-02 |
| UC-04 | View Opportunity Details | Visitor (A-01, unconfirmed), Member | P0 | FR-OPP-03 |
| UC-05 | Bookmark an Opportunity | Member | P1 | FR-OPP-04 |
| UC-06 | Suggest an External Opportunity | Member | P1 | FR-SRC-10 |
| UC-07 | Manage Opportunities and Organizers | Admin | P0 | FR-ADMIN-01 |
| UC-08 | Manage External Source Catalog | Admin | P0 | FR-SRC-01 |
| UC-09 | Trigger Manual Synchronization | Admin | P0 | FR-SRC-03, FR-SRC-04 |
| UC-10 | Run Daily Synchronization | Daily Scheduler | P0 | FR-SRC-02, FR-SRC-04 |
| UC-11 | Retrieve External Event Data | External Event Source (API/feed/public page); initiated by UC-09 or UC-10 | P0 | FR-SRC-05 |
| UC-12 | Normalize and Deduplicate External Records | JamHub synchronization process (internal use case) | P0 | FR-SRC-06, FR-SRC-07 |
| UC-13 | Review, Verify, and Publish Imported Data | Admin | P0 | FR-SRC-08, FR-ADMIN-03, FR-ADMIN-01 |
| UC-14 | View Synchronization Logs and Connector Errors | Admin | P1 | FR-SRC-04, FR-ADMIN-04 |
| UC-15 | Create Team | Member | P0 | FR-TEAM-01 |
| UC-16 | Manage Team and View Roster | Team Captain; team Member (for roster viewing, subject to policy) | P0 | FR-TEAM-02 |
| UC-17 | Transfer Team Captaincy | Current Team Captain; target is an existing active team Member | P0 | FR-TEAM-03, BR-02, BR-03 |
| UC-18 | Create and Manage Recruitment Vacancy | Team Captain | P0 | FR-REC-01, BR-06 |
| UC-19 | Browse Vacancy and Apply / Reapply | Member | P0 | FR-REC-02, FR-REC-03, FR-REC-06, BR-08, BR-10 |
| UC-20 | Review and Decide Recruitment Applications | Team Captain of the vacancy’s team | P0 | FR-REC-04, FR-REC-05, FR-REC-06, BR-07, BR-09 |
| UC-21 | Assign or Change Development Roles | Team Captain | P0 | FR-ROLE-01, FR-ROLE-02 |
| UC-22 | Validate Capacity and Add Member Atomically | JamHub System; included by UC-20 (Accept Application) | P0 | FR-REC-05, BR-06, BR-07, BR-09 |
| UC-23 | Submit Individual Internal Registration | Member | P0 | FR-PART-01, FR-PART-02, FR-PART-04, BR-11 |
| UC-24 | Submit Team Internal Registration | Team Captain | P0 | FR-PART-01, FR-PART-03, FR-PART-04, BR-05, BR-11 |
| UC-25 | Approve or Reject Internal Registration | Admin; Panitia/Event Approver (A-02, permission model unresolved) | P0 | FR-PART-04, FR-ADMIN-02, BR-11 |
| UC-26 | Open Official External Registration Page | Member or Team Captain; Official Organizer Website | P0 | FR-PART-05, BR-12 |
| UC-27 | Record External Intent or Self-Reported Participation | Member or Team Captain | P0 | FR-PART-06, BR-12 |
| UC-28 | View Participation History | Member | P0 | FR-PART-08 |
| UC-29 | Enforce One-Team-per-Opportunity Rule | JamHub System (included by team participation/registration flows) | P0 | FR-PART-07, BR-05 |
| UC-30 | View Dashboard Summary | Admin | P1 | FR-DASH-01 |

## 4. Detail use case

### UC-01 — Register, Log In, and Log Out

| Elemen | Deskripsi |
|---|---|
| Aktor | Member (prospective or registered) |
| Prioritas | P0 |
| Requirement terkait | FR-AUTH-01, FR-AUTH-02 |
| Trigger | Member opens the registration or authentication page. |
**Precondition**
- For registration, the person is not already registered with the same account identifier.
- For login/logout, the Member has an account or an active authenticated session, respectively.
**Main Success Scenario**
1. The Member opens the registration or login page.
2. For registration, the Member fills in the fields approved for the MVP and submits the form.
3. The system validates the input and checks account uniqueness.
4. The system creates the Member account and securely stores the password hash; or, for login, verifies the credentials and starts an authenticated session.
5. For logout, the system invalidates the current session.
6. The system displays the appropriate success response and redirects the Member to the relevant page.
**Alternative / Exception Flows**
1. A required field is missing or invalid: the system displays field-level validation messages and does not create the account.
2. The account identifier is already registered: the system asks the user to sign in or use another identifier.
3. Login credentials are invalid: the system denies access and displays a generic error message.
4. A Member attempts to access a protected page without a valid session: the system redirects the Member to login.
**Postcondition / Success Guarantee**
- A successful registration creates one Member account.
- A successful login establishes an authenticated session; a successful logout ends it.
**Catatan / Asumsi yang perlu divalidasi**
- The exact registration fields and any account-verification method are not defined in the SRS and must be validated before implementation.
- The diagram currently associates Member with this use case. The actor label should be treated as prospective Member during registration; this association can be refined in the next diagram revision.

### UC-02 — Manage Profile and Skills

| Elemen | Deskripsi |
|---|---|
| Aktor | Member |
| Prioritas | P0 |
| Requirement terkait | FR-PROF-01, FR-PROF-02, FR-PROF-03 |
| Trigger | Member opens the profile or skills management page. |
**Precondition**
- Member is authenticated.
**Main Success Scenario**
1. The Member opens their profile.
2. The system displays the current profile information and associated skills.
3. The Member edits profile fields and/or adds or removes skills.
4. The Member submits the changes.
5. The system validates the submitted data and saves the profile and skill associations.
6. The system displays the updated profile.
**Alternative / Exception Flows**
1. Submitted profile data is invalid: the system displays validation messages and retains the previous saved data.
2. A selected skill is inactive or does not exist: the system rejects that association and asks the Member to select a valid skill.
**Postcondition / Success Guarantee**
- The Member profile and skill associations reflect the successfully saved changes.
**Catatan / Asumsi yang perlu divalidasi**
- The exact profile attributes, evidence/portfolio fields, and skill taxonomy are not specified and require validation.

### UC-03 — Browse, Search, and Filter Opportunities

| Elemen | Deskripsi |
|---|---|
| Aktor | Visitor (A-01, unconfirmed), Member |
| Prioritas | P0 |
| Requirement terkait | FR-OPP-01, FR-OPP-02 |
| Trigger | Visitor or Member opens the opportunity discovery page or submits a search/filter. |
**Precondition**
- Published opportunities are available.
- If public browsing is disabled, the user must be authenticated; this access policy is unresolved under A-01.
**Main Success Scenario**
1. The user opens the opportunity discovery page.
2. The system displays published opportunities from the four categories: Game Jam, Competition, Workshop, and Volunteer Opportunity.
3. The user enters a search phrase and/or selects filters such as category, date, location, or participation mode when those filters are available.
4. The system applies the search and filter criteria.
5. The system displays matching opportunity cards/list entries and their key information.
6. The user may open an opportunity detail page.
**Alternative / Exception Flows**
1. No opportunity matches the criteria: the system displays an empty state and a way to clear filters.
2. Public browsing is not permitted and the user is a Visitor: the system requests login before showing protected content.
**Postcondition / Success Guarantee**
- No data is changed; the user receives a filtered view of published opportunities.
**Catatan / Asumsi yang perlu divalidasi**
- A-01: whether Visitors can browse listing and details without login remains open.
- The exact MVP filter set and sorting rules should be finalized during UI design.

### UC-04 — View Opportunity Details

| Elemen | Deskripsi |
|---|---|
| Aktor | Visitor (A-01, unconfirmed), Member |
| Prioritas | P0 |
| Requirement terkait | FR-OPP-03 |
| Trigger | User selects an opportunity from the discovery results or opens its detail URL. |
**Precondition**
- The opportunity exists and is published.
- Access by Visitor remains subject to A-01.
**Main Success Scenario**
1. The user selects an opportunity.
2. The system retrieves the opportunity and its organizer/source information.
3. The system displays description, category, dates, format, location, deadline, eligibility/minimum age where supplied, participation mode, and registration route where available.
4. The system indicates whether the opportunity is internal or external and explains the applicable registration route.
**Alternative / Exception Flows**
1. The opportunity is no longer published, has been archived, or cannot be found: the system displays an unavailable/not-found response.
2. A required external source field is unavailable: the system displays the information that is available and does not invent missing values.
**Postcondition / Success Guarantee**
- The user has viewed the opportunity information; no registration is created.
**Catatan / Asumsi yang perlu divalidasi**
- The public visibility decision is covered by A-01.
- Opportunity lifecycle states are not fully finalized under A-18.

### UC-05 — Bookmark an Opportunity

| Elemen | Deskripsi |
|---|---|
| Aktor | Member |
| Prioritas | P1 |
| Requirement terkait | FR-OPP-04 |
| Trigger | Member selects Bookmark or Remove Bookmark on an opportunity. |
**Precondition**
- Member is authenticated.
- The opportunity exists and is visible to the Member.
**Main Success Scenario**
1. The Member opens an opportunity detail or listing card.
2. The Member selects Bookmark.
3. The system creates the bookmark association and confirms the action.
4. To remove it, the Member selects Remove Bookmark and the system deletes the association.
**Alternative / Exception Flows**
1. The opportunity is already bookmarked: the system keeps a single bookmark and displays its current state.
2. The opportunity is no longer available: the system prevents a new bookmark and displays an appropriate message.
**Postcondition / Success Guarantee**
- The bookmark list reflects the Member’s latest action.
**Catatan / Asumsi yang perlu divalidasi**
- P1: this feature is desirable but not required for MVP acceptance.

### UC-06 — Suggest an External Opportunity

| Elemen | Deskripsi |
|---|---|
| Aktor | Member |
| Prioritas | P1 |
| Requirement terkait | FR-SRC-10 |
| Trigger | Member submits an external opportunity suggestion. |
**Precondition**
- Member is authenticated.
- The Member has a source URL and the minimum information required by the suggestion form.
**Main Success Scenario**
1. The Member opens the Suggest Opportunity form.
2. The Member enters the title or name, source URL, category, and available event details.
3. The system validates the input and stores the suggestion with a review-pending state.
4. The system confirms that the suggestion was submitted for Admin review.
5. An Admin can later review the suggestion through opportunity administration.
**Alternative / Exception Flows**
1. The URL or required fields are invalid: the system displays validation errors.
2. The system detects a possible duplicate: the suggestion is flagged for review instead of silently creating a second published opportunity.
**Postcondition / Success Guarantee**
- A suggestion record is stored for review; it is not automatically published.
**Catatan / Asumsi yang perlu divalidasi**
- P1: the SRS describes this feature as optional for MVP. Exact fields and duplicate-handling policy remain to be detailed.

### UC-07 — Manage Opportunities and Organizers

| Elemen | Deskripsi |
|---|---|
| Aktor | Admin |
| Prioritas | P0 |
| Requirement terkait | FR-ADMIN-01 |
| Trigger | Admin opens the opportunity or organizer management area. |
**Precondition**
- Admin is authenticated and authorized.
**Main Success Scenario**
1. Admin opens the management area.
2. The system displays existing opportunities and organizer records.
3. Admin creates or edits an organizer and/or opportunity information.
4. Admin selects the appropriate category, organizer, participation mode, source information, and status-related fields.
5. The system validates and saves the changes.
6. Admin may publish, unpublish, or archive an opportunity according to its state and permissions.
7. The system confirms the operation and updates the management list.
**Alternative / Exception Flows**
1. Required information is missing or invalid: the system rejects the save and displays validation errors.
2. An opportunity is not verified or is otherwise not eligible for publication: the system prevents publication.
3. A referenced organizer cannot be found: the system asks Admin to select or create a valid organizer.
**Postcondition / Success Guarantee**
- The organizer/opportunity records are created or updated.
- Only opportunities meeting publication and verification rules are shown in public/member discovery.
**Catatan / Asumsi yang perlu divalidasi**
- A-03: whether internal opportunity creation may be delegated to a panitia/event organizer is unresolved.
- The exact opportunity status lifecycle is open under A-18.

### UC-08 — Manage External Source Catalog

| Elemen | Deskripsi |
|---|---|
| Aktor | Admin |
| Prioritas | P0 |
| Requirement terkait | FR-SRC-01 |
| Trigger | Admin opens external source configuration. |
**Precondition**
- Admin is authenticated and authorized.
**Main Success Scenario**
1. Admin opens the external source catalog.
2. The system displays configured sources and their connector type and active state.
3. Admin adds or edits a source name, base URL, connector type, and active/inactive state.
4. The system validates the source configuration and saves it.
5. The enabled source becomes available to the synchronization process.
**Alternative / Exception Flows**
1. The URL or connector configuration is invalid: the system displays validation errors.
2. A source is marked inactive: the scheduler/manual sync skips it without deleting its historical sync records.
**Postcondition / Success Guarantee**
- The source catalog reflects the saved configuration.
**Catatan / Asumsi yang perlu divalidasi**
- Credentials, if any source later requires them, must be stored securely and never exposed in logs or source files.
- The approved source list is a candidate list; connector feasibility must be verified separately.

### UC-09 — Trigger Manual Synchronization

| Elemen | Deskripsi |
|---|---|
| Aktor | Admin |
| Prioritas | P0 |
| Requirement terkait | FR-SRC-03, FR-SRC-04 |
| Trigger | Admin selects the manual synchronization action. |
**Precondition**
- Admin is authenticated and authorized.
- At least one external source is configured and enabled, although individual sources may still be unavailable.
**Main Success Scenario**
1. Admin opens the synchronization page.
2. The system displays available enabled sources and the last known synchronization information.
3. Admin selects Run Synchronization.
4. The system starts a manual synchronization run and records its start time and trigger type.
5. The system processes enabled connectors using the same retrieval, normalization, and deduplication pipeline as the scheduled run.
6. The system records per-source outcomes and the overall run result.
7. The system displays a completion summary to Admin.
**Alternative / Exception Flows**
1. No source is enabled: the system reports that there is nothing to synchronize.
2. One connector fails: the system records the failure and continues attempting other enabled connectors.
3. The request is already running: the system prevents or safely handles overlapping runs according to the final concurrency policy.
**Postcondition / Success Guarantee**
- A manual synchronization run and its outcomes are recorded.
- Imported records remain subject to verification before publication.
**Catatan / Asumsi yang perlu divalidasi**
- The shared sync pipeline is implied by the SRS workflow. In the existing diagram, add an <<include>> relation from manual synchronization to the retrieval/processing pipeline for consistency.
- Overlap prevention policy is an implementation detail to validate.

### UC-10 — Run Daily Synchronization

| Elemen | Deskripsi |
|---|---|
| Aktor | Daily Scheduler |
| Prioritas | P0 |
| Requirement terkait | FR-SRC-02, FR-SRC-04 |
| Trigger | The configured daily scheduler reaches its execution time. |
**Precondition**
- Daily scheduling is configured in the application environment.
- One or more sources are enabled.
**Main Success Scenario**
1. The Daily Scheduler invokes the synchronization command.
2. The system creates a synchronization run record and records its start time and trigger type.
3. The system invokes each enabled connector independently.
4. Each connector retrieves source data and passes it to normalization and deduplication.
5. The system stores per-source outcomes and the overall result.
6. The system records the end time and summary.
**Alternative / Exception Flows**
1. No sources are enabled: the run is recorded as skipped or completed with no sources, according to implementation policy.
2. A connector fails or times out: the failure is logged and remaining connectors continue.
3. The scheduler does not run because the host scheduler process is unavailable: no successful run is assumed; operational monitoring must reveal the missed run.
**Postcondition / Success Guarantee**
- A daily synchronization attempt is recorded with timestamps and results.
- Imported data remains unpublished until it passes verification.
**Catatan / Asumsi yang perlu divalidasi**
- The daily frequency is confirmed. Exact execution time and timezone remain open under A-12.

### UC-11 — Retrieve External Event Data

| Elemen | Deskripsi |
|---|---|
| Aktor | External Event Source (API/feed/public page); initiated by UC-09 or UC-10 |
| Prioritas | P0 |
| Requirement terkait | FR-SRC-05 |
| Trigger | A synchronization pipeline invokes a configured connector. |
**Precondition**
- The source is enabled and configured.
- The connector uses an access method permitted by the source.
**Main Success Scenario**
1. The system selects the connector for the configured source.
2. The connector sends an allowed request to the API, feed, or public page.
3. The source returns a response.
4. The connector extracts candidate event fields and retains the source identifier and canonical/source URL where available.
5. The connector returns the extracted records and retrieval outcome to the JamHub synchronization process.
**Alternative / Exception Flows**
1. The source is unavailable, rate-limits the request, or returns an error: the connector records a source-specific failure and does not block other connectors.
2. The response structure is unsupported or changed: the connector records a parsing failure and does not publish incomplete data.
3. The source requires login, CAPTCHA, paywall access, or another prohibited method: the connector does not bypass the control and marks the source as unsupported for the current method.
**Postcondition / Success Guarantee**
- Retrieved candidate records and source provenance are available to the normalization process, or a source-specific error is recorded.
**Catatan / Asumsi yang perlu divalidasi**
- An official API/feed is preferred when available and permitted. Public-page extraction is allowed only when compatible with source terms and access rules.

### UC-12 — Normalize and Deduplicate External Records

| Elemen | Deskripsi |
|---|---|
| Aktor | JamHub synchronization process (internal use case) |
| Prioritas | P0 |
| Requirement terkait | FR-SRC-06, FR-SRC-07 |
| Trigger | A connector returns candidate external records. |
**Precondition**
- Candidate records have been retrieved with source provenance.
**Main Success Scenario**
1. The system maps source-specific fields into the common opportunity data structure.
2. The system normalizes comparable fields such as title, dates, URLs, category, and organizer where available.
3. The system checks source identifiers and matching signals to identify exact or likely duplicate records.
4. The system links an exact match to the existing canonical opportunity or stores a new candidate record.
5. The system flags uncertain matches or conflicting values for Admin review.
**Alternative / Exception Flows**
1. Required fields cannot be mapped: the record is retained as incomplete/unverified or rejected from ingestion according to the final data policy.
2. Two records appear similar but cannot be confidently matched: the system flags them for review rather than automatically merging them.
3. A source omits a field: the system keeps that field unknown rather than inventing a value.
**Postcondition / Success Guarantee**
- A normalized candidate record is stored or matched to an existing opportunity.
- Potential duplicates and conflicts are made available for administrative review.
**Catatan / Asumsi yang perlu divalidasi**
- A-13: canonical matching rules and conflict resolution between multiple sources remain to be finalized.

### UC-13 — Review, Verify, and Publish Imported Data

| Elemen | Deskripsi |
|---|---|
| Aktor | Admin |
| Prioritas | P0 |
| Requirement terkait | FR-SRC-08, FR-ADMIN-03, FR-ADMIN-01 |
| Trigger | One or more imported records are awaiting verification. |
**Precondition**
- Admin is authenticated and authorized.
- Candidate records and source provenance are available.
**Main Success Scenario**
1. Admin opens the imported opportunity review queue.
2. The system displays candidate details, source URL, source name, and any detected duplicate/conflict flags.
3. Admin compares the candidate information with the source.
4. Admin corrects permitted fields if necessary and marks the record verified.
5. Admin chooses whether to publish the verified opportunity.
6. The system saves the verification decision, reviewer, and relevant timestamps.
7. The published opportunity becomes visible in discovery.
**Alternative / Exception Flows**
1. The source cannot be verified or required information is unreliable: Admin rejects or leaves the record unverified.
2. The record duplicates an existing opportunity: Admin links/merges it according to the approved deduplication policy or rejects the duplicate.
3. The record is incomplete: Admin may correct it manually or keep it unpublished.
**Postcondition / Success Guarantee**
- The candidate has a recorded review outcome.
- Only verified and published opportunities become visible in discovery.
**Catatan / Asumsi yang perlu divalidasi**
- The exact rejection/merge states and audit fields should be finalized with the opportunity lifecycle under A-18.

### UC-14 — View Synchronization Logs and Connector Errors

| Elemen | Deskripsi |
|---|---|
| Aktor | Admin |
| Prioritas | P1 |
| Requirement terkait | FR-SRC-04, FR-ADMIN-04 |
| Trigger | Admin opens synchronization history. |
**Precondition**
- Admin is authenticated and authorized.
- At least one synchronization attempt has been recorded, unless the page is showing an empty state.
**Main Success Scenario**
1. Admin opens the synchronization history page.
2. The system displays run timestamps, trigger type, source, result, and error summary.
3. Admin selects a run or source to inspect additional details.
4. The system displays the available diagnostics without exposing secrets or credentials.
**Alternative / Exception Flows**
1. No synchronization history exists: the system displays an empty state.
2. Detailed technical output is unavailable: the system displays the saved summary and indicates that detail is unavailable.
**Postcondition / Success Guarantee**
- No data is changed; Admin has inspected synchronization outcomes.
**Catatan / Asumsi yang perlu divalidasi**
- P1 in the SRS; detailed diagnostics are desirable but not required for the MVP acceptance baseline.

### UC-15 — Create Team

| Elemen | Deskripsi |
|---|---|
| Aktor | Member |
| Prioritas | P0 |
| Requirement terkait | FR-TEAM-01 |
| Trigger | Member selects Create Team. |
**Precondition**
- Member is authenticated.
- Member satisfies any team-creation constraints, if defined.
**Main Success Scenario**
1. Member opens the Create Team form.
2. Member enters team information.
3. The system validates required fields and any uniqueness rules.
4. The system creates the team.
5. The system creates the creator’s active team membership and assigns the creator as the initial Team Captain.
6. The system displays the new team page.
**Alternative / Exception Flows**
1. Required fields are invalid: the system displays validation errors.
2. The team name violates a uniqueness rule, if such a rule is configured: the system asks for another name.
**Postcondition / Success Guarantee**
- A team is created.
- The creator is recorded as its initial Team Captain.
**Catatan / Asumsi yang perlu divalidasi**
- The exact required team fields, team-name uniqueness scope, and team-creation limits are not specified in the SRS.

### UC-16 — Manage Team and View Roster

| Elemen | Deskripsi |
|---|---|
| Aktor | Team Captain; team Member (for roster viewing, subject to policy) |
| Prioritas | P0 |
| Requirement terkait | FR-TEAM-02 |
| Trigger | A team participant opens the team page or the current captain selects an edit action. |
**Precondition**
- The team exists.
- The acting user is an active member of the team; captain-only changes require current captain status.
**Main Success Scenario**
1. The user opens the team page.
2. The system displays team details, current captain, active roster, and assigned roles where available.
3. If the current captain chooses to edit team information, the system presents editable fields.
4. The captain submits changes.
5. The system validates and saves the permitted changes.
6. The system displays the updated team page.
**Alternative / Exception Flows**
1. A non-member attempts to access a restricted team area: the system denies access.
2. A non-captain attempts a captain-only edit: the system denies the operation.
3. Submitted team information is invalid: the system displays validation errors.
**Postcondition / Success Guarantee**
- The roster is displayed; team details are updated only when an authorized edit succeeds.
**Catatan / Asumsi yang perlu divalidasi**
- The precise visibility of team pages and roster to non-members/Visitors is not specified. The description assumes members of the team can view their roster.

### UC-17 — Transfer Team Captaincy

| Elemen | Deskripsi |
|---|---|
| Aktor | Current Team Captain; target is an existing active team Member |
| Prioritas | P0 |
| Requirement terkait | FR-TEAM-03, BR-02, BR-03 |
| Trigger | Current Team Captain initiates a leadership transfer. |
**Precondition**
- The team exists.
- The acting user is the current Team Captain.
- The proposed new captain is an existing active member of the same team.
**Main Success Scenario**
1. The current captain opens team leadership settings.
2. The system displays eligible active team members.
3. The current captain selects the target member and confirms the transfer.
4. The system revalidates that the actor is still the current captain and the target remains an active member.
5. The system transfers captaincy from the old captain to the selected member.
6. The system records the result and displays the new captain.
**Alternative / Exception Flows**
1. The actor is no longer the current captain: the system rejects the transfer.
2. The target is not an active member of that team: the system rejects the selection.
3. The transfer fails to save: the system retains the previous captain assignment.
**Postcondition / Success Guarantee**
- Exactly one current captain is assigned to the team, subject to the team leadership model.
**Catatan / Asumsi yang perlu divalidasi**
- A-17: whether a dedicated captain-transfer audit-history table is required remains open.

### UC-18 — Create and Manage Recruitment Vacancy

| Elemen | Deskripsi |
|---|---|
| Aktor | Team Captain |
| Prioritas | P0 |
| Requirement terkait | FR-REC-01, BR-06 |
| Trigger | Team Captain opens recruitment management for their team. |
**Precondition**
- Team Captain is authenticated and is the current captain of the relevant team.
- The development role exists and is active.
**Main Success Scenario**
1. The captain opens the recruitment management page.
2. The captain selects Create Vacancy or edits an existing vacancy.
3. The captain selects exactly one development role, defines slot capacity, and enters vacancy description and optional deadline.
4. The system validates slot capacity and vacancy fields.
5. The system saves the vacancy with the appropriate status.
6. The system displays the vacancy and remaining slot information.
**Alternative / Exception Flows**
1. The actor is not the current captain: the system denies the operation.
2. The selected role is invalid/inactive: the system rejects the submission.
3. Slot capacity is not a positive valid value: the system displays validation errors.
4. The vacancy is closed, filled, or cancelled: the system prevents new applications and applies only permitted management actions.
**Postcondition / Success Guarantee**
- A vacancy exists or has been updated with exactly one role and defined capacity.
**Catatan / Asumsi yang perlu divalidasi**
- A-06: whether a vacancy is general team recruitment or linked to a specific opportunity remains unresolved.
- A-10: deadline behavior and automatic closure rules remain unresolved.

### UC-19 — Browse Vacancy and Apply / Reapply

| Elemen | Deskripsi |
|---|---|
| Aktor | Member |
| Prioritas | P0 |
| Requirement terkait | FR-REC-02, FR-REC-03, FR-REC-06, BR-08, BR-10 |
| Trigger | Member opens a team vacancy and chooses Apply. |
**Precondition**
- Member is authenticated.
- Vacancy exists, is open, and has available slots.
- Member is not already an accepted member through this same vacancy.
**Main Success Scenario**
1. Member browses available recruitment vacancies.
2. The system displays team information, role, slot capacity, description, and deadline if configured.
3. Member opens a vacancy and reviews team details and role requirements.
4. Member submits an application message or required application information.
5. The system validates the vacancy status, capacity, and applicant eligibility.
6. The system stores a new application with pending status.
7. The system confirms submission and displays the application status.
**Alternative / Exception Flows**
1. Vacancy is not open or has no available slots: the system blocks the application.
2. Member has already been accepted for the same vacancy: the system prevents reapplication.
3. A previous application was rejected: the Member may submit a new application as a new record if the vacancy remains open and has capacity.
4. A previous application is still pending: a duplicate pending application is blocked if the proposed FR-REC-07 rule is approved; otherwise the final policy must be applied.
5. Member is already a member of the team: the system prevents an inconsistent duplicate membership or routes to the existing team state.
**Postcondition / Success Guarantee**
- A valid new application is stored with pending status.
- Previous rejected application records remain unchanged.
**Catatan / Asumsi yang perlu divalidasi**
- A-08: at most one pending application per Member per vacancy is proposed but still requires validation.
- The exact application form fields are not specified in the SRS.

### UC-20 — Review and Decide Recruitment Applications

| Elemen | Deskripsi |
|---|---|
| Aktor | Team Captain of the vacancy’s team |
| Prioritas | P0 |
| Requirement terkait | FR-REC-04, FR-REC-05, FR-REC-06, BR-07, BR-09 |
| Trigger | Team Captain opens a pending application and selects Accept or Reject. |
**Precondition**
- Team Captain is authenticated and is the current captain of the relevant team.
- The application belongs to a vacancy managed by that team.
- The application is pending.
**Main Success Scenario**
1. The captain opens the application list for the team’s vacancy.
2. The system displays applicant profile, skills, application message, and status.
3. The captain reviews the application and selects Accept or Reject.
4. For Reject, the system records rejected status, reviewer, decision time, and rejection reason if supplied.
5. For Accept, the system invokes UC-22 to validate capacity and add the member atomically.
6. The system displays the final decision or a safe failure message.
**Alternative / Exception Flows**
1. A non-captain attempts to decide: the system denies the operation.
2. The application is no longer pending: the system rejects a duplicate/stale decision.
3. The captain rejects the application: the system stores rejected status and retains the history.
4. Acceptance is attempted when no slot remains: UC-22 fails safely and the application is not marked accepted.
5. The applicant no longer satisfies membership/eligibility constraints: the system rejects acceptance and explains the conflict.
**Postcondition / Success Guarantee**
- The application is either rejected or accepted through the corresponding completed process.
- The reviewer and decision timestamp are recorded where applicable.
**Catatan / Asumsi yang perlu divalidasi**
- The SRS does not require a rejection reason as mandatory; the form may make it optional.
- A-09: handling of other pending applications when the vacancy fills remains unresolved.

### UC-21 — Assign or Change Development Roles

| Elemen | Deskripsi |
|---|---|
| Aktor | Team Captain |
| Prioritas | P0 |
| Requirement terkait | FR-ROLE-01, FR-ROLE-02 |
| Trigger | Team Captain opens role management for the team. |
**Precondition**
- Team Captain is authenticated and is the current captain of the team.
- The target user is an active member of the same team.
- The development role exists and is active.
**Main Success Scenario**
1. The captain opens the team role management page.
2. The system displays active team members and current role assignments.
3. The captain selects a member and chooses a development role.
4. The system validates membership and role availability.
5. The system saves the role assignment or change.
6. The system displays the updated role distribution.
**Alternative / Exception Flows**
1. The actor is not the current captain: the system denies the operation.
2. The target is not an active team member: the system rejects the assignment.
3. The role is inactive or invalid: the system displays an error.
**Postcondition / Success Guarantee**
- The member’s development-role assignment is updated.
**Catatan / Asumsi yang perlu divalidasi**
- A-07: whether one member can have multiple roles in the same team and whether one role is primary remains open.

### UC-22 — Validate Capacity and Add Member Atomically

| Elemen | Deskripsi |
|---|---|
| Aktor | JamHub System; included by UC-20 (Accept Application) |
| Prioritas | P0 |
| Requirement terkait | FR-REC-05, BR-06, BR-07, BR-09 |
| Trigger | A Team Captain accepts a pending recruitment application. |
**Precondition**
- A pending application and its recruitment vacancy exist.
- The application belongs to the team whose current captain initiated the decision.
**Main Success Scenario**
1. The system begins a database transaction.
2. The system locks the relevant recruitment/capacity row using a row-level update lock.
3. The system rechecks that the vacancy is open and calculates accepted slots/current capacity.
4. The system verifies that the applicant is eligible and not already an active member in a conflicting state.
5. The system marks the application accepted.
6. The system creates or activates team membership and assigns the vacancy’s development role.
7. The system updates remaining capacity and marks the vacancy filled if its capacity is reached.
8. The system commits the transaction and returns success.
**Alternative / Exception Flows**
1. The vacancy is full or no longer open: the system rolls back and does not accept the application.
2. The applicant is already a member or violates a participation/membership constraint: the system rolls back and reports the conflict.
3. A database error occurs during membership or role assignment: the system rolls back all changes.
4. A concurrent acceptance consumes the final slot first: the current transaction rechecks after obtaining the lock and fails safely.
**Postcondition / Success Guarantee**
- On success, application, membership, role assignment, and vacancy capacity are consistent.
- On failure, no partial acceptance/membership/role changes remain.
**Catatan / Asumsi yang perlu divalidasi**
- This use case is an internal system behavior and is not directly initiated by a user actor.
- A-09: whether other pending applications automatically become expired when capacity fills is not determined; do not implement automatic expiration until approved.

### UC-23 — Submit Individual Internal Registration

| Elemen | Deskripsi |
|---|---|
| Aktor | Member |
| Prioritas | P0 |
| Requirement terkait | FR-PART-01, FR-PART-02, FR-PART-04, BR-11 |
| Trigger | Member selects Register for an internal opportunity with individual participation enabled. |
**Precondition**
- Member is authenticated.
- The opportunity is internal, published, and allows individual participation.
**Main Success Scenario**
1. Member opens the internal opportunity detail page.
2. Member selects individual registration.
3. The system displays the required registration form.
4. Member completes and submits the form.
5. The system validates required fields, eligibility, capacity if configured, and duplicate/conflicting participation rules.
6. The system stores the registration with pending-review status.
7. The system informs the Member that the request awaits Admin/panitia review.
**Alternative / Exception Flows**
1. The opportunity is external: the system displays the official external registration route instead.
2. Individual participation is not allowed: the system prevents this registration mode.
3. The event is closed or the deadline has passed: the system prevents submission according to the configured event state.
4. The Member already has a conflicting participation record: the system rejects the duplicate.
5. Capacity is exhausted: the system blocks submission or applies a waitlist only if that policy is later approved.
**Postcondition / Success Guarantee**
- An internal individual registration is stored as pending review.
**Catatan / Asumsi yang perlu divalidasi**
- A-04: internal capacity, waitlist, cancellation, and detailed form fields remain unresolved.
- Approval permissions are subject to A-02.

### UC-24 — Submit Team Internal Registration

| Elemen | Deskripsi |
|---|---|
| Aktor | Team Captain |
| Prioritas | P0 |
| Requirement terkait | FR-PART-01, FR-PART-03, FR-PART-04, BR-05, BR-11 |
| Trigger | Team Captain selects Register as Team for an internal opportunity. |
**Precondition**
- Team Captain is authenticated and is the current captain of the team.
- The opportunity is internal and allows team participation.
**Main Success Scenario**
1. The captain opens the internal opportunity detail page.
2. The captain selects team participation and chooses the relevant team.
3. The system displays the current roster and validates the team’s eligibility.
4. The system checks whether any member is already registered/participating in the same opportunity through another team.
5. The captain completes the required team registration fields and submits.
6. The system stores one team registration with pending-review status and the applicable team/participant references.
7. The system confirms that the team registration awaits Admin/panitia review.
**Alternative / Exception Flows**
1. The actor is not the current captain: the system denies team registration.
2. The opportunity does not allow team participation: the system blocks this mode.
3. One or more members conflict with the one-team-per-opportunity rule: the system identifies the conflict and rejects or requests roster correction.
4. The opportunity is closed, ineligible, or at capacity: the system blocks submission or applies only a separately approved policy.
**Postcondition / Success Guarantee**
- One internal team registration is stored with pending-review status.
- The team roster used for the registration is associated with the participation record according to the final roster-snapshot design.
**Catatan / Asumsi yang perlu divalidasi**
- A-04: capacity and waitlist policy is unresolved.
- A-15: roster snapshot requirement remains open.
- A-16: enforcement point for one-team-per-opportunity and subsequent roster changes remains open.

### UC-25 — Approve or Reject Internal Registration

| Elemen | Deskripsi |
|---|---|
| Aktor | Admin; Panitia/Event Approver (A-02, permission model unresolved) |
| Prioritas | P0 |
| Requirement terkait | FR-PART-04, FR-ADMIN-02, BR-11 |
| Trigger | An authorized reviewer opens a pending internal registration. |
**Precondition**
- The registration is internal and pending review.
- The reviewer is an Admin or has a delegated approval permission; delegated panitia permission is unresolved under A-02.
**Main Success Scenario**
1. The reviewer opens the internal registration queue.
2. The system displays registration details, opportunity, applicant or team, and submitted information.
3. The reviewer checks eligibility and available opportunity capacity where configured.
4. The reviewer selects Approve or Reject.
5. The system records the decision, reviewer identity, timestamp, and optional reason.
6. The system updates the registration status.
7. The applicant or team captain can view the resulting status in JamHub.
**Alternative / Exception Flows**
1. The reviewer lacks approval permission: the system denies the decision.
2. The registration is no longer pending: the system rejects a stale/duplicate decision.
3. Capacity or eligibility is no longer satisfied: the system prevents approval and explains the issue.
4. The reviewer rejects the request: the system records rejected status and retains the registration history.
**Postcondition / Success Guarantee**
- The internal registration has an auditable approved or rejected decision.
**Catatan / Asumsi yang perlu divalidasi**
- A-02: how panitia receives delegated approval permission is unresolved.
- A-04: capacity and waitlist behavior are unresolved.

### UC-26 — Open Official External Registration Page

| Elemen | Deskripsi |
|---|---|
| Aktor | Member or Team Captain; Official Organizer Website |
| Prioritas | P0 |
| Requirement terkait | FR-PART-05, BR-12 |
| Trigger | User selects the official registration link for an external opportunity. |
**Precondition**
- The opportunity is external and has a verified official registration URL available.
- The selected participation mode is allowed by the opportunity.
**Main Success Scenario**
1. The user opens the external opportunity detail page.
2. The system displays organizer, eligibility, deadline, participation mode, and official registration URL.
3. The user selects the external registration action.
4. The system opens or redirects to the organizer’s official website.
5. The user performs the official registration on the organizer’s platform.
**Alternative / Exception Flows**
1. No official registration URL is available: the system explains that the user must consult the organizer’s source page.
2. The external site is unavailable: JamHub reports that the destination is currently unreachable but does not claim registration succeeded.
3. The opportunity is closed: the system displays the closed state and avoids presenting an active registration action.
**Postcondition / Success Guarantee**
- The user has been directed to the organizer’s page.
- JamHub does not treat a click/redirect as confirmed registration.
**Catatan / Asumsi yang perlu divalidasi**
- JamHub does not submit external registration on behalf of the user in the MVP.

### UC-27 — Record External Intent or Self-Reported Participation

| Elemen | Deskripsi |
|---|---|
| Aktor | Member or Team Captain |
| Prioritas | P0 |
| Requirement terkait | FR-PART-06, BR-12 |
| Trigger | User chooses to record an external registration intent, self-report registration, or self-report attendance. |
**Precondition**
- The external opportunity exists in JamHub.
- The user is authenticated.
**Main Success Scenario**
1. The user opens the external opportunity or participation tracking page.
2. The user selects the applicable action, such as planning to participate, self-reporting registration, or self-reporting attendance.
3. The system displays a clear explanation that the status is self-reported unless organizer evidence is integrated.
4. The user confirms the information.
5. The system stores the self-reported participation status and timestamp.
6. The system displays the updated history entry.
**Alternative / Exception Flows**
1. The user has no valid participation context: the system asks the user to select the opportunity and participation mode.
2. The user attempts to record organizer-confirmed status without evidence/integration: the system stores only the permitted self-reported status.
**Postcondition / Success Guarantee**
- A JamHub tracking record is stored with provenance/status that distinguishes self-report from organizer verification.
**Catatan / Asumsi yang perlu divalidasi**
- A-14: evidence required to mark an external registration or attendance as organizer-verified remains unresolved.

### UC-28 — View Participation History

| Elemen | Deskripsi |
|---|---|
| Aktor | Member |
| Prioritas | P0 |
| Requirement terkait | FR-PART-08 |
| Trigger | Member opens their participation history. |
**Precondition**
- Member is authenticated.
**Main Success Scenario**
1. Member opens the participation history page.
2. The system retrieves individual and team participation records associated with the Member.
3. The system displays opportunity name, category, participation mode, date, internal/external channel, and current status.
4. Member opens a record to view available details.
**Alternative / Exception Flows**
1. No participation records exist: the system displays an empty state.
2. A record contains incomplete external status information: the system labels it as self-reported or unknown rather than organizer-confirmed.
**Postcondition / Success Guarantee**
- No data changes; the Member has viewed their participation history.
**Catatan / Asumsi yang perlu divalidasi**
- The exact filtering and export features are not specified for MVP.

### UC-29 — Enforce One-Team-per-Opportunity Rule

| Elemen | Deskripsi |
|---|---|
| Aktor | JamHub System (included by team participation/registration flows) |
| Prioritas | P0 |
| Requirement terkait | FR-PART-07, BR-05 |
| Trigger | The system validates a team registration or a roster change relevant to an opportunity. |
**Precondition**
- The opportunity and relevant user/team records exist.
- The system has the relevant participation roster or membership information.
**Main Success Scenario**
1. The system identifies the opportunity and all members in the proposed team participation.
2. The system checks whether any listed Member is already recorded as participating in the same opportunity through another team.
3. If no conflict exists, the system permits the team participation flow to continue.
4. If a conflict exists, the system blocks the conflicting registration or roster change and identifies the affected member(s).
**Alternative / Exception Flows**
1. Participation history is incomplete or a concurrent registration is being processed: the system performs the check within the appropriate transaction/constraint strategy before committing.
2. A roster change occurs after registration: behavior follows the final roster-lock policy, which remains unresolved under A-16.
**Postcondition / Success Guarantee**
- A Member is not committed as participating in the same opportunity through more than one team.
**Catatan / Asumsi yang perlu divalidasi**
- A-16: exact enforcement points (team registration only versus also team membership changes) and roster-change policy remain open.
- Implementation should use database constraints/transactional checks where feasible; final design belongs in ERD and sequence modeling.

### UC-30 — View Dashboard Summary

| Elemen | Deskripsi |
|---|---|
| Aktor | Admin |
| Prioritas | P1 |
| Requirement terkait | FR-DASH-01 |
| Trigger | Admin opens the administration dashboard. |
**Precondition**
- Admin is authenticated and authorized.
**Main Success Scenario**
1. Admin opens the dashboard.
2. The system retrieves summary counts for opportunities, teams, registrations, and recruitment activity.
3. The system displays summary cards or charts based on available records.
4. Admin may navigate from a summary to the relevant management page.
**Alternative / Exception Flows**
1. No records exist for a metric: the system displays zero or an appropriate empty state.
2. A metric query fails: the system displays the available metrics and an error indication for the affected summary.
**Postcondition / Success Guarantee**
- No data changes; Admin has viewed the current summary.
**Catatan / Asumsi yang perlu divalidasi**
- P1: dashboard statistics are desirable but not required for MVP acceptance. The exact metrics and visualization are not fixed.

## 5. Relasi antar-use-case dan aturan include

| Relasi | Penjelasan |
|---|---|
| UC-10 includes UC-11 | Sinkronisasi harian memanggil connector untuk mengambil data dari sumber eksternal. |
| UC-11 followed by UC-12 | Data hasil retrieval dinormalisasi dan diperiksa duplikasinya sebelum review. Ini urutan proses, bukan otomatis relasi UML include. |
| UC-12 followed by UC-13 | Kandidat hasil normalisasi masuk ke proses review, verifikasi, dan publikasi Admin. |
| UC-09 uses the same pipeline as UC-10 | Sinkronisasi manual harus menggunakan pipeline retrieval/normalization/deduplication yang sama. Diagram perlu menampilkan relasi include/abstraksi pipeline yang konsisten. |
| UC-20 includes UC-22 | Keputusan Accept menjalankan validasi kapasitas dan penambahan anggota secara atomik. |
| UC-23 / UC-24 invoke UC-29 | Pendaftaran internal individual/tim memeriksa batas satu tim per opportunity ketika relevan. |

## 6. Traceability ringkas ke SRS

| Area SRS | Use Case terkait |
|---|---|
| Authentication & Authorization | UC-01, UC-07, UC-08, UC-09, UC-13, UC-14, UC-16–UC-25, UC-30 |
| Profile & Skills | UC-02 |
| Opportunity Discovery | UC-03–UC-06 |
| External Sources & Synchronization | UC-08–UC-14 |
| Team Management & Leadership | UC-15–UC-17 |
| Roles & Recruitment | UC-18–UC-22 |
| Participation | UC-23–UC-29 |
| Dashboard | UC-30 |

## 7. Isu konsistensi diagram dan SRS yang perlu ditindaklanjuti

- **A-01 — Visitor access:** Akses Visitor pada UC-03 dan UC-04 belum diputuskan. Jika publik boleh melihat discovery, relasi Visitor tetap. Jika wajib login, relasi Visitor dihapus dari diagram.
- **A-02 — Panitia approval:** SRS menyebut Admin/panitia, tetapi role global hanya Admin dan Member. Perlu diputuskan apakah panitia mendapat delegated permission per opportunity atau seluruh approval dilakukan Admin.
- **A-03 — Internal event ownership:** Perlu diputuskan siapa yang boleh membuat/mempublikasikan opportunity internal GameKita/PENS.
- **A-04 — Internal capacity and waitlist:** Batas kapasitas, waitlist, pembatalan, dan field wajib pendaftaran internal belum ditentukan.
- **A-06 — Recruitment context:** Belum ditentukan apakah lowongan bersifat umum untuk tim atau harus terkait opportunity tertentu.
- **A-07 — Multiple roles:** Belum ditentukan apakah satu anggota boleh memiliki beberapa development role dalam tim yang sama dan apakah ada primary role.
- **A-08 — Pending duplicate application:** Aturan satu lamaran pending per Member per lowongan masih berstatus proposed pada SRS.
- **A-09 — Vacancy fills with other pending applications:** Belum diputuskan apakah lamaran pending lain otomatis expired atau tetap pending ketika slot habis. UCD ini tidak menganggap auto-expire sebagai keputusan final.
- **A-10 — Recruitment deadline:** Aturan saat deadline lowongan tercapai belum ditentukan.
- **A-12 — Daily sync time/timezone:** Frekuensi harian sudah pasti; jam dan timezone belum final.
- **A-13 — Canonical event matching:** Aturan penggabungan event dari beberapa sumber dan konflik data perlu ditetapkan.
- **A-14 — External evidence:** Self-report eksternal harus dibedakan dari status terverifikasi penyelenggara.
- **A-15/A-16 — Participation roster and one-team-per-event:** Perlu ditentukan apakah roster disnapshot saat registrasi serta bagaimana perubahan roster setelah registrasi ditangani.
- **A-17 — Captain transfer audit:** Perlu ditentukan kebutuhan tabel/riwayat khusus pengalihan ketua.
- **A-18 — Opportunity lifecycle:** State/status opportunity perlu state diagram tersendiri.
- **A-20 — Notifications:** Kanal notifikasi dan cakupan MVP belum diputuskan.
- **Diagram actor association for UC-01:** Registrasi pada dasarnya dilakukan calon Member/Visitor, sedangkan diagram saat ini menghubungkan Member. Revisi label/relasi aktor saat diagram diperbarui.
- **Admin account management:** Bagian User Classes SRS menyebut Admin mengelola pengguna, tetapi Functional Requirements belum menguraikan use case kelola akun secara spesifik. Tambahkan requirement atau keluarkan kewenangan tersebut dari deskripsi Admin.

## 8. Rekomendasi langkah berikutnya

1. Validasi isu terbuka yang memengaruhi hak akses, recruitment, dan partisipasi.
2. Perbarui Use Case Diagram agar relasi UC-09 dengan pipeline sinkronisasi konsisten dan actor association UC-01 jelas.
3. Susun Activity Diagram untuk sinkronisasi eksternal, recruitment acceptance, internal registration approval, dan team participation.
4. Susun Sequence Diagram untuk proses recruitment acceptance dan pendaftaran internal.
5. Gunakan UCD yang telah divalidasi sebagai input finalisasi ERD dan Data Dictionary.

## 9. Batasan interpretasi

Dokumen ini tidak mengubah SRS v1.0. Rincian yang tidak ditentukan oleh SRS ditandai sebagai asumsi/TBD. Alur alternatif yang memerlukan kebijakan tambahan hanya menunjukkan respons aman yang disarankan; keputusan status akhir, hak akses, dan kapasitas harus disetujui sebelum implementasi.

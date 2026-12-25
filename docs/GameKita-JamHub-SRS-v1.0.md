# GameKita JamHub — Software Requirements Specification

**Document ID:** GKJH-SRS-001  
**Version:** 1.0  
**Status:** Draft for Review — assumptions remain open  
**Date:** 21 November 2026  
**Baseline reference:** GameKita JamHub Baseline Requirements v1.1  
**Primary implementation:** Laravel 13, PHP, MySQL, Blade, Bootstrap 5 CDN, Custom CSS

Prepared as the requirements baseline for analysis, modeling, design, implementation, and UAS demonstration.

# 0. Document Control

## 0.1 Revision History

| Version | Date | Change description | Status |
| --- | --- | --- | --- |
| 1.0 | 21 Nov 2026 | Initial SRS drafted from approved baseline decisions; unresolved items are explicitly marked for validation. | Draft |

## 0.2 Approval Status

This document is a working specification. It is not considered fully approved until the open assumptions and decisions listed in Section 12 have been reviewed by the project owner and, where relevant, the GameKita/PENS stakeholders.

# 1. Introduction

## 1.1 Purpose

Dokumen ini mendefinisikan kebutuhan fungsional, kebutuhan nonfungsional, aturan bisnis, batasan, integrasi eksternal, dan kriteria penerimaan GameKita JamHub. Dokumen menjadi acuan bersama bagi pemilik project, pengembang, penguji, serta AI assistant berbasis web yang membantu proses analisis dan implementasi.

## 1.2 Product Vision

GameKita JamHub adalah aplikasi web untuk membantu mahasiswa dan anggota komunitas GameKita menemukan kesempatan di bidang game development, membentuk tim berdasarkan minat dan keahlian, membagi peran, serta mencatat partisipasi dalam kegiatan internal maupun eksternal.

## 1.3 Objectives

- Menyatukan informasi Game Jam, kompetisi, workshop, dan volunteer opportunity yang relevan dengan game development.
- Menyediakan sumber data event eksternal melalui connector yang menggunakan API atau pengambilan halaman publik sesuai kebijakan sumber.
- Membantu anggota menemukan rekan satu tim berdasarkan profil dan keahlian.
- Menyediakan pengelolaan tim, recruitment, dan pembagian development role.
- Mendukung pendaftaran kegiatan internal melalui JamHub dengan persetujuan Admin/panitia.
- Mencatat dan memantau partisipasi pada kegiatan eksternal tanpa mengklaim bahwa JamHub menggantikan sistem pendaftaran resmi penyelenggara.
- Memenuhi persyaratan UAS: sekurang-kurangnya lima tabel data yang ditampilkan dan proses transaksi yang bermakna.

## 1.4 Scope

### In Scope

- Event discovery untuk empat kategori: Game Jam, Competition, Workshop, dan Volunteer Opportunity.
- Manajemen akun, profil, dan skills anggota.
- Pembentukan tim, keanggotaan tim, pengalihan ketua, recruitment, dan pembagian role.
- Pendaftaran internal melalui JamHub dengan status menunggu persetujuan Admin/panitia.
- Pencatatan partisipasi eksternal serta pengalihan pengguna ke website resmi penyelenggara.
- Sinkronisasi sumber event eksternal harian dan pemicu sinkronisasi manual oleh Admin.
- Verifikasi dan publikasi informasi event.

### Out of Scope for MVP

- Chat real-time antaranggota.
- AI team matching atau rekomendasi otomatis berbasis machine learning.
- Pengelolaan submission/build game secara lengkap.
- Payment gateway atau pemrosesan pembayaran.
- Sistem pendaftaran eksternal otomatis atas nama pengguna.
- Integrasi ke seluruh platform event tanpa evaluasi teknis dan izin akses.
- Aplikasi mobile native.

## 1.5 Intended Audience

- Pemilik project/mahasiswa pengembang.
- Dosen pengampu dan evaluator UAS.
- Calon Admin atau pengelola kegiatan GameKita/PENS.
- Member komunitas dan mahasiswa sebagai pengguna.
- AI assistant berbasis web yang digunakan untuk membantu analisis, penulisan, dan review kode.

# 2. Definitions and Acronyms

## Definitions and Acronyms

| Term | Definition |
| --- | --- |
| Opportunity | Kesempatan/kegiatan yang ditampilkan di JamHub; mencakup Game Jam, Competition, Workshop, dan Volunteer Opportunity. |
| Game Jam | Kegiatan pengembangan game dengan tema, ketentuan, atau batas waktu tertentu. |
| Competition | Kompetisi yang relevan dengan pengembangan game, programming, game design, atau teknologi kreatif. |
| Workshop | Kegiatan pembelajaran atau peningkatan kemampuan yang relevan dengan game development. |
| Volunteer Opportunity | Kesempatan menjadi relawan untuk mendukung kegiatan yang relevan dengan game development. |
| Organizer | Pihak/organisasi penyelenggara suatu opportunity. |
| External Event Source | Website, API, atau feed eksternal yang menyediakan informasi opportunity. |
| Connector | Komponen aplikasi yang mengambil data dari satu sumber eksternal. |
| Team Captain / Ketua Tim | Member yang memegang kewenangan ketua pada satu tim tertentu. |
| Recruitment | Lowongan keanggotaan tim yang mempunyai satu development role dan sejumlah slot. |
| Participation | Catatan keikutsertaan pengguna atau tim pada sebuah opportunity. |
| Internal Opportunity | Kegiatan yang pendaftarannya dikelola melalui JamHub. |
| External Opportunity | Kegiatan yang pendaftaran resminya dilakukan pada platform penyelenggara. |
| MVP | Minimum Viable Product; versi pertama dengan fitur minimum yang dapat digunakan dan didemonstrasikan. |
| SRS | Software Requirements Specification. |

# 3. Overall Description

## 3.1 Product Perspective

JamHub adalah aplikasi web server-rendered yang menggunakan Laravel 13 sebagai backend dan Blade sebagai templating engine. MySQL menjadi database utama. Bootstrap 5 dimuat melalui CDN dan penyesuaian tampilan ditulis dalam Custom CSS. JavaScript biasa dapat dipakai untuk interaksi antarmuka sederhana. Tidak ada kebutuhan Node.js, NPM, Vite, React, atau Vue pada baseline ini.

## 3.2 User Classes and Roles

| Actor | Responsibilities | Status |
| --- | --- | --- |
| Visitor (TBD) | Pengunjung yang belum login. Hak melihat daftar/detail opportunity publik belum diputuskan. | Assumption A-01 |
| Admin | Mengelola pengguna, organizer, opportunity, sumber eksternal, sinkronisasi, verifikasi, dan persetujuan pendaftaran internal sesuai kewenangan. | Confirmed global role |
| Member | Mengelola profil dan skills, menelusuri opportunity, membuat/bergabung ke tim, melamar lowongan, dan mencatat partisipasi. | Confirmed global role |
| Team Captain | Member yang menjadi ketua pada tim tertentu; dapat mengelola tim, recruitment, lamaran, dan role tim. | Team-level status, not global role |
| Panitia / Event Approver | Pihak yang dapat menyetujui pendaftaran internal jika diberi kewenangan. Cara pemberian kewenangan belum ditetapkan. | Assumption A-02 |
| External Source Connector | Proses sistem yang mengambil dan menormalkan data dari sumber eksternal. | System actor |

## 3.3 Operating Environment

### 3.3 Operating Environment

| Component | Requirement |
| --- | --- |
| Development OS | CachyOS / Arch Linux |
| Backend framework | Laravel 13 |
| PHP | PHP 8.3 or higher |
| Database | MySQL; exact supported version to be validated |
| Frontend rendering | Laravel Blade |
| CSS | Bootstrap 5 via CDN and Custom CSS |
| Client-side scripting | Vanilla JavaScript only where needed |
| Editor | Zed |
| AI assistance | ChatGPT, Claude Web, Gemini Web; no coding agent |
| Version control | Git and GitHub |
| Build tooling | No Node.js, NPM, Vite, or frontend build step |

## 3.4 Constraints

- Laravel 13 is the required backend framework; PHP 8.3 or higher is required by the official Laravel 13 deployment documentation.
- The frontend must be implemented using Blade, HTML, Bootstrap 5 CDN, Custom CSS, and optional Vanilla JavaScript.
- Node.js, NPM, Vite, React, Vue, and frontend build pipelines are excluded from the project baseline.
- The database system must support transactions and row-level locking for recruitment acceptance; the MySQL storage engine/version must be verified before implementation.
- External data collection must comply with each source website’s terms, access rules, rate limits, and applicable robots guidance. The system must not bypass login, paywalls, CAPTCHA, or access controls.
- A failed connector must not prevent other connectors from running or make unverified data publicly visible.
- External registration remains on the organizer’s official platform; JamHub records only its own participation-tracking state.

## 3.5 Dependencies

- PHP runtime and required extensions supported by Laravel 13.
- MySQL service and a configured database account.
- Network access to the Bootstrap CDN and selected external event sources.
- Availability and permission of external APIs/pages for each connector.
- A scheduler process/cron configuration for daily synchronization.
- A Git repository for source-code version control.

# 4. Business Rules

## Business Rules

| ID | Rule |
| --- | --- |
| BR-01 | Global roles are Admin and Member. Ketua Tim is a status/relationship within a particular team, not a global role. |
| BR-02 | The user who creates a team becomes its initial Team Captain. |
| BR-03 | Team leadership can be transferred to another existing active team member. Transfer authorization and audit details shall be enforced by the application. |
| BR-04 | A Member may belong to multiple teams. |
| BR-05 | For the same opportunity, a Member may participate as part of at most one team. Membership in several teams is not itself prohibited. |
| BR-06 | Each recruitment vacancy is associated with exactly one development role and has a defined slot capacity. |
| BR-07 | Only the Team Captain of the relevant team may accept or reject an application for that team’s vacancy. |
| BR-08 | A user may not submit a new application to a recruitment vacancy when that vacancy is full. |
| BR-09 | Capacity must be checked again at acceptance time inside a database transaction using a row-level update lock (for example, lockForUpdate) on the relevant recruitment/capacity record. |
| BR-10 | A rejected applicant may apply again to the same vacancy while it remains open and has available slots. The new application must create a new record; the rejected record is retained. |
| BR-11 | The internal opportunity registration flow requires approval by an authorized Admin/panitia before it is considered approved. |
| BR-12 | External opportunity registration takes place on the organizer’s official platform. JamHub must not represent a redirect/click as confirmed external registration. |
| BR-13 | External event synchronization is scheduled daily. Admin can initiate a manual synchronization. |
| BR-14 | Imported external opportunity data must retain provenance, including source and source URL, and must be verified before publication. |
| BR-15 | Opportunity categories are Game Jam, Competition, Workshop, and Volunteer Opportunity. |
| BR-16 | Each opportunity must declare whether participation is individual, team-based, or both; allowed modes must be shown to users. |

Note: BR-10 to BR-16 include operational details that are consistent with the chosen baseline. Where an implementation detail is not yet confirmed, it is called out in Section 12 rather than silently treated as final.

# 5. Functional Requirements

Priority definitions: P0 = required for MVP acceptance; P1 = desirable if time permits; P2 = future enhancement. Each requirement is written as a system capability and will be refined into detailed test cases during implementation.

## Functional Requirements

| ID | Module | Requirement | Priority |
| --- | --- | --- | --- |
| FR-AUTH-01 | Authentication | The system shall allow a Member to register using the fields approved for the MVP. | P0 |
| FR-AUTH-02 | Authentication | The system shall allow registered users to log in and log out using secure session-based authentication. | P0 |
| FR-AUTH-03 | Authorization | The system shall restrict Admin-only functions to users with the Admin role. | P0 |
| FR-AUTH-04 | Authorization | The system shall enforce team-captain permissions per team, independently of the user’s global Member role. | P0 |
| FR-PROF-01 | Profile | The system shall allow a Member to view and update their profile information. | P0 |
| FR-PROF-02 | Skills | The system shall allow a Member to associate one or more skills with their profile. | P0 |
| FR-PROF-03 | Skills | The system shall allow the application to display skills when a member explores team recruitment. | P0 |
| FR-OPP-01 | Discovery | The system shall store opportunities in four categories: Game Jam, Competition, Workshop, and Volunteer Opportunity. | P0 |
| FR-OPP-02 | Discovery | The system shall display a searchable and filterable list of published opportunities. | P0 |
| FR-OPP-03 | Discovery | The system shall allow users to view an opportunity detail page containing organizer, description, dates, format, location, eligibility, deadline, and registration route when available. | P0 |
| FR-OPP-04 | Discovery | The system shall allow an authenticated Member to bookmark and remove bookmarks for opportunities. | P1 |
| FR-SRC-01 | Event Sources | The system shall maintain a catalog of external event sources, including source name, base URL, connector type, and active/inactive state. | P0 |
| FR-SRC-02 | Synchronization | The system shall execute configured external-source synchronization automatically once per day. | P0 |
| FR-SRC-03 | Synchronization | The system shall allow an authorized Admin to trigger a manual synchronization. | P0 |
| FR-SRC-04 | Synchronization | The system shall record synchronization start/end time, source, result, and error summary for each run. | P0 |
| FR-SRC-05 | Ingestion | The system shall use an official API/feed where available and permitted; otherwise it may use a compliant public-page connector where allowed. | P0 |
| FR-SRC-06 | Normalization | The system shall map imported records to a common opportunity format before publication. | P0 |
| FR-SRC-07 | Deduplication | The system shall identify likely duplicate external records using source identifiers and/or normalized URL/title/date signals, and allow administrative review of uncertain matches. | P0 |
| FR-SRC-08 | Verification | Imported external opportunities shall not be publicly published until they meet the configured verification rule. | P0 |
| FR-SRC-09 | Fallback | The system shall permit an authorized Admin to add or correct an opportunity manually when an external connector is unavailable or incomplete. | P0 |
| FR-SRC-10 | Suggestions | The system may allow Members to suggest an external opportunity for Admin review. | P1 |
| FR-TEAM-01 | Team Management | The system shall allow a Member to create a team and assign the creator as its initial Team Captain. | P0 |
| FR-TEAM-02 | Team Management | The system shall allow authorized team management actions such as editing team information and viewing the team roster. | P0 |
| FR-TEAM-03 | Team Management | The system shall allow the current Team Captain to transfer captaincy to another active member of the same team. | P0 |
| FR-TEAM-04 | Membership | The system shall allow a Member to belong to multiple teams, subject to the one-team-per-opportunity rule. | P0 |
| FR-ROLE-01 | Role Management | The system shall maintain a catalog of development roles relevant to game development. | P0 |
| FR-ROLE-02 | Role Management | The system shall allow an authorized Team Captain to assign or change development roles for team members. | P0 |
| FR-REC-01 | Recruitment | The system shall allow a Team Captain to create a recruitment vacancy for exactly one development role and a specified number of slots. | P0 |
| FR-REC-02 | Recruitment | The system shall prevent a Member from applying to a vacancy that is not open or has no available slots. | P0 |
| FR-REC-03 | Recruitment | The system shall allow a Member to submit an application to an eligible open vacancy. | P0 |
| FR-REC-04 | Recruitment | The system shall allow only the relevant Team Captain to accept or reject an application. | P0 |
| FR-REC-05 | Recruitment | When an application is accepted, the system shall re-check capacity and apply the acceptance, membership, and role assignment changes atomically. | P0 |
| FR-REC-06 | Recruitment | The system shall permit reapplication after rejection by creating a new application record and retaining the previous record. | P0 |
| FR-REC-07 | Recruitment | The system shall prevent duplicate active/pending applications by the same Member to the same vacancy. | P0 - proposed; validate |
| FR-PART-01 | Participation | The system shall support individual, team-based, or both participation modes as configured for an opportunity. | P0 |
| FR-PART-02 | Internal Registration | The system shall allow a Member to submit an individual registration for an internal opportunity through JamHub. | P0 |
| FR-PART-03 | Internal Registration | The system shall allow an eligible Team Captain to submit a team registration for an internal opportunity through JamHub when team participation is permitted. | P0 |
| FR-PART-04 | Internal Approval | The system shall store internal registrations with a pending-review status until an authorized Admin/panitia approves or rejects them. | P0 |
| FR-PART-05 | External Registration | The system shall direct the user to the organizer’s official registration URL for external opportunities. | P0 |
| FR-PART-06 | External Tracking | The system shall distinguish a user’s recorded intent or self-reported external registration from an organizer-verified registration. | P0 |
| FR-PART-07 | Participation Rule | The system shall prevent a Member from being recorded as participating in the same opportunity through more than one team. | P0 |
| FR-PART-08 | Participation History | The system shall allow a Member to view their own participation history and relevant status. | P0 |
| FR-ADMIN-01 | Administration | The system shall allow Admin to create, edit, publish, unpublish, and archive opportunities according to their state and permissions. | P0 |
| FR-ADMIN-02 | Administration | The system shall allow Admin to review and decide internal registration requests. | P0 |
| FR-ADMIN-03 | Administration | The system shall allow Admin to review imported opportunity records and verify them before publication. | P0 |
| FR-ADMIN-04 | Administration | The system shall display synchronization history and connector errors to Admin. | P1 |
| FR-DASH-01 | Dashboard | The system should display useful summary counts for opportunities, teams, registrations, and recruitment activity. | P1 |

# 6. Key Business Workflows

## 6.1 External Opportunity Synchronization

- The daily scheduler or an Admin manual action starts a synchronization run.
- The system activates each enabled connector independently.
- A connector retrieves information from its configured source using an allowed API/feed or public-page method.
- The connector records the source response outcome and extracts candidate event fields.
- The normalization layer maps the candidate to the common opportunity structure.
- The deduplication step identifies exact or potential matches.
- New or changed candidates are stored as external records and linked to an opportunity record when appropriate.
- An authorized Admin reviews candidates requiring verification.
- Only verified and published opportunities appear in Member discovery.
- The system stores per-source and per-run outcomes; one connector failure does not stop other connectors.

## 6.2 Team Recruitment

- A Team Captain creates a vacancy with one development role, slot capacity, description, and optional deadline.
- A Member views the vacancy and submits an application if the vacancy is open and capacity is available.
- The application is stored as pending.
- Only the Team Captain of that team can review the application.
- On acceptance, the system begins a database transaction and locks the relevant recruitment/capacity row.
- The system rechecks vacancy status, remaining slots, applicant eligibility, and membership constraints.
- If all checks pass, the system records acceptance, creates/activates team membership, assigns the vacancy role, and updates the vacancy state in one transaction.
- If capacity has been consumed, acceptance is rejected safely; any automatic expiration of other pending applications is subject to validation of the proposed status policy.
- If an application is rejected, its history remains. The Member may submit a new application while the vacancy remains open and has capacity.

## 6.3 Internal Opportunity Registration

- A Member or Team Captain selects an internal opportunity and the allowed participation mode.
- The applicant completes the JamHub registration form.
- The system validates eligibility, required fields, capacity rules (if configured), and team/member conflicts.
- The system stores the request with a pending-review status.
- An authorized Admin/panitia reviews the request.
- The reviewer approves or rejects the request; the decision and timestamp are stored.
- The applicant can view the latest status in JamHub.

## 6.4 External Opportunity Registration Tracking

- A Member or Team Captain selects an external opportunity.
- JamHub displays the organizer, official registration link, eligibility, and relevant deadline.
- The user opens the official organizer page.
- JamHub may record that the official link was opened and may allow the user to self-report their registration or attendance.
- JamHub labels self-reported information separately from any organizer-verified status.

# 7. Conceptual Data Requirements

The following is a conceptual entity inventory, not the final ERD or migration specification. Entities may be merged, split, or renamed after normalization and workflow modeling.

## Conceptual Entity Inventory

| Candidate entity | Purpose |
| --- | --- |
| users | Account and user profile records. |
| skills | Reference catalog of member skills. |
| user_skills | Association between users and skills. |
| organizers | Organizations or parties responsible for opportunities. |
| opportunities | Normalized record for Game Jam, Competition, Workshop, and Volunteer Opportunity. |
| event_sources | External source catalog and connector configuration. |
| external_event_records | Source-specific raw/normalized references, source IDs, source URLs, and detected updates. |
| event_sync_logs | Execution history and result of automatic/manual synchronization. |
| teams | Persistent team identity and team captain reference. |
| team_members | Membership records connecting users to teams. |
| development_roles | Catalog of game-development roles. |
| team_member_roles | Role assignments for members within a team. |
| team_recruitments | Team vacancy, one role per vacancy, and slot capacity. |
| recruitment_applications | Individual applications and their history/status. |
| opportunity_participations | Internal/external participation registration record for an individual or a team. |
| participation_members | Roster snapshot/association for members included in a team participation, if confirmed in ERD. |
| event_bookmarks | Member bookmarks for opportunities. |
| event_suggestions | Member-submitted opportunity suggestions for Admin review. |

## 7.1 Data Integrity

- Use primary keys and foreign keys for relational integrity.
- Apply unique constraints where business rules require uniqueness (for example, one active participation team per member per opportunity). The exact constraint strategy depends on the final schema.
- Preserve historical recruitment applications; reapplication creates a new record.
- Store source provenance and last-checked timestamps for imported opportunities.
- Store internal approval decisions with reviewer identity and timestamps.
- Use transactions and pessimistic row locking for capacity-sensitive recruitment acceptance.
- Store datetimes consistently and display them using the configured application timezone.

# 8. External Interface Requirements

## 8.1 External Event Sources

## 8.1 External Event Sources

| Source | URL | Relevant category | Implementation note |
| --- | --- | --- | --- |
| itch.io — GameJam+ 26/27 Indonesia | https://itch.io/jam/gamejamplusid26 | Game Jam | Candidate source; verify allowed access method and page structure. |
| GameJamPlus Official | https://www.gamejamplus.com/ | Game Jam / Competition | Official organizer information; connector feasibility to be assessed. |
| Checkpoint Game Jam — itch.io | https://itch.io/jam/checkpoint-game-jam | Game Jam | Candidate source; verify page structure, availability, and eligibility fields. |
| Global Game Jam Surabaya 2026 | https://globalgamejam.org/jam-sites/2026/global-game-jam-surabaya-2026 | Game Jam | Candidate local source; historical page may be used for test fixtures, not assumed active. |
| Dicoding Events | https://www.dicoding.com/events/35 | Competition / Workshop | Candidate event directory; exact endpoint/page access and event filtering to be validated. |
| Indorelawan — GameJam+ Volunteer | https://www.indorelawan.org/activity/PWRF/gamejam-operational-volunteer | Volunteer | Candidate volunteer source; verify current availability and page access before building connector. |

## 8.2 Integration Strategy

- API-first: use an official API or feed when the provider offers one and permits the intended use.
- Scraping fallback: parse public pages only where permitted by the source terms and access rules.
- Use Laravel HTTP Client for outbound HTTP requests and source-specific PHP parsing/normalization.
- Do not bypass authentication, paywalls, CAPTCHA, rate limits, or technical access restrictions.
- Configure request timeouts, controlled retries, and per-source failure logs.
- Use source identifiers and canonical URLs where available to support deduplication.
- Keep an Admin manual-add/edit path for sources without a viable automatic connector.

## 8.3 Synchronization Schedule

Synchronization shall run once per day. Admin shall also be able to trigger a manual run. The exact daily execution time and timezone are to be confirmed. The development environment may use Laravel’s scheduler worker; deployment must provide the scheduler trigger required by Laravel.

## 8.4 Internal and External Registration Interfaces

- Internal opportunity: the registration form and request record are handled by JamHub; the request remains pending until an authorized Admin/panitia decision.
- External opportunity: JamHub displays the official registration URL and redirects the user to the organizer’s platform.
- External status in JamHub is based on the level of evidence available; a link click or user self-report must not be labeled organizer-confirmed.

# 9. Non-Functional Requirements

## Non-Functional Requirements

| ID | Category | Requirement |
| --- | --- | --- |
| NFR-SEC-01 | Security | All protected routes and actions shall enforce server-side authentication and authorization. |
| NFR-SEC-02 | Security | Passwords shall be stored using a secure password hashing mechanism; plaintext passwords shall never be stored. |
| NFR-SEC-03 | Security | Forms shall use CSRF protection and server-side validation. Output rendered in Blade shall be escaped unless a specific trusted-safe rendering path is justified. |
| NFR-SEC-04 | Security | Secrets and environment-specific credentials shall not be committed to the Git repository. |
| NFR-DATA-01 | Integrity | Capacity-sensitive recruitment acceptance shall use a database transaction and row-level locking. |
| NFR-DATA-02 | Integrity | Failed multi-step business transactions shall not leave partially applied membership, role, or participation changes. |
| NFR-REL-01 | Reliability | A failure in one event-source connector shall be logged and shall not block synchronization attempts for other sources. |
| NFR-REL-02 | Reliability | Synchronization shall be safe to rerun; repeated import of the same source record should not create duplicate opportunity records. |
| NFR-USE-01 | Usability | The interface shall display clear statuses, validation messages, and next actions. |
| NFR-USE-02 | Responsive UI | Core pages shall remain usable on common desktop and mobile viewport sizes. |
| NFR-MAINT-01 | Maintainability | External source connectors shall be separated so that a source-specific change does not require rewriting the entire event discovery module. |
| NFR-MAINT-02 | Maintainability | Business logic shall be separated from presentation templates; Blade views should not contain complex database/business operations. |
| NFR-COMP-01 | Compatibility | The application shall be implemented using Laravel 13 and PHP 8.3 or higher. |
| NFR-COMP-02 | Compatibility | The frontend shall not require Node.js, NPM, or a JavaScript build pipeline. |
| NFR-PRIV-01 | Privacy | The system shall collect only profile and participation data necessary for the stated features. Sensitive or unnecessary personal data should not be collected. |
| NFR-OBS-01 | Observability | Admin shall be able to inspect the outcome and timestamp of synchronization runs; technical logs shall not expose secrets. |

Proposed performance target for validation: under the expected UAS demonstration dataset and local development environment, standard discovery/list pages should respond within approximately 3 seconds under normal load. This is a proposed target, not a measured guarantee.

# 10. User Interface Requirements

## User Interface Requirements

| ID | Requirement |
| --- | --- |
| UI-01 | Use a consistent shared layout for public/member/admin pages, with role-appropriate navigation. |
| UI-02 | Display the four opportunity categories using clear labels and filters. |
| UI-03 | Opportunity detail pages shall display source, organizer, date/time, delivery mode, location, deadline, eligibility/minimum age where supplied, participation mode, and official registration URL. |
| UI-04 | Team pages shall display captain, members, and each member’s assigned development role. |
| UI-05 | Recruitment pages shall display role, slot capacity, availability, deadline if configured, and application status. |
| UI-06 | Internal registration pages shall display pending-review, approved, or rejected status clearly. |
| UI-07 | External registration pages shall clearly indicate that official registration is handled by the external organizer. |
| UI-08 | Admin pages shall distinguish imported/unverified records from verified/published opportunities. |
| UI-09 | Use Bootstrap 5 CDN, Custom CSS, HTML, Blade, and only the JavaScript needed for UI interactions. |

# 11. MVP Acceptance Criteria

## MVP Acceptance Criteria

| ID | Acceptance test |
| --- | --- |
| AC-01 | A Member can register/log in and access Member-only functions; unauthorized access is denied. |
| AC-02 | Admin-only management routes cannot be accessed by a Member. |
| AC-03 | Discovery can list and filter all four opportunity categories. |
| AC-04 | An external opportunity record retains its source and official URL; unverified records are not publicly shown. |
| AC-05 | A scheduled daily synchronization and an Admin-triggered manual synchronization can both be executed and logged. |
| AC-06 | A connector failure is recorded without preventing the remaining enabled connectors from being attempted. |
| AC-07 | A Member can create a team and is automatically set as its initial captain. |
| AC-08 | The current captain can transfer leadership to an existing member; a non-captain cannot perform the transfer. |
| AC-09 | A member can be part of more than one team, but the same member cannot be registered on multiple teams for the same opportunity. |
| AC-10 | A recruitment vacancy has exactly one role and an explicit slot capacity. |
| AC-11 | Only the relevant captain can accept/reject applications. |
| AC-12 | Concurrent attempts to accept applicants for the final slot do not cause the vacancy capacity to be exceeded. |
| AC-13 | A rejected applicant can apply again and the previous application record remains available in history. |
| AC-14 | An internal registration is stored as pending review and can be approved/rejected by an authorized reviewer. |
| AC-15 | An external registration action directs the user to the official organizer URL and does not automatically mark the user as organizer-confirmed. |
| AC-16 | The app can be run using the selected Laravel/Blade stack without Node.js, NPM, or a frontend build process. |

# 12. Assumptions, Open Questions, and Validation

The following items are intentionally not treated as confirmed requirements. They must be validated with the project owner, actual source websites, or relevant GameKita/PENS stakeholders before the affected feature is finalized.

## Assumptions and Open Questions

| ID | Topic | Unvalidated assumption / question | Validation action |
| --- | --- | --- | --- |
| A-01 | Public browsing | Whether visitors can view opportunity listings/details without logging in. | Confirm public/member access policy. |
| A-02 | Panitia authorization | Global roles are Admin and Member; how a panitia member receives approval rights is not defined. | Decide whether MVP approval is Admin-only or uses event-level delegated permissions. |
| A-03 | Internal event ownership | Who may create/publish internal GameKita/PENS opportunities and how organizers are authorized. | Confirm Admin-only management or delegated event organizer permission. |
| A-04 | Internal registration capacity | Whether internal activities have capacity limits, waiting lists, cancellation rules, and required form fields. | Define per-opportunity capacity and waitlist behavior. |
| A-05 | Participation modes | The system supports individual, team, or both modes, but default mode by opportunity category is not fixed. | Set allowed modes per opportunity; do not assume all workshops/volunteer activities are individual. |
| A-06 | Recruitment context | Whether a team vacancy is general team recruitment or linked to a specific opportunity/Game Jam. | Decide whether team_recruitments references an opportunity or remains independent. |
| A-07 | Team roles per member | Whether one member may hold multiple development roles in the same team and whether one role is marked primary. | Confirm role cardinality before ERD finalization. |
| A-08 | Recruitment pending applications | Whether only one pending application per member per vacancy is allowed. | Treat FR-REC-07 as proposed pending validation. |
| A-09 | Vacancy full behavior | Whether pending applications automatically become expired when slots fill, or remain pending/closed for captain decision. | Confirm lifecycle and status transitions. |
| A-10 | Recruitment deadlines | Whether vacancy deadlines are mandatory and what occurs after deadline. | Confirm optional/required deadline and automatic closure rules. |
| A-11 | External connector feasibility | Not every listed source necessarily exposes a public API or permits automated extraction. | Test each connector separately; manual URL import/admin entry remains fallback. |
| A-12 | Connector schedule | Daily frequency is confirmed, but exact execution time and timezone are not. | Set time after environment/deployment is selected; default app timezone is proposed as Asia/Jakarta. |
| A-13 | Source updates and event identity | How to reconcile one event listed on multiple sources and how to handle conflicting dates/URLs. | Define canonical event matching and Admin conflict resolution. |
| A-14 | External participation evidence | How a Member’s external registration/attendance is verified. | MVP assumption: user self-report is labeled as self-reported unless organizer evidence is integrated. |
| A-15 | Participation roster snapshot | Whether team registration stores a snapshot of eligible team members at registration time. | Validate for historical accuracy and event eligibility. |
| A-16 | One-team-per-event enforcement | Whether enforcement is performed at team registration only or also when a member is added to a participating team. | Define enforcement point and how team roster changes are handled after registration. |
| A-17 | Leadership transfer audit | Whether the old captain, new captain, and transfer timestamp must be stored in a dedicated history table. | Recommend audit history; confirm MVP need. |
| A-18 | Opportunity status model | Exact lifecycle for draft, pending verification, published, registration closed, ongoing, completed, cancelled, and archived. | Finalize status transitions in state diagram. |
| A-19 | Timezone and event dates | Default timezone and treatment of source timezones for international events. | Proposed default Asia/Jakarta; preserve source timezone where available and store a normalized datetime. |
| A-20 | Notifications | Whether reminders and approval notifications are in-app, email, or omitted from MVP. | Confirm delivery channels and MVP scope. |
| A-21 | Member eligibility data | How age/eligibility restrictions are displayed and checked without collecting unnecessary personal data. | Decide self-attestation and fields only if required; always show organizer requirements. |
| A-22 | Database version/engine | MySQL version and storage engine are not yet selected. | Verify supported MySQL version and use a transactional engine such as InnoDB for row locking. |
| A-23 | Authentication method | Exact auth scaffolding/package is not selected under the no-Node constraint. | Choose a Blade/session-based implementation that does not require a frontend build step. |
| A-24 | Bootstrap CDN availability | Whether external CDN access is acceptable in the demo environment. | Keep local fallback option if connectivity is unreliable. |

# 13. Risks and Mitigations

## Risks and Mitigations

| ID | Risk | Mitigation |
| --- | --- | --- |
| R-01 | Source websites change page structure or block automated access. | Use separate connectors, monitor failures, and retain manual import/admin entry. |
| R-02 | Duplicate or inconsistent external event records. | Store source provenance, deduplicate conservatively, and require Admin review for uncertain matches. |
| R-03 | Concurrent recruitment acceptance exceeds slot capacity. | Lock the recruitment capacity row and perform checks/updates inside one transaction. |
| R-04 | Team membership changes create conflict with an already registered opportunity. | Define roster snapshot and revalidate one-team-per-opportunity constraints on membership/registration changes. |
| R-05 | Scope becomes too large for UAS timeline. | Prioritize MVP, limit automatic connectors to feasible sources, and keep advanced features out of scope. |
| R-06 | No Node.js constraint conflicts with default frontend scaffolding assumptions. | Use Blade templates and static CSS/JS assets; do not depend on Vite/NPM-generated frontend assets. |
| R-07 | Internal approval rights are unclear for panitia. | Resolve Admin vs delegated event-level approver permissions before implementing approval policies. |
| R-08 | CDN or network is unavailable during demo. | Prepare local copies/fallback assets if permitted, and verify offline/demo behavior before presentation. |

# 14. Implementation Notes and Technical References

## 14.1 Laravel 13 Technical Baseline

- Laravel 13 requires PHP 8.3 or higher; verify the PHP CLI runtime and required extensions before creating the project.
- Blade is included with Laravel and is appropriate for server-rendered views stored under resources/views.
- Use Laravel’s HTTP Client for API/public-page requests where suitable.
- Use Laravel Scheduler for daily synchronization and provide a manual Admin action that dispatches the same synchronization service/command.
- Use database transactions and pessimistic row locking for capacity-sensitive recruitment operations.
- No Node.js/NPM or Vite build workflow shall be introduced into the MVP.

## 14.2 Suggested Development Order

- Finalize SRS assumptions and acceptance criteria.
- Create Use Case Diagram, Activity Diagrams, and selected Sequence Diagrams.
- Normalize conceptual entities and finalize ERD/Data Dictionary.
- Create Figma design system and MVP page designs.
- Prepare CachyOS environment and create the Laravel 13 project without a frontend build dependency.
- Implement authentication/authorization, profile, and skills.
- Implement opportunity management and discovery.
- Implement one verified external connector, then add more connectors only after testing.
- Implement teams, captain transfer, recruitment, and role assignment.
- Implement internal approval and external participation tracking.
- Add automated/manual sync, testing, documentation, and demo data.

# 15. References

## References

| Reference | URL | Use in this SRS |
| --- | --- | --- |
| Laravel 13 Deployment | https://laravel.com/framework/docs/deployment | PHP minimum version and required extensions. |
| Laravel 13 Views | https://laravel.com/framework/docs/13.x/views | Server-rendered views and Blade integration. |
| Laravel 13 Blade Templates | https://laravel.com/framework/docs/13.x/blade. | Blade template behavior and components. |
| Laravel 13 HTTP Client | https://laravel.com/framework/docs/13.x/http-client | Outbound HTTP requests and response handling. |
| Laravel 13 Task Scheduling | https://laravel.com/framework/docs/13.x/scheduling | Daily scheduling and scheduler operation. |
| Laravel 13 Database Transactions | https://laravel.com/framework/docs/database | Database transaction behavior. |
| Laravel 13 Query Builder — Pessimistic Locking | https://laravel.com/framework/docs/13.x/queries | lockForUpdate and transaction guidance. |
| Laravel 13 Authorization | https://laravel.com/framework/docs/13.x/authorization | Gates and policies for server-side authorization. |

# Appendix A. Baseline Decisions Snapshot

## Appendix A — Baseline Decisions Snapshot

| Aspect | Decision |
| --- | --- |
| Project | GameKita JamHub — Game Development Opportunities & Team Collaboration Platform |
| OS | CachyOS / Arch Linux |
| Backend | Laravel 13; PHP 8.3 or higher |
| Database | MySQL |
| Frontend | Blade + Bootstrap 5 CDN + Custom CSS + optional Vanilla JavaScript |
| No Node | No Node.js, NPM, Vite, React, or Vue in MVP |
| AI workflow | ChatGPT, Claude Web, and Gemini Web; no AI coding agent |
| Global roles | Admin and Member; Team Captain is a team-level status |
| Opportunity categories | Game Jam, Competition, Workshop, Volunteer Opportunity |
| External sources | itch.io, GameJamPlus, Checkpoint Game Jam, Global Game Jam, Dicoding, Indorelawan |
| External sync | Daily automatic sync + Admin manual trigger |
| Team membership | A Member can belong to multiple teams, but participate in only one team per same opportunity |
| Recruitment | Captain-only decision; one role per vacancy with multiple slots; reject reapplication allowed as a new record; capacity check and row lock on acceptance |
| Internal registration | Through JamHub and pending Admin/panitia approval |
| External registration | Redirect to official organizer platform; JamHub records participation state |
| Development scope | MVP first; advanced capabilities deferred |

# GameKita JamHub — ERD & Data Dictionary v1.0

**Document ID:** GKJH-ERD-DD-001  
**Version:** 1.0  
**Date:** 23 November 2026  
**Status:** Final MVP data model proposal — open policy assumptions listed explicitly  
**Basis:** SRS v1.0, Use Case Description v1.0, Activity Diagram v1.0, Sequence Diagram v1.0

## 1. Tujuan dan Batasan

Dokumen ini menetapkan model data logis dan kamus data untuk GameKita JamHub. Model mencakup empat kategori opportunity, sumber event eksternal, sinkronisasi, profil/skills, tim, recruitment, serta partisipasi internal dan eksternal. Dokumen ini menjadi dasar ERD fisik dan migration Laravel 13.

**Makna “final” pada versi ini:** struktur MVP dan relasi tabel ditetapkan sebagai rancangan implementasi. Kebijakan yang masih terbuka di SRS tidak diubah secara diam-diam; keputusan desain sementara dan konsekuensinya ditandai pada Bagian 4 dan Bagian 8.

## 2. Ringkasan Model

| Domain | Tabel | Jumlah |
|---|---|---:|
| Identity & Access | users, skills, user_skills | 3 |
| Opportunity & External Sources | organizers, opportunities, event_sources, external_event_records, event_sync_runs, event_sync_logs, event_suggestions | 7 |
| Teams & Recruitment | teams, team_members, team_captain_transfers, development_roles, team_member_roles, team_recruitments, recruitment_applications | 7 |
| Participation & Discovery | opportunities, teams, users, opportunity_participations, participation_members, event_bookmarks | 6 |

**Jumlah tabel unik: 20.** Ini lebih dari batas minimum lima tabel UAS.

## 3. ERD Konseptual

![Conceptual Overview](ERD-00-Conceptual-Overview.png)

## 4. Keputusan Pemodelan dan Asumsi

| ID | Keputusan desain | Status / dampak |
|---|---|---|
| MD-01 | Satu tabel `opportunities` menyimpan Game Jam, Competition, Workshop, dan Volunteer Opportunity. | Keputusan desain model; memudahkan discovery lintas kategori. |
| MD-02 | `origin` membedakan internal dan external; `category` membedakan empat kategori. | Didasarkan pada baseline v1.1. |
| MD-03 | `event_sources` dan `external_event_records` memisahkan konfigurasi sumber dari setiap event yang ditemukan. | Menjaga provenance dan mendukung satu opportunity dari beberapa sumber. |
| MD-04 | `event_sync_runs` menyimpan satu eksekusi; `event_sync_logs` menyimpan hasil per sumber dalam run tersebut. | Mendukung run harian dan manual serta kegagalan parsial. |
| MD-05 | Ketua aktif disimpan pada `teams.captain_user_id`; transfer dicatat di `team_captain_transfers`. | Tabel audit direkomendasikan; A-17 masih perlu persetujuan. |
| MD-06 | `team_member_roles` mendukung beberapa role pada satu anggota tim. | Fleksibilitas sementara; A-07 perlu dikonfirmasi sebelum constraint final. |
| MD-07 | `team_recruitments.opportunity_id` nullable. NULL berarti lowongan umum; terisi berarti lowongan untuk opportunity tertentu. | Mengakomodasi A-06; keputusan apakah keduanya dibutuhkan masih perlu dikonfirmasi. |
| MD-08 | Slot terisi dihitung dari jumlah `recruitment_applications.status=accepted`, bukan counter tersimpan. | Menghindari counter drift; baris lowongan tetap dikunci sebelum count dan accept. Aplikasi accepted tetap mengonsumsi slot walau anggota kemudian keluar; kebijakan pembukaan ulang perlu divalidasi. |
| MD-09 | `active_application_key` unik digunakan untuk membatasi satu lamaran pending/accepted per pelamar per lowongan. | Implementasi yang disarankan untuk FR-REC-07 yang masih proposed (A-08). |
| MD-10 | `opportunity_participations` adalah header; `participation_members` menyimpan satu atau lebih peserta, termasuk snapshot roster tim. | Mendukung partisipasi individual dan team dengan satu struktur. A-15/A-16 masih perlu persetujuan. |
| MD-11 | `active_participation_key` unik di `participation_members` mencegah satu user punya lebih dari satu partisipasi aktif pada opportunity yang sama. | Implementasi yang disarankan untuk BR-05/FR-PART-07; definisi status aktif harus konsisten. |
| MD-12 | Review pendaftaran internal menunjuk ke `users` melalui `reviewed_by_user_id`; untuk MVP diasumsikan Admin sebagai reviewer sampai delegated panitia diputuskan. | A-02 masih terbuka; tidak ada role panitia global di schema. |
| MD-13 | Kapasitas opportunity dapat berupa jumlah entries atau participants. | Desain fleksibel; A-04 harus menentukan unit, waiting list, serta apakah pending menahan slot. |
| MD-14 | Status opportunity, status review, dan status pendaftaran dipisahkan sejauh model memungkinkan; transisi final tetap perlu state model. | A-18 masih terbuka; status enum di dictionary adalah proposal implementasi. |
| MD-15 | Event suggestion dan bookmark tetap disediakan tetapi dapat ditunda dari implementasi P0. | Bookmark P1; event suggestion P1 menurut SRS. |
| MD-16 | MySQL InnoDB menjadi target storage engine untuk transaksi dan row-level locking. | Versi MySQL target harus diverifikasi pada setup. |
| MD-17 | Jika anggota keluar setelah diterima melalui recruitment, slot dianggap tetap terpakai pada MVP; pembukaan ulang dilakukan melalui lowongan baru atau keputusan admin/ketua yang kelak ditambahkan. | Rekomendasi sementara; perlu konfirmasi agar perilaku vacancy tidak ambigu. |

## 5. ERD per Domain

### 5.1 Identity, Team, and Roles

![Identity and Team ERD](ERD-02-Identity-Team.png)

### 5.2 Opportunity and External Sources

![Opportunity and Sources ERD](ERD-03-Opportunity-Sources.png)

### 5.3 Recruitment

![Recruitment ERD](ERD-04-Recruitment.png)

### 5.4 Participation

![Participation ERD](ERD-05-Participation.png)

## 6. Relationship Matrix

| Parent | Child | Cardinality | Keterangan |
|---|---|---|---|
| `users` | `user_skills` | 1 : N | FK: user_id. Satu user dapat memiliki banyak skill association. |
| `skills` | `user_skills` | 1 : N | FK: skill_id. Satu skill dapat dipilih banyak user. |
| `organizers` | `opportunities` | 0..1 : N | FK: organizer_id. Satu organizer dapat menyelenggarakan banyak opportunity. |
| `users` | `opportunities` | 0..1 : N | FK: created_by_user_id. Admin/pembuat dapat membuat banyak opportunity; imported records dapat belum memiliki creator. |
| `event_sources` | `external_event_records` | 1 : N | FK: event_source_id. Satu sumber menghasilkan banyak external records. |
| `opportunities` | `external_event_records` | 0..1 : N | FK: opportunity_id. Satu opportunity kanonis dapat terhubung ke beberapa external records. |
| `users` | `event_sync_runs` | 0..1 : N | FK: triggered_by_user_id. Admin dapat memicu banyak manual sync runs; scheduled run tidak memiliki user pemicu. |
| `event_sync_runs` | `event_sync_logs` | 1 : N | FK: event_sync_run_id. Satu run memiliki log untuk setiap source yang dicoba. |
| `event_sources` | `event_sync_logs` | 1 : N | FK: event_source_id. Satu source dapat mempunyai banyak log lintas run. |
| `users` | `teams` | 1 : N | FK: created_by_user_id, captain_user_id. User membuat banyak tim dan/atau menjadi captain tim; dua FK memiliki makna berbeda. |
| `teams` | `team_members` | 1 : N | FK: team_id. Satu tim memiliki banyak anggota. |
| `users` | `team_members` | 1 : N | FK: user_id. Satu user dapat bergabung dengan banyak tim. |
| `users` | `team_members` | 0..1 : N | FK: invited_by_user_id. Satu user dapat bergabung dengan banyak tim. |
| `teams` | `team_captain_transfers` | 1 : N | FK: team_id. Satu tim memiliki riwayat transfer ketua. |
| `users` | `team_captain_transfers` | 1 : N | FK: previous_captain_user_id, new_captain_user_id, transferred_by_user_id. User dapat muncul sebagai ketua lama, ketua baru, atau pelaku transfer. |
| `team_members` | `team_member_roles` | 1 : N | FK: team_member_id. Satu membership dapat memiliki satu atau lebih role assignments. |
| `development_roles` | `team_member_roles` | 1 : N | FK: development_role_id. Satu role dapat diberikan ke banyak membership. |
| `users` | `team_member_roles` | 1 : N | FK: assigned_by_user_id. User dapat menjadi penetap role anggota. |
| `teams` | `team_recruitments` | 1 : N | FK: team_id. Satu tim dapat membuka banyak lowongan. |
| `opportunities` | `team_recruitments` | 0..1 : N | FK: opportunity_id. Opportunity dapat menjadi target banyak lowongan; nullable untuk lowongan umum. |
| `development_roles` | `team_recruitments` | 1 : N | FK: development_role_id. Satu development role dapat dicari oleh banyak lowongan. |
| `users` | `team_recruitments` | 1 : N | FK: created_by_user_id. Ketua/pembuat dapat membuka banyak lowongan. |
| `team_recruitments` | `recruitment_applications` | 1 : N | FK: team_recruitment_id. Satu lowongan menerima banyak lamaran historis. |
| `users` | `recruitment_applications` | 1 : N | FK: applicant_user_id. Satu user dapat mengirim banyak lamaran pada lowongan berbeda. |
| `users` | `recruitment_applications` | 0..1 : N | FK: reviewed_by_user_id. Satu user dapat mengirim banyak lamaran pada lowongan berbeda. |
| `opportunities` | `opportunity_participations` | 1 : N | FK: opportunity_id. Satu opportunity memiliki banyak catatan partisipasi. |
| `teams` | `opportunity_participations` | 0..1 : N | FK: team_id. Team participation merujuk satu tim; individual participation tidak mengisi team_id. |
| `users` | `opportunity_participations` | 1 : N | FK: created_by_user_id. User membuat pendaftaran atau memutuskan review internal. |
| `users` | `opportunity_participations` | 0..1 : N | FK: reviewed_by_user_id. User membuat pendaftaran atau memutuskan review internal. |
| `opportunity_participations` | `participation_members` | 1 : N | FK: opportunity_participation_id. Satu partisipasi memiliki satu peserta untuk individual atau banyak anggota untuk tim. |
| `opportunities` | `participation_members` | 1 : N | FK: opportunity_id. Relasi ini mendukung unique active participation per opportunity/user. |
| `users` | `participation_members` | 1 : N | FK: user_id. Satu user memiliki banyak riwayat keikutsertaan. |
| `users` | `event_bookmarks` | 1 : N | FK: user_id. Satu user dapat menyimpan banyak opportunity. |
| `opportunities` | `event_bookmarks` | 1 : N | FK: opportunity_id. Satu opportunity dapat di-bookmark banyak user. |
| `users` | `event_suggestions` | 1 : N | FK: suggested_by_user_id. Satu user dapat mengirim banyak usulan. |
| `users` | `event_suggestions` | 0..1 : N | FK: reviewed_by_user_id. Satu user dapat mengirim banyak usulan. |
| `opportunities` | `event_suggestions` | 0..1 : N | FK: opportunity_id. Usulan yang diterima dapat ditautkan ke opportunity. |

## 7. Data Dictionary

### 7.1 `users` — Identity & Access

Menyimpan akun pengguna, kredensial, role global, dan atribut profil dasar. Ketua Tim bukan role global; status ketua ditentukan pada relasi tim.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas unik pengguna. |
| `name` | `VARCHAR(120)` | Tidak | - | Nama tampilan pengguna. |
| `email` | `VARCHAR(190)` | Tidak | UQ | Alamat email untuk login; harus unik. |
| `email_verified_at` | `TIMESTAMP` | Ya | - | Waktu verifikasi email; mekanisme verifikasi masih perlu diputuskan. |
| `password` | `VARCHAR(255)` | Tidak | - | Password hash; tidak pernah menyimpan plaintext. |
| `global_role` | `ENUM('admin','member')` | Tidak | IDX | Role global pengguna. Nilai awal member; admin diberikan melalui proses administrasi. |
| `bio` | `TEXT` | Ya | - | Deskripsi singkat anggota. |
| `avatar_path` | `VARCHAR(255)` | Ya | - | Path file avatar pada storage; bukan URL file eksternal mentah. |
| `portfolio_url` | `VARCHAR(2048)` | Ya | - | Tautan portofolio anggota. |
| `is_active` | `BOOLEAN` | Tidak | IDX | Menandai apakah akun dapat digunakan. |
| `remember_token` | `VARCHAR(100)` | Ya | - | Token remember-me Laravel. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu pembuatan record. |
| `updated_at` | `TIMESTAMP` | Ya | - | Waktu perubahan terakhir. |

**Indexes / constraints:** UNIQUE(email); INDEX(global_role, is_active).

**Design notes:**
- Atribut profil di atas merupakan profil minimum yang disarankan. Field institusi, program studi, kontak, dan verifikasi akun belum diwajibkan SRS.
- Panitia belum menjadi role global; delegated permission A-02 belum dimodelkan sebagai role tersendiri.

### 7.2 `skills` — Identity & Access

Katalog keahlian yang dapat dipilih anggota, misalnya Game Programming, Game Design, 2D Art, 3D Modeling, dan Audio Composing.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas keahlian. |
| `name` | `VARCHAR(100)` | Tidak | UQ | Nama keahlian. |
| `slug` | `VARCHAR(120)` | Tidak | UQ | Identifier URL-friendly. |
| `description` | `TEXT` | Ya | - | Penjelasan keahlian. |
| `is_active` | `BOOLEAN` | Tidak | IDX | Menentukan apakah skill tersedia untuk dipilih. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu pembuatan. |
| `updated_at` | `TIMESTAMP` | Ya | - | Waktu perubahan terakhir. |

**Indexes / constraints:** UNIQUE(name); UNIQUE(slug); INDEX(is_active).

**Design notes:**
- Tingkat kemahiran, bukti skill, dan sistem endorsement tidak dimasukkan ke MVP karena belum ditetapkan dalam SRS.

### 7.3 `user_skills` — Identity & Access

Tabel penghubung many-to-many antara pengguna dan katalog keahlian.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `user_id` | `BIGINT UNSIGNED` | Tidak | PK, FK | Mengacu ke users.id. |
| `skill_id` | `BIGINT UNSIGNED` | Tidak | PK, FK | Mengacu ke skills.id. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu skill ditambahkan ke profil. |

**Indexes / constraints:** PRIMARY KEY(user_id, skill_id); INDEX(skill_id).

**Design notes:**
- Composite primary key mencegah anggota menambahkan skill yang sama lebih dari sekali.

### 7.4 `organizers` — Opportunity & Sources

Menyimpan organisasi atau pihak penyelenggara opportunity, baik internal GameKita/PENS maupun eksternal.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas penyelenggara. |
| `name` | `VARCHAR(180)` | Tidak | IDX | Nama penyelenggara. |
| `organizer_type` | `ENUM('internal','external')` | Tidak | IDX | Klasifikasi penyelenggara. |
| `website_url` | `VARCHAR(2048)` | Ya | - | Website resmi penyelenggara. |
| `description` | `TEXT` | Ya | - | Deskripsi penyelenggara. |
| `contact_email` | `VARCHAR(190)` | Ya | - | Email kontak publik bila tersedia. |
| `is_active` | `BOOLEAN` | Tidak | IDX | Status aktif penyelenggara. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu pembuatan. |
| `updated_at` | `TIMESTAMP` | Ya | - | Waktu perubahan terakhir. |

**Indexes / constraints:** INDEX(organizer_type, is_active).

**Design notes:**
- Data kontak hanya disimpan jika memang diperlukan dan tersedia secara publik.

### 7.5 `opportunities` — Opportunity & Sources

Entitas utama untuk empat kategori: Game Jam, Competition, Workshop, dan Volunteer Opportunity; menampung data internal maupun eksternal yang telah dinormalisasi.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas opportunity. |
| `organizer_id` | `BIGINT UNSIGNED` | Ya | FK | Penyelenggara; mengacu ke organizers.id. |
| `created_by_user_id` | `BIGINT UNSIGNED` | Ya | FK | Admin/pengguna yang memasukkan atau membuat record; null dapat dipakai untuk ingestion otomatis sebelum atribusi admin. |
| `origin` | `ENUM('internal','external')` | Tidak | IDX | Asal opportunity. |
| `category` | `ENUM('game_jam','competition','workshop','volunteer')` | Tidak | IDX | Kategori opportunity. |
| `title` | `VARCHAR(220)` | Tidak | - | Judul opportunity. |
| `slug` | `VARCHAR(240)` | Tidak | UQ | Identifier URL-friendly. |
| `description` | `LONGTEXT` | Ya | - | Deskripsi lengkap. |
| `location_name` | `VARCHAR(180)` | Ya | - | Nama venue, kota, atau lokasi online. |
| `location_address` | `VARCHAR(255)` | Ya | - | Alamat lokasi bila relevan. |
| `country_code` | `CHAR(2)` | Ya | IDX | Kode negara ISO 3166-1 alpha-2 bila diketahui. |
| `delivery_mode` | `ENUM('online','offline','hybrid')` | Tidak | IDX | Format pelaksanaan. |
| `participation_mode` | `ENUM('individual','team','both')` | Tidak | IDX | Mode partisipasi yang diperbolehkan. |
| `start_at` | `DATETIME` | Ya | IDX | Tanggal dan waktu mulai. |
| `end_at` | `DATETIME` | Ya | - | Tanggal dan waktu selesai. |
| `source_timezone` | `VARCHAR(64)` | Ya | - | Zona waktu lokal dari sumber jika tersedia; default aplikasi masih TBD. |
| `registration_open_at` | `DATETIME` | Ya | - | Waktu mulai pendaftaran jika diketahui. |
| `registration_deadline` | `DATETIME` | Ya | IDX | Batas akhir pendaftaran jika diketahui. |
| `capacity_limit` | `INT UNSIGNED` | Ya | - | Batas kapasitas; null berarti tidak ditentukan. |
| `capacity_basis` | `ENUM('entries','participants')` | Ya | - | Satuan kapasitas: jumlah pendaftaran atau jumlah individu. Keputusan A-04 masih perlu divalidasi. |
| `minimum_age` | `TINYINT UNSIGNED` | Ya | - | Batas usia minimum dari penyelenggara bila tersedia. |
| `official_registration_url` | `VARCHAR(2048)` | Ya | - | URL resmi pendaftaran eksternal; tidak digunakan untuk mengklaim pendaftaran telah sukses. |
| `status` | `ENUM('draft','pending_verification','published','unpublished','completed','cancelled','archived')` | Tidak | IDX | Status pengelolaan/publikasi dan siklus opportunity; state machine rinci A-18 perlu divalidasi. |
| `published_at` | `DATETIME` | Ya | - | Waktu publikasi. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu pembuatan record. |
| `updated_at` | `TIMESTAMP` | Ya | - | Waktu perubahan terakhir. |

**Indexes / constraints:** UNIQUE(slug); INDEX(origin, category, status); INDEX(start_at, registration_deadline); INDEX(organizer_id); INDEX(participation_mode, delivery_mode).

**Design notes:**
- Model menggabungkan data empat kategori dalam satu tabel agar discovery dan filter seragam.
- capacity_limit dan capacity_basis disiapkan untuk mendukung konfigurasi event; unit kapasitas dan waiting list A-04 belum menjadi keputusan final.
- status menggabungkan status publikasi dan event secara praktis untuk MVP; transisi final perlu state diagram A-18.
- Untuk event eksternal, opportunity baru boleh tampil setelah diverifikasi dan dipublikasikan.

### 7.6 `event_sources` — Opportunity & Sources

Katalog sumber eksternal yang dapat disinkronkan, misalnya itch.io, GameJamPlus, Global Game Jam, Dicoding, dan Indorelawan.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas sumber. |
| `name` | `VARCHAR(160)` | Tidak | UQ | Nama platform/website/feed yang menjadi sumber data. |
| `base_url` | `VARCHAR(2048)` | Tidak | - | URL dasar sumber. |
| `connector_type` | `ENUM('api','feed','public_page','manual_import')` | Tidak | IDX | Metode connector yang digunakan. |
| `status` | `ENUM('active','inactive')` | Tidak | IDX | Status connector. |
| `last_checked_at` | `DATETIME` | Ya | - | Waktu terakhir sumber diperiksa. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu pembuatan. |
| `updated_at` | `TIMESTAMP` | Ya | - | Waktu perubahan terakhir. |

**Indexes / constraints:** UNIQUE(name); INDEX(status, connector_type).

**Design notes:**
- Event source adalah platform/website penyedia data (misalnya itch.io), bukan otomatis organizer event.
- Kredensial connector tidak disimpan sebagai plaintext di tabel ini. Jika suatu API memerlukan secret, gunakan konfigurasi rahasia yang sesuai.

### 7.7 `external_event_records` — Opportunity & Sources

Menyimpan jejak record yang ditemukan dari suatu sumber eksternal, termasuk URL asli, external ID, payload, dan hubungan ke opportunity kanonis.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas record eksternal. |
| `event_source_id` | `BIGINT UNSIGNED` | Tidak | FK | Sumber asal; mengacu ke event_sources.id. |
| `opportunity_id` | `BIGINT UNSIGNED` | Ya | FK | Opportunity JamHub yang terkait setelah normalisasi/matching. |
| `external_identifier` | `VARCHAR(191)` | Ya | - | ID record dari sumber jika tersedia. |
| `source_url` | `VARCHAR(2048)` | Tidak | - | URL halaman asli record. |
| `source_url_hash` | `CHAR(64)` | Tidak | UQ* | SHA-256 URL ternormalisasi untuk deduplikasi per sumber. |
| `canonical_url` | `VARCHAR(2048)` | Ya | - | URL kanonis bila sumber menyediakan. |
| `source_title` | `VARCHAR(255)` | Ya | - | Judul asli yang ditemukan. |
| `raw_payload` | `JSON` | Ya | - | Payload mentah yang relevan untuk audit/debug; jangan dirender sebagai HTML tepercaya. |
| `review_status` | `ENUM('candidate','needs_review','linked','rejected')` | Tidak | IDX | Status pemrosesan record eksternal. |
| `first_seen_at` | `DATETIME` | Tidak | - | Waktu pertama kali ditemukan. |
| `last_seen_at` | `DATETIME` | Tidak | - | Waktu terakhir ditemukan. |
| `last_synced_at` | `DATETIME` | Ya | - | Waktu terakhir berhasil diproses. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu pembuatan. |
| `updated_at` | `TIMESTAMP` | Ya | - | Waktu perubahan terakhir. |

**Indexes / constraints:** UNIQUE(event_source_id, source_url_hash); UNIQUE(event_source_id, external_identifier) jika external_identifier tidak null; INDEX(opportunity_id); INDEX(review_status).

**Design notes:**
- Tanda *: source_url_hash adalah hash URL hasil normalisasi; aplikasi harus membangunnya secara konsisten.
- Record dari beberapa sumber dapat menunjuk ke satu opportunity kanonis. Conflict matching A-13 tetap memerlukan review admin.

### 7.8 `event_sync_runs` — Opportunity & Sources

Mencatat satu eksekusi sinkronisasi, baik yang dijalankan scheduler harian maupun dipicu Admin secara manual.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas run sinkronisasi. |
| `trigger_type` | `ENUM('scheduled','manual')` | Tidak | IDX | Jenis pemicu. |
| `triggered_by_user_id` | `BIGINT UNSIGNED` | Ya | FK | Admin yang memicu secara manual; null untuk scheduler. |
| `status` | `ENUM('running','succeeded','partial_failed','failed','skipped')` | Tidak | IDX | Status keseluruhan run. |
| `started_at` | `DATETIME` | Tidak | IDX | Waktu mulai. |
| `finished_at` | `DATETIME` | Ya | - | Waktu selesai. |
| `summary` | `TEXT` | Ya | - | Ringkasan hasil. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu record dibuat. |

**Indexes / constraints:** INDEX(trigger_type, started_at); INDEX(status, started_at).

**Design notes:**
- Satu run memiliki satu atau beberapa event_sync_logs, satu per sumber yang dicoba.

### 7.9 `event_sync_logs` — Opportunity & Sources

Mencatat hasil sinkronisasi setiap sumber dalam satu run agar kegagalan satu connector tidak menghilangkan hasil connector lain.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas log per sumber. |
| `event_sync_run_id` | `BIGINT UNSIGNED` | Tidak | FK | Run induk; mengacu ke event_sync_runs.id. |
| `event_source_id` | `BIGINT UNSIGNED` | Tidak | FK | Sumber yang diproses. |
| `status` | `ENUM('succeeded','partial_failed','failed','skipped')` | Tidak | IDX | Hasil connector. |
| `records_found` | `INT UNSIGNED` | Tidak | - | Jumlah kandidat ditemukan. |
| `records_created` | `INT UNSIGNED` | Tidak | - | Jumlah record baru. |
| `records_updated` | `INT UNSIGNED` | Tidak | - | Jumlah record diperbarui. |
| `records_linked` | `INT UNSIGNED` | Tidak | - | Jumlah record yang ditautkan ke opportunity kanonis. |
| `records_flagged` | `INT UNSIGNED` | Tidak | - | Jumlah record yang perlu review. |
| `error_summary` | `TEXT` | Ya | - | Ringkasan error yang tidak mengandung secret. |
| `started_at` | `DATETIME` | Tidak | - | Waktu mulai connector. |
| `finished_at` | `DATETIME` | Ya | - | Waktu selesai connector. |

**Indexes / constraints:** UNIQUE(event_sync_run_id, event_source_id); INDEX(event_source_id, started_at).

**Design notes:**
- Kredensial, token, atau isi header autentikasi tidak boleh dicatat pada error_summary.

### 7.10 `teams` — Teams & Recruitment

Menyimpan identitas tim pengembangan game dan ketua tim saat ini.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas tim. |
| `name` | `VARCHAR(140)` | Tidak | - | Nama tim. |
| `slug` | `VARCHAR(160)` | Tidak | UQ | Identifier URL-friendly. |
| `description` | `TEXT` | Ya | - | Deskripsi tim. |
| `created_by_user_id` | `BIGINT UNSIGNED` | Tidak | FK | Pengguna pembuat tim. |
| `captain_user_id` | `BIGINT UNSIGNED` | Tidak | FK | Ketua tim saat ini; harus merupakan anggota aktif tim menurut validasi aplikasi. |
| `status` | `ENUM('active','archived')` | Tidak | IDX | Status tim. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu pembuatan. |
| `updated_at` | `TIMESTAMP` | Ya | - | Waktu perubahan terakhir. |

**Indexes / constraints:** UNIQUE(slug); INDEX(captain_user_id); INDEX(status).

**Design notes:**
- Pembuat tim otomatis menjadi ketua awal.
- Foreign key captain_user_id memastikan user ada, tetapi aturan bahwa ketua harus anggota aktif tim tetap divalidasi oleh service/transaksi aplikasi; implementasi dapat menambah composite FK bila desain migrasi mengizinkan.

### 7.11 `team_members` — Teams & Recruitment

Mencatat keanggotaan pengguna dalam tim. Satu pengguna boleh mempunyai beberapa record keanggotaan di tim berbeda.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas keanggotaan. |
| `team_id` | `BIGINT UNSIGNED` | Tidak | FK | Tim terkait. |
| `user_id` | `BIGINT UNSIGNED` | Tidak | FK | Anggota terkait. |
| `status` | `ENUM('active','left')` | Tidak | IDX | Status keanggotaan. |
| `joined_at` | `DATETIME` | Tidak | - | Waktu bergabung. |
| `left_at` | `DATETIME` | Ya | - | Waktu keluar bila sudah tidak aktif. |
| `invited_by_user_id` | `BIGINT UNSIGNED` | Ya | FK | Pengguna yang mengundang/menambahkan anggota jika berlaku. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu pembuatan. |
| `updated_at` | `TIMESTAMP` | Ya | - | Waktu perubahan terakhir. |

**Indexes / constraints:** UNIQUE(team_id, user_id); INDEX(user_id, status); INDEX(team_id, status).

**Design notes:**
- Satu row per pasangan team-user; anggota yang keluar lalu bergabung kembali mengaktifkan row yang sama agar histori tidak terduplikasi.
- Tidak ada batasan satu tim global untuk anggota. Aturan satu tim per opportunity ditegakkan melalui participation_members.

### 7.12 `team_captain_transfers` — Teams & Recruitment

Audit riwayat perpindahan kepemimpinan tim, termasuk ketua lama, ketua baru, pelaku, dan waktu transfer.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas riwayat transfer. |
| `team_id` | `BIGINT UNSIGNED` | Tidak | FK | Tim yang mengalami transfer. |
| `previous_captain_user_id` | `BIGINT UNSIGNED` | Tidak | FK | Ketua sebelum transfer. |
| `new_captain_user_id` | `BIGINT UNSIGNED` | Tidak | FK | Ketua setelah transfer. |
| `transferred_by_user_id` | `BIGINT UNSIGNED` | Tidak | FK | Pengguna yang melakukan transfer; normalnya ketua lama. |
| `note` | `TEXT` | Ya | - | Catatan transfer bila diperlukan. |
| `transferred_at` | `DATETIME` | Tidak | IDX | Waktu transfer. |

**Indexes / constraints:** INDEX(team_id, transferred_at); INDEX(new_captain_user_id).

**Design notes:**
- Tabel ini dimasukkan sebagai rekomendasi audit untuk BR-03; kebutuhan audit table khusus A-17 masih perlu persetujuan.

### 7.13 `development_roles` — Teams & Recruitment

Katalog peran dalam pengembangan game, misalnya Game Programmer, Game Designer, Game Artist, Sound Designer, Game Producer, dan QA Tester.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas role. |
| `name` | `VARCHAR(120)` | Tidak | UQ | Nama role. |
| `slug` | `VARCHAR(140)` | Tidak | UQ | Identifier role. |
| `description` | `TEXT` | Ya | - | Deskripsi tanggung jawab. |
| `is_active` | `BOOLEAN` | Tidak | IDX | Ketersediaan role. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu pembuatan. |
| `updated_at` | `TIMESTAMP` | Ya | - | Waktu perubahan terakhir. |

**Indexes / constraints:** UNIQUE(name); UNIQUE(slug); INDEX(is_active).

**Design notes:**
- Katalog role berbeda dari skill: role adalah tanggung jawab pada tim, skill adalah kemampuan yang dimiliki pengguna.

### 7.14 `team_member_roles` — Teams & Recruitment

Mencatat satu atau lebih development role yang diberikan kepada suatu keanggotaan tim.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas assignment role. |
| `team_member_id` | `BIGINT UNSIGNED` | Tidak | FK | Keanggotaan tim yang menerima role. |
| `development_role_id` | `BIGINT UNSIGNED` | Tidak | FK | Role yang diberikan. |
| `assigned_by_user_id` | `BIGINT UNSIGNED` | Tidak | FK | Ketua tim yang menetapkan role. |
| `status` | `ENUM('active','inactive')` | Tidak | IDX | Status assignment. |
| `assigned_at` | `DATETIME` | Tidak | - | Waktu role diberikan. |
| `ended_at` | `DATETIME` | Ya | - | Waktu assignment dihentikan. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu record dibuat. |

**Indexes / constraints:** UNIQUE(team_member_id, development_role_id); INDEX(development_role_id, status).

**Design notes:**
- Model relasi disiapkan untuk mendukung lebih dari satu role per anggota. A-07 belum diputuskan; bila kebijakan akhirnya satu role per anggota, constraint bisnis perlu diperketat.
- Tidak ada primary role di MVP sampai kebutuhan primary-role diputuskan.

### 7.15 `team_recruitments` — Teams & Recruitment

Menyimpan lowongan anggota tim. Setiap lowongan terkait tepat satu development role dan mempunyai jumlah slot.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas lowongan. |
| `team_id` | `BIGINT UNSIGNED` | Tidak | FK | Tim yang membuka lowongan. |
| `opportunity_id` | `BIGINT UNSIGNED` | Ya | FK | Opportunity yang dituju; null berarti lowongan umum tim. A-06 masih perlu divalidasi. |
| `development_role_id` | `BIGINT UNSIGNED` | Tidak | FK | Satu role yang dicari pada lowongan. |
| `created_by_user_id` | `BIGINT UNSIGNED` | Tidak | FK | Ketua tim pembuat lowongan. |
| `description` | `TEXT` | Ya | - | Deskripsi kebutuhan dan kualifikasi. |
| `slots_total` | `SMALLINT UNSIGNED` | Tidak | - | Total slot yang tersedia; harus lebih dari nol. |
| `deadline_at` | `DATETIME` | Ya | - | Batas lamaran jika ditetapkan. |
| `status` | `ENUM('draft','open','filled','closed','cancelled')` | Tidak | IDX | Status lowongan. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu pembuatan. |
| `updated_at` | `TIMESTAMP` | Ya | - | Waktu perubahan terakhir. |

**Indexes / constraints:** INDEX(team_id, status); INDEX(opportunity_id, status); INDEX(development_role_id).

**Design notes:**
- Satu vacancy = satu development role.
- opportunity_id nullable memungkinkan dua pola: lowongan umum atau khusus satu opportunity. Ini keputusan desain fleksibel untuk A-06, bukan keputusan requirement yang sudah disahkan.
- Jumlah slot terisi dihitung dari aplikasi berstatus accepted; jangan menyimpan counter terpisah pada MVP agar tidak terjadi drift. Penerimaan tetap mengunci row lowongan sebelum menghitung ulang.
- Saat jumlah accepted mencapai slots_total, status dapat berubah menjadi filled. Kebijakan aplikasi pending lain ketika filled (A-09) belum ditentukan; jangan auto-expire tanpa persetujuan.

### 7.16 `recruitment_applications` — Teams & Recruitment

Menyimpan riwayat lamaran anggota ke lowongan tim, termasuk keputusan ketua. Riwayat rejected tidak ditimpa ketika anggota melamar ulang.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas lamaran. |
| `team_recruitment_id` | `BIGINT UNSIGNED` | Tidak | FK | Lowongan yang dilamar. |
| `applicant_user_id` | `BIGINT UNSIGNED` | Tidak | FK | Pengguna pelamar. |
| `message` | `TEXT` | Ya | - | Pesan atau motivasi pelamar. |
| `portfolio_url` | `VARCHAR(2048)` | Ya | - | Tautan portofolio yang disertakan untuk lamaran. |
| `status` | `ENUM('pending','accepted','rejected')` | Tidak | IDX | Status lamaran. |
| `reviewed_by_user_id` | `BIGINT UNSIGNED` | Ya | FK | Ketua tim yang mengambil keputusan. |
| `reviewed_at` | `DATETIME` | Ya | - | Waktu keputusan. |
| `rejection_reason` | `TEXT` | Ya | - | Alasan penolakan jika diisi. |
| `active_application_key` | `CHAR(64)` | Ya | UQ* | Guard unik untuk satu lamaran pending/accepted per pasangan lowongan-pelamar. |
| `applied_at` | `DATETIME` | Tidak | IDX | Waktu pengajuan. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu pembuatan record. |
| `updated_at` | `TIMESTAMP` | Ya | - | Waktu perubahan terakhir. |

**Indexes / constraints:** UNIQUE(active_application_key); INDEX(team_recruitment_id, status); INDEX(applicant_user_id, applied_at).

**Design notes:**
- active_application_key diisi dengan hash tetap dari recruitment_id + applicant_user_id selama status pending/accepted; diset NULL ketika rejected. UNIQUE index mengizinkan banyak NULL dan mempertahankan riwayat rejected.
- FR-REC-07 masih berstatus proposed pada SRS. Unique guard ini adalah rekomendasi implementasi agar aturan duplicate active/pending dapat ditegakkan oleh database.
- Status expired belum dimasukkan karena A-09 belum memutuskan apakah lamaran pending lain otomatis expired ketika slot habis.

### 7.17 `opportunity_participations` — Participation

Menyimpan satu pendaftaran atau catatan partisipasi untuk satu opportunity, baik dilakukan secara individual maupun oleh satu tim.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas partisipasi/pendaftaran. |
| `opportunity_id` | `BIGINT UNSIGNED` | Tidak | FK | Opportunity yang diikuti. |
| `participation_mode` | `ENUM('individual','team')` | Tidak | IDX | Jenis partisipasi pada record ini. |
| `team_id` | `BIGINT UNSIGNED` | Ya | FK | Tim untuk partisipasi team; NULL untuk individual. |
| `created_by_user_id` | `BIGINT UNSIGNED` | Tidak | FK | Member atau ketua yang membuat record. |
| `registration_channel` | `ENUM('internal','external')` | Tidak | IDX | Jalur pendaftaran resmi opportunity. |
| `status` | `ENUM('pending_review','approved','rejected','cancelled','planned','self_reported_registered','self_reported_attended','organizer_verified')` | Tidak | IDX | Status internal JamHub; status eksternal self-reported dibedakan dari organizer_verified. |
| `external_link_opened_at` | `DATETIME` | Ya | - | Waktu link resmi eksternal dibuka bila dicatat. |
| `reviewed_by_user_id` | `BIGINT UNSIGNED` | Ya | FK | Admin/reviewer yang memutuskan pendaftaran internal. |
| `reviewed_at` | `DATETIME` | Ya | - | Waktu review. |
| `decision_note` | `TEXT` | Ya | - | Catatan persetujuan/penolakan. |
| `self_reported_at` | `DATETIME` | Ya | - | Waktu pengguna melakukan pelaporan mandiri. |
| `organizer_evidence_url` | `VARCHAR(2048)` | Ya | - | Tautan bukti dari penyelenggara bila ada; tidak otomatis mengubah status tanpa verifikasi. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu pembuatan. |
| `updated_at` | `TIMESTAMP` | Ya | - | Waktu perubahan terakhir. |

**Indexes / constraints:** INDEX(opportunity_id, status); INDEX(team_id, opportunity_id); INDEX(created_by_user_id, created_at); INDEX(registration_channel, status).

**Design notes:**
- Aturan konsistensi: participation_mode=team harus memiliki team_id; participation_mode=individual harus team_id NULL. Tegakkan melalui validasi Laravel dan CHECK constraint jika versi MySQL target mendukung dengan benar.
- Internal: status awal pending_review dan keputusan disimpan pada reviewed_by_user_id/reviewed_at. Panitia delegation A-02 belum dimodelkan; MVP dapat memakai Admin sebagai reviewer sampai aturan disahkan.
- External: status awal planned atau self_reported_*; klik link tidak berarti organizer-confirmed.

### 7.18 `participation_members` — Participation

Menyimpan daftar anggota yang tercakup pada setiap partisipasi, termasuk snapshot roster tim saat pendaftaran. Ini menjadi dasar penegakan satu tim per opportunity.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas peserta pada satu partisipasi. |
| `opportunity_participation_id` | `BIGINT UNSIGNED` | Tidak | FK | Partisipasi induk. |
| `opportunity_id` | `BIGINT UNSIGNED` | Tidak | FK | Opportunity yang sama; disimpan untuk constraint unik per opportunity. |
| `user_id` | `BIGINT UNSIGNED` | Tidak | FK | Anggota peserta. |
| `role_snapshot` | `VARCHAR(120)` | Ya | - | Role anggota pada saat roster dicatat, bila diperlukan. |
| `active_participation_key` | `CHAR(64)` | Ya | UQ* | Guard unik agar satu pengguna tidak aktif pada lebih dari satu partisipasi untuk opportunity yang sama. |
| `added_at` | `DATETIME` | Tidak | - | Waktu anggota dimasukkan ke roster. |

**Indexes / constraints:** UNIQUE(opportunity_participation_id, user_id); UNIQUE(active_participation_key); INDEX(opportunity_id, user_id).

**Design notes:**
- Satu baris dibuat untuk setiap anggota peserta; partisipasi individual memiliki satu baris, team participation memiliki satu baris per anggota roster.
- active_participation_key berisi hash opportunity_id + user_id selama partisipasi aktif (pending_review, approved, planned, self_reported_* atau organizer_verified); diset NULL saat rejected/cancelled. Unique key menegakkan satu partisipasi aktif per member per opportunity.
- A-15/A-16 belum final. Snapshot saat pendaftaran dipilih sebagai rekomendasi agar histori tidak berubah ketika roster tim berubah. Kebijakan perubahan roster setelah submit perlu divalidasi.
- Untuk konsistensi, opportunity_id pada child harus sama dengan parent opportunity_id; dapat ditegakkan dengan composite FK (participation_id, opportunity_id) terhadap UNIQUE(id, opportunity_id) di parent atau validasi transaksi.

### 7.19 `event_bookmarks` — Participation & Discovery

Menyimpan opportunity yang disimpan sebagai bookmark oleh Member.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas bookmark. |
| `user_id` | `BIGINT UNSIGNED` | Tidak | FK | Member pemilik bookmark. |
| `opportunity_id` | `BIGINT UNSIGNED` | Tidak | FK | Opportunity yang disimpan. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu bookmark dibuat. |

**Indexes / constraints:** UNIQUE(user_id, opportunity_id); INDEX(opportunity_id).

**Design notes:**
- Fitur P1 menurut SRS; dapat ditunda jika waktu MVP terbatas.

### 7.20 `event_suggestions` — Opportunity & Sources

Menyimpan usulan opportunity eksternal dari Member untuk ditinjau Admin.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas usulan. |
| `suggested_by_user_id` | `BIGINT UNSIGNED` | Tidak | FK | Member pengusul. |
| `suggested_title` | `VARCHAR(220)` | Tidak | - | Judul yang diusulkan. |
| `source_url` | `VARCHAR(2048)` | Tidak | - | URL sumber. |
| `category` | `ENUM('game_jam','competition','workshop','volunteer')` | Tidak | IDX | Kategori yang diusulkan. |
| `notes` | `TEXT` | Ya | - | Catatan tambahan. |
| `status` | `ENUM('pending','accepted','rejected')` | Tidak | IDX | Status review. |
| `reviewed_by_user_id` | `BIGINT UNSIGNED` | Ya | FK | Admin yang memeriksa. |
| `reviewed_at` | `DATETIME` | Ya | - | Waktu review. |
| `decision_note` | `TEXT` | Ya | - | Catatan keputusan. |
| `opportunity_id` | `BIGINT UNSIGNED` | Ya | FK | Opportunity yang dibuat/ditautkan jika disetujui. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu pengajuan. |
| `updated_at` | `TIMESTAMP` | Ya | - | Waktu perubahan terakhir. |

**Indexes / constraints:** INDEX(status, created_at); INDEX(suggested_by_user_id).

**Design notes:**
- P1/opsional pada SRS; tabel disertakan sebagai perluasan yang tetap konsisten dengan FR-SRC-10.

## 8. Status Values and Integrity Rules

### 8.1 Opportunity

- `origin`: `internal`, `external`.
- `category`: `game_jam`, `competition`, `workshop`, `volunteer`.
- `participation_mode`: `individual`, `team`, `both`.
- `delivery_mode`: `online`, `offline`, `hybrid`.
- `status` (proposal): `draft`, `pending_verification`, `published`, `unpublished`, `completed`, `cancelled`, `archived`. Transition matrix A-18 masih perlu finalisasi.

### 8.2 Recruitment

- Vacancy: `draft`, `open`, `filled`, `closed`, `cancelled`.
- Application: `pending`, `accepted`, `rejected`. `expired` sengaja tidak dimasukkan karena A-09 belum diputuskan.
- Satu vacancy memiliki satu role dan `slots_total > 0`.
- Acceptance wajib memakai satu transaksi; lock row vacancy terlebih dahulu, hitung accepted applications, validasi ulang, lalu insert membership/role dan update application.

### 8.3 Participation

- `participation_mode`: `individual` atau `team`.
- `registration_channel`: `internal` atau `external`.
- Internal: `pending_review`, `approved`, `rejected`, `cancelled`.
- External: `planned`, `self_reported_registered`, `self_reported_attended`, `organizer_verified`; `cancelled` dapat digunakan jika dibatalkan di JamHub.
- Anak `participation_members` menjadi snapshot roster; active key diisi hanya untuk status yang dianggap aktif. Definisi persis status aktif harus disepakati sebelum migrasi.

### 8.4 Integritas dan transaksi

1. Foreign key digunakan untuk seluruh hubungan yang memiliki parent jelas.
2. Unique constraint: email, slug, pivot user-skill, team-user, team-member-role, bookmark user-opportunity, sync run-source, source-url hash, active application key, dan active participation key.
3. Validasi `participation_mode` dan `team_id`: mode team wajib memiliki team_id; mode individual wajib NULL.
4. Validasi captain: `teams.captain_user_id` wajib menunjuk anggota aktif di `team_members` untuk team yang sama.
5. Recruitment acceptance: transaction + `SELECT ... FOR UPDATE` pada row `team_recruitments`; hitung accepted slots setelah lock; seluruh application, membership, role assignment harus commit bersama.
6. Team participation: lakukan validasi roster dan active participation key dalam transaction; jika satu anggota konflik, seluruh submit dibatalkan.
7. External sync harus idempotent dan menyimpan provenance; satu connector gagal tidak boleh menghentikan connector lain.
8. Status reviewer untuk internal registration disimpan bersama actor dan timestamp. Sampai A-02 diputuskan, hanya Admin yang diasumsikan dapat melakukan approval di MVP.

## 9. Indeks, Constraint, dan Aturan Implementasi MySQL

- Gunakan InnoDB untuk tabel transaksional.
- Gunakan BIGINT UNSIGNED untuk primary/foreign key agar serasi dengan migration Laravel default.
- Gunakan DECIMAL hanya bila ada kebutuhan nominal; MVP tidak memproses pembayaran.
- Gunakan JSON untuk payload eksternal mentah yang dibutuhkan audit; jangan gunakan raw HTML sebagai trusted display.
- Unique nullable key untuk active guard: `active_application_key` dan `active_participation_key` harus dihitung konsisten oleh service dan di-set NULL ketika record tidak lagi aktif.
- CHECK constraints dapat ditambahkan jika versi MySQL target telah dipastikan mendukungnya; tetap lakukan Laravel validation dan transaksi di server.
- Pastikan foreign key untuk captain membership (captain harus anggota aktif team) ditegakkan pada service dan test; foreign key `captain_user_id -> users.id` saja belum menjamin membership.
- Index tanggal dan status dibuat sesuai query discovery/admin; index berlebih perlu dievaluasi setelah query aktual tersedia.

## 10. Keputusan yang Harus Diselesaikan Sebelum Migration Final

| SRS Assumption | Keputusan yang dibutuhkan | Rekomendasi desain sementara | Dampak tabel |
|---|---|---|---|
| A-02 Panitia permissions | Admin saja atau delegated panitia? | MVP: Admin-only; tambah permission mapping bila delegasi disahkan. | users, opportunity_participations |
| A-04 Capacity/waitlist | Unit kapasitas, hold pending, waiting list? | `capacity_limit` + `capacity_basis`; blok saat penuh, tanpa waitlist pada MVP sampai ditetapkan. | opportunities, opportunity_participations |
| A-06 Recruitment context | Lowongan umum atau terkait event? | Nullable `opportunity_id`, mendukung keduanya. | team_recruitments |
| A-07 Multiple roles | Satu atau banyak role per anggota? | Model many-to-many fleksibel, tanpa primary role. | team_member_roles |
| A-08 Duplicate pending | Maksimal satu lamaran pending/accepted? | Unique nullable `active_application_key`; sesuai FR-REC-07 proposed. | recruitment_applications |
| A-09 Vacancy fills | Auto-expire pending lain? | Jangan auto-expire; pending tetap tercatat sampai keputusan/status policy final. | recruitment_applications |
| A-12 Timezone | Jam harian dan timezone? | Atur timezone aplikasi setelah environment deployment dipastikan; sumber menyimpan timezone bila tersedia. | event_sync_runs, opportunities |
| A-13 Duplicate event | Canonical matching/conflict resolution? | exact key auto-link; fuzzy match masuk review Admin. | external_event_records |
| A-14 External evidence | Apa bukti untuk organizer_verified? | Default self-reported; hanya Admin/verifier yang dapat menandai verified setelah bukti ditinjau. | opportunity_participations |
| A-15/A-16 Roster and one-team-per-event | Snapshot roster? Perubahan roster setelah submit? | Snapshot melalui participation_members; perubahan roster setelah submit diblokir atau perlu prosedur revisi yang ditetapkan. | participation_members |
| A-17 Captain audit | Perlu audit transfer khusus? | Ya, gunakan team_captain_transfers. | team_captain_transfers |
| A-18 Opportunity lifecycle | Transisi status yang final? | Pisahkan review/publish state dari status waktu event pada state diagram lanjutan. | opportunities |
| A-22 MySQL version/engine | Versi dan engine? | MySQL dengan InnoDB; versi final dipastikan di environment. | seluruh tabel |
| A-23 Authentication | Starter kit/session auth tanpa Node? | Laravel session auth berbasis Blade tanpa scaffolding yang memerlukan build frontend. | users |

## 11. Traceability ke Requirement

| Requirement | Tabel utama |
|---|---|
| FR-AUTH-01..04 | users |
| FR-PROF-01..03 | users, skills, user_skills |
| FR-OPP-01..04 | opportunities, organizers, event_bookmarks |
| FR-SRC-01..09 | event_sources, external_event_records, event_sync_runs, event_sync_logs, opportunities |
| FR-SRC-10 | event_suggestions |
| FR-TEAM-01..04 | teams, team_members, team_captain_transfers |
| FR-ROLE-01..02 | development_roles, team_member_roles |
| FR-REC-01..07 | team_recruitments, recruitment_applications, team_members, team_member_roles |
| FR-PART-01..08 | opportunity_participations, participation_members, opportunities |
| FR-ADMIN-01..04 | opportunities, organizers, event_sources, event_sync_runs, event_sync_logs, opportunity_participations |
| FR-DASH-01 | agregasi dari opportunities, teams, opportunity_participations, recruitment_applications |

## 12. Rekomendasi Tahap Implementasi

1. Validasi open decisions pada Bagian 10 yang mempengaruhi constraint database.
2. Verifikasi MySQL dan InnoDB pada CachyOS; pastikan row-level locking bekerja.
3. Buat migrations berdasarkan urutan dependency parent-child.
4. Buat models dan Eloquent relationships.
5. Buat factories/seeders untuk Admin, Member, skills, organizers, opportunities, teams, dan roles.
6. Tambahkan feature tests untuk recruitment capacity, unique active application, snapshot roster, dan one-team-per-opportunity.
7. Baru implementasikan Controller/Service dan Blade pages.

## 13. Referensi Dokumen

- GameKita JamHub SRS v1.0 (GKJH-SRS-001).
- GameKita JamHub Use Case Description v1.0 (GKJH-UCD-001).
- GameKita JamHub Activity Diagram v1.0 (GKJH-AD-001).
- GameKita JamHub Sequence Diagram v1.0.
- Semua status/TBD di SRS tetap berlaku kecuali keputusan desain eksplisit pada dokumen ini disetujui oleh pemilik project.

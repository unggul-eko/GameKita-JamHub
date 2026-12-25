# GameKita JamHub — ERD & Data Dictionary v1.1

**Document ID:** GKJH-ERD-DD-001  
**Version:** 1.1  
**Date:** 23 November 2026  
**Status:** Updated logical data model — approved decisions incorporated; remaining assumptions explicitly listed  
**Basis:** SRS v1.0, Use Case Description v1.0, Activity Diagram v1.0, Sequence Diagram v1.0, Database Decision Review approved 23 November 2026

## 1. Tujuan dan Batasan

Dokumen ini memperbarui model data logis dan Data Dictionary GameKita JamHub setelah enam keputusan database disetujui. Dokumen mencakup empat kategori opportunity, sumber event eksternal, sinkronisasi, profil/skills, tim, recruitment, serta partisipasi internal dan eksternal.

**Batasan versi 1.1:** ini adalah finalisasi model logis dan proposal struktur fisik. Dokumen ini **belum berisi migration Laravel, SQL DDL, Model, atau kode implementasi**. Asumsi yang belum diputuskan tetap ditandai pada Bagian 10 dan tidak boleh dianggap sebagai aturan final.

## 2. Ringkasan Model

| Domain | Tabel | Jumlah |
|---|---|---:|
| Identity & Access | users, skills, user_skills | 3 |
| Opportunity & External Sources | organizers, opportunities, event_sources, external_event_records, event_sync_runs, event_sync_logs, event_suggestions | 7 |
| Teams & Recruitment | teams, team_members, team_captain_transfers, development_roles, team_member_roles, team_recruitments, recruitment_applications | 7 |
| Participation & Discovery | opportunity_participations, participation_members, event_bookmarks | 3 |
| **Total tabel unik** | | **20** |

Tabel `teams`, `users`, dan `opportunities` berelasi lintas domain tetapi hanya dihitung satu kali. Model ini melampaui persyaratan minimal lima tabel data UAS.

## 3. ERD Konseptual

![Conceptual Overview](diagrams/ERD-00-Conceptual-Overview.png)

[Open conceptual ERD SVG](diagrams/ERD-00-Conceptual-Overview.svg)

### 3.1 Full Logical ERD

![Full Logical ERD](diagrams/ERD-01-Full-Logical.png)

[Open Full Logical ERD SVG](diagrams/ERD-01-Full-Logical.svg)

## 4. Keputusan Pemodelan dan Asumsi

| ID | Keputusan desain | Status / dampak |
|---|---|---|
| MD-01 | Satu tabel `opportunities` menyimpan Game Jam, Competition, Workshop, dan Volunteer Opportunity. | Dipertahankan dari v1.0. |
| MD-02 | `origin` membedakan internal dan external; `category` membedakan empat kategori. | Dipertahankan dari baseline v1.1. |
| MD-03 | `event_sources` dan `external_event_records` memisahkan konfigurasi sumber dari setiap event yang ditemukan. | Dipertahankan untuk provenance dan multi-source mapping. |
| MD-04 | `event_sync_runs` menyimpan satu eksekusi; `event_sync_logs` menyimpan hasil per sumber. | Dipertahankan untuk sinkronisasi harian/manual dan kegagalan parsial. |
| MD-05 | Ketua aktif disimpan pada `teams.captain_user_id`; transfer dicatat di `team_captain_transfers`. | Tabel audit tetap disertakan; kebutuhan audit table khusus masih perlu dikonfirmasi (A-17). |
| MD-06 | `team_member_roles` mendukung beberapa role pada satu keanggotaan. | **Dikonfirmasi:** satu anggota boleh memiliki beberapa development role dalam tim yang sama. Primary role belum dibutuhkan. |
| MD-07 | `team_recruitments.opportunity_id` nullable. NULL berarti lowongan umum; terisi berarti lowongan khusus opportunity. | **Dikonfirmasi:** kedua pola diperbolehkan. |
| MD-08 | Slot terisi dihitung dari jumlah lamaran `accepted`, bukan counter tersimpan. | Dipertahankan untuk mencegah counter drift; lock baris lowongan sebelum perhitungan dan perubahan status. Slot accepted tetap terpakai bila anggota kemudian keluar; kebijakan pembukaan ulang masih perlu divalidasi. |
| MD-09 | `active_application_key` unik membatasi satu lamaran aktif per pasangan lowongan-pelamar. | Masih **proposal** untuk A-08; perlu validasi apakah status aktif mencakup pending dan accepted. |
| MD-10 | `opportunity_participations` adalah header; `participation_members` menyimpan peserta dan snapshot roster tim. | **Dikonfirmasi:** roster di-snapshot ketika pendaftaran diajukan dan dikunci setelah submit. |
| MD-11 | `active_participation_key` unik mencegah satu pengguna tercatat dalam lebih dari satu partisipasi aktif untuk opportunity yang sama. | Dipertahankan untuk menegakkan BR-05/FR-PART-07; definisi status yang dianggap aktif tetap harus konsisten dengan lifecycle. |
| MD-12 | Review pendaftaran internal menunjuk ke `users` melalui `reviewed_by_user_id`. | **Dikonfirmasi:** hanya Admin yang boleh menyetujui/menolak pada MVP. Tidak ada delegated panitia approval pada v1.1. |
| MD-13 | Kapasitas opportunity menggunakan `capacity_limit` dan `capacity_basis`. | **Dikonfirmasi:** pendaftaran internal berstatus `pending_review` langsung menahan kapasitas; tidak ada waiting list pada MVP. Unit kapasitas (`entries` atau `participants`) dipilih per opportunity dan masih perlu aturan operasional yang lebih rinci. |
| MD-14 | Lifecycle opportunity tetap direpresentasikan oleh status yang ada pada v1.0. | Transisi final status masih perlu state model (A-18); v1.1 tidak mengubah state lifecycle tanpa keputusan tambahan. |
| MD-15 | Event suggestion dan bookmark tetap tersedia dalam model. | Keduanya P1 dan dapat ditunda dari implementasi MVP. |
| MD-16 | MySQL InnoDB menjadi target storage engine. | Diperlukan untuk transaksi dan row-level locking; versi MySQL harus diverifikasi di environment. |
| MD-17 | Bila lamaran diterima dan seluruh slot terisi, lowongan menjadi `filled` dan lamaran pending lain pada lowongan yang sama menjadi `expired`. | **Dikonfirmasi:** seluruh perubahan dilakukan dalam transaksi acceptance yang sama. `expired_at` dicatat; lamaran yang expired tidak menghapus riwayat. |
| MD-18 | Kapasitas internal dihitung dari record reservasi aktif; `pending_review` dan `approved` menahan kapasitas, sedangkan `rejected`/`cancelled` melepasnya. | **Dikonfirmasi sebagai interpretasi operasional** dari A-04. Unitnya mengikuti `capacity_basis`. |
| MD-19 | Untuk team participation, daftar anggota dan role saat pengajuan disalin ke `participation_members`; setelah submit roster tidak dapat diedit. | **Dikonfirmasi:** revisi roster setelah submit tidak dilakukan langsung. Mekanisme pembatalan dan pengajuan ulang tetap perlu kebijakan rinci. |

Catatan: keputusan yang sudah dikonfirmasi di atas menggantikan rekomendasi sementara v1.0. Asumsi lain yang tidak tercakup oleh enam keputusan tetap terbuka dan dicantumkan pada Bagian 10.

## 5. ERD per Domain

### 5.1 Identity, Team, and Roles

![Identity and Team ERD](diagrams/ERD-02-Identity-Team.png)

[Open Identity & Team ERD SVG](diagrams/ERD-02-Identity-Team.svg)

### 5.2 Opportunity and External Sources

![Opportunity and Sources ERD](diagrams/ERD-03-Opportunity-Sources.png)

[Open Opportunity & Sources ERD SVG](diagrams/ERD-03-Opportunity-Sources.svg)

### 5.3 Recruitment

![Recruitment ERD](diagrams/ERD-04-Recruitment.png)

[Open Recruitment ERD SVG](diagrams/ERD-04-Recruitment.svg)

### 5.4 Participation

![Participation ERD](diagrams/ERD-05-Participation.png)

[Open Participation ERD SVG](diagrams/ERD-05-Participation.svg)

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
- Panitia tidak memiliki approval permission pada MVP. Delegated permission dapat dirancang terpisah bila menjadi kebutuhan pasca-MVP.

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
| `capacity_limit` | `INT UNSIGNED` | Ya | - | Batas kapasitas internal; NULL berarti tidak dibatasi/tidak diketahui. |
| `capacity_basis` | `ENUM('entries','participants')` | Ya | - | Satuan kapasitas internal: jumlah header pendaftaran (`entries`) atau jumlah anggota peserta (`participants`). Jika capacity_limit diisi, field ini wajib ditentukan; default kategori masih TBD. |
| `minimum_age` | `TINYINT UNSIGNED` | Ya | - | Batas usia minimum dari penyelenggara bila tersedia. |
| `official_registration_url` | `VARCHAR(2048)` | Ya | - | URL resmi pendaftaran eksternal; tidak digunakan untuk mengklaim pendaftaran telah sukses. |
| `status` | `ENUM('draft','pending_verification','published','unpublished','completed','cancelled','archived')` | Tidak | IDX | Status pengelolaan/publikasi dan siklus opportunity; state machine rinci A-18 perlu divalidasi. |
| `published_at` | `DATETIME` | Ya | - | Waktu publikasi. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu pembuatan record. |
| `updated_at` | `TIMESTAMP` | Ya | - | Waktu perubahan terakhir. |

**Indexes / constraints:** UNIQUE(slug); INDEX(origin, category, status); INDEX(start_at, registration_deadline); INDEX(organizer_id); INDEX(participation_mode, delivery_mode).

**Design notes:**
- Model menggabungkan data empat kategori dalam satu tabel agar discovery dan filter seragam.
- Untuk opportunity internal, `pending_review` langsung menahan kapasitas. `approved` tetap menahan kapasitas; `rejected` dan `cancelled` melepasnya. Tidak ada waiting list pada MVP. Jika `capacity_limit` diisi, `capacity_basis` wajib dipilih sebagai `entries` atau `participants`.
- `capacity_basis=entries` menghitung jumlah header pendaftaran internal yang masih menahan kapasitas; `participants` menghitung jumlah baris peserta pada roster pendaftaran aktif. Opportunity tanpa `capacity_limit` tidak dibatasi kapasitasnya.
- Pembuatan pendaftaran internal harus mengunci baris `opportunities` dalam transaksi sebelum menghitung dan menambahkan reservasi, agar dua pengajuan bersamaan tidak melewati batas.
- Status lifecycle opportunity masih mengikuti proposal v1.0; pemisahan status verifikasi, publikasi, dan pelaksanaan belum diterapkan karena A-18 masih perlu keputusan.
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
- **Multi-role dikonfirmasi:** satu anggota boleh memiliki beberapa development role berbeda dalam satu tim; UNIQUE(team_member_id, development_role_id) mencegah assignment ganda. Semua role aktif disimpan sebagai JSON pada `participation_members.role_snapshot`; primary role tidak digunakan di MVP.

### 7.15 `team_recruitments` — Teams & Recruitment

Menyimpan lowongan anggota tim. Setiap lowongan terkait tepat satu development role dan mempunyai jumlah slot.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas lowongan. |
| `team_id` | `BIGINT UNSIGNED` | Tidak | FK | Tim yang membuka lowongan. |
| `opportunity_id` | `BIGINT UNSIGNED` | Ya | FK | Opportunity yang dituju; NULL berarti lowongan umum tim, terisi berarti lowongan terkait opportunity tertentu (A-06 disetujui). |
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
- `opportunity_id` nullable mendukung dua pola yang telah disetujui: NULL untuk lowongan umum tim, atau terisi untuk lowongan yang terkait satu opportunity tertentu.
- Jumlah slot terisi dihitung dari aplikasi berstatus accepted; jangan menyimpan counter terpisah pada MVP agar tidak terjadi drift. Penerimaan tetap mengunci row lowongan sebelum menghitung ulang.
- Saat jumlah accepted mencapai `slots_total`, vacancy menjadi `filled` dan semua lamaran lain yang masih `pending` pada vacancy tersebut menjadi `expired` dalam transaksi yang sama. Jangan mengubah status lamaran dari vacancy lain.

### 7.16 `recruitment_applications` — Teams & Recruitment

Menyimpan riwayat lamaran anggota ke lowongan tim, termasuk keputusan ketua. Riwayat rejected tidak ditimpa ketika anggota melamar ulang.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas lamaran. |
| `team_recruitment_id` | `BIGINT UNSIGNED` | Tidak | FK | Lowongan yang dilamar. |
| `applicant_user_id` | `BIGINT UNSIGNED` | Tidak | FK | Pengguna pelamar. |
| `message` | `TEXT` | Ya | - | Pesan atau motivasi pelamar. |
| `portfolio_url` | `VARCHAR(2048)` | Ya | - | Tautan portofolio yang disertakan untuk lamaran. |
| `status` | `ENUM('pending','accepted','rejected','expired')` | Tidak | IDX | Status lamaran; `expired` diberikan sistem ketika slot lowongan telah penuh. |
| `reviewed_by_user_id` | `BIGINT UNSIGNED` | Ya | FK | Ketua tim yang mengambil keputusan manual (accepted/rejected); NULL untuk auto-expired. |
| `reviewed_at` | `DATETIME` | Ya | - | Waktu keputusan. |
| `rejection_reason` | `TEXT` | Ya | - | Alasan penolakan jika diisi. |
| `active_application_key` | `CHAR(64)` | Ya | UQ* | Guard unik untuk lamaran aktif per pasangan lowongan-pelamar; diisi selama pending/accepted, NULL untuk rejected/expired. Kebijakan A-08 masih proposed. |
| `expired_at` | `DATETIME` | Ya | - | Waktu sistem mengubah lamaran pending menjadi expired karena seluruh slot vacancy terisi. |
| `applied_at` | `DATETIME` | Tidak | IDX | Waktu pengajuan. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu pembuatan record. |
| `updated_at` | `TIMESTAMP` | Ya | - | Waktu perubahan terakhir. |

**Indexes / constraints:** UNIQUE(active_application_key) [aktif hanya jika A-08 disahkan]; INDEX(team_recruitment_id, status); INDEX(applicant_user_id, applied_at); INDEX(team_recruitment_id, expired_at).

**Design notes:**
- `active_application_key` diisi dengan hash deterministik dari `team_recruitment_id + applicant_user_id` selama status `pending` atau `accepted`; diset NULL ketika status menjadi `rejected` atau `expired`. UNIQUE index mengizinkan banyak NULL dan mempertahankan riwayat.
- A-08 masih terbuka: apakah sistem harus membatasi satu lamaran pending/accepted per pelamar per vacancy. Unique guard tetap merupakan proposal sampai kebijakan A-08 disahkan.
- Ketika penerimaan satu lamaran membuat jumlah `accepted` mencapai `slots_total`, seluruh lamaran `pending` lain pada vacancy yang sama diubah menjadi `expired` dan `expired_at` diisi. `reviewed_by_user_id`/`reviewed_at` tidak diisi untuk auto-expiration karena tidak ada keputusan manual.
- Status `expired` tidak sama dengan `rejected`; lamaran lama tetap tersimpan. Bila vacancy kelak dibuka lagi, kebijakan apakah pelamar expired dapat mengajukan ulang masih mengikuti A-26/A-08.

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
| `status` | `ENUM('pending_review','approved','rejected','cancelled','planned','self_reported_registered','self_reported_attended','organizer_verified')` | Tidak | IDX | Status internal JamHub; `pending_review` dan `approved` menahan kapasitas untuk pendaftaran internal. |
| `capacity_reserved_at` | `DATETIME` | Ya | - | Waktu kapasitas internal ditahan saat pendaftaran `pending_review`; NULL untuk external atau tanpa kapasitas. |
| `roster_snapshot_at` | `DATETIME` | Ya | - | Waktu roster team disalin ke participation_members dan dikunci; digunakan untuk participation_mode=team. |
| `external_link_opened_at` | `DATETIME` | Ya | - | Waktu link resmi eksternal dibuka bila dicatat. |
| `reviewed_by_user_id` | `BIGINT UNSIGNED` | Ya | FK | Admin/reviewer yang memutuskan pendaftaran internal. |
| `reviewed_at` | `DATETIME` | Ya | - | Waktu review. |
| `decision_note` | `TEXT` | Ya | - | Catatan persetujuan/penolakan. |
| `self_reported_at` | `DATETIME` | Ya | - | Waktu pengguna melakukan pelaporan mandiri. |
| `organizer_evidence_url` | `VARCHAR(2048)` | Ya | - | Tautan bukti dari penyelenggara bila ada; tidak otomatis mengubah status tanpa verifikasi. |
| `created_at` | `TIMESTAMP` | Tidak | - | Waktu pembuatan. |
| `updated_at` | `TIMESTAMP` | Ya | - | Waktu perubahan terakhir. |

**Indexes / constraints:** INDEX(opportunity_id, status); INDEX(team_id, opportunity_id); INDEX(created_by_user_id, created_at); INDEX(registration_channel, status); INDEX(opportunity_id, capacity_reserved_at).

**Design notes:**
- Aturan konsistensi: `participation_mode=team` harus memiliki `team_id`; `participation_mode=individual` harus memiliki `team_id=NULL`. Tegakkan melalui validasi aplikasi dan CHECK constraint setelah versi MySQL dipastikan.
- Internal: status awal `pending_review`; pendaftaran menahan kapasitas pada saat submit. Status `approved` tetap menahan kapasitas; `rejected`/`cancelled` melepasnya. Waiting list tidak digunakan pada MVP.
- Kapasitas dihitung menurut `opportunities.capacity_basis`: `entries` menghitung header pendaftaran internal yang berstatus pending_review/approved dan mempunyai capacity_reserved_at; `participants` menghitung baris participation_members terkait header yang sama. Pendaftaran tim menahan satu entry atau jumlah anggota snapshot, sesuai basis.
- Pendaftaran internal dibuat di dalam transaksi setelah mengunci row `opportunities` dengan SELECT ... FOR UPDATE. Validasi kapasitas dan pembuatan participation/header + roster snapshot harus atomik.
- **Hanya Admin** (`users.global_role='admin'`) yang boleh menyetujui/menolak pendaftaran internal pada MVP. Panitia tidak mendapat delegated permission pada v1.1.
- External: status awal `planned` atau `self_reported_*`; klik/redirect tidak berarti organizer-confirmed.
- Untuk partisipasi team, roster dan role snapshot dibuat ketika form dikirim/record tracking team diajukan. `roster_snapshot_at` diisi; anggota roster tidak boleh ditambah/dihapus/diubah setelah submit. Revisi/cancel + resubmit policy masih perlu dirinci.

### 7.18 `participation_members` — Participation

Menyimpan daftar anggota yang tercakup pada setiap partisipasi, termasuk snapshot roster tim saat pendaftaran. Ini menjadi dasar penegakan satu tim per opportunity.

| Field | MySQL type | Null | Key | Description |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | Tidak | PK | Identitas peserta pada satu partisipasi. |
| `opportunity_participation_id` | `BIGINT UNSIGNED` | Tidak | FK | Partisipasi induk. |
| `opportunity_id` | `BIGINT UNSIGNED` | Tidak | FK | Opportunity yang sama; disimpan untuk constraint unik per opportunity. |
| `user_id` | `BIGINT UNSIGNED` | Tidak | FK | Anggota peserta. |
| `role_snapshot` | `JSON` | Ya | - | Snapshot JSON berisi seluruh development_role_id dan nama role anggota pada saat pendaftaran diajukan; mendukung lebih dari satu role per anggota. |
| `active_participation_key` | `CHAR(64)` | Ya | UQ* | Guard unik agar satu pengguna tidak aktif pada lebih dari satu partisipasi untuk opportunity yang sama. |
| `added_at` | `DATETIME` | Tidak | - | Waktu anggota dimasukkan ke roster. |

**Indexes / constraints:** UNIQUE(opportunity_participation_id, user_id); UNIQUE(active_participation_key); INDEX(opportunity_id, user_id).

**Design notes:**
- Satu baris dibuat untuk setiap anggota peserta; partisipasi individual memiliki satu baris, team participation memiliki satu baris per anggota roster.
- `active_participation_key` berisi hash opportunity_id + user_id selama partisipasi aktif (`pending_review`, `approved`, `planned`, `self_reported_registered`, `self_reported_attended`, `organizer_verified`); diset NULL saat `rejected`/`cancelled`. Unique key menegakkan satu partisipasi aktif per member per opportunity. Status aktif final harus mengikuti lifecycle A-18.
- **Dikonfirmasi:** `participation_members` menyimpan snapshot roster pada saat team participation diajukan. Setelah submit, baris snapshot tidak boleh ditambah, dihapus, atau diubah melalui pengelolaan roster tim biasa. Perubahan setelah submit memerlukan proses pembatalan/revisi terkontrol yang masih TBD.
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
- `status` (proposal yang dipertahankan dari v1.0): `draft`, `pending_verification`, `published`, `unpublished`, `completed`, `cancelled`, `archived`. Transisi dan pemisahan status verifikasi/publikasi/pelaksanaan masih perlu finalisasi A-18.

### 8.2 Recruitment

- Vacancy: `draft`, `open`, `filled`, `closed`, `cancelled`.
- Application: `pending`, `accepted`, `rejected`, `expired`.
- `expired` adalah status otomatis untuk lamaran pending lain pada vacancy yang sama ketika satu lamaran diterima dan jumlah accepted mencapai `slots_total`.
- Auto-expiration harus berada dalam transaksi acceptance yang sama dengan perubahan status application, pembuatan/aktivasi team_members, assignment team_member_roles, dan perubahan vacancy menjadi `filled`.
- A-09 disetujui. A-08 (maksimum satu pending/accepted per user per vacancy) masih proposed dan belum diputuskan.
- Slot terisi dihitung dari accepted applications. Pending tidak menahan slot recruitment; hanya pending opportunity registration yang menahan kapasitas event internal.

### 8.3 Participation and Capacity

- `participation_mode`: `individual` atau `team`.
- `registration_channel`: `internal` atau `external`.
- Internal: `pending_review`, `approved`, `rejected`, `cancelled`.
- External: `planned`, `self_reported_registered`, `self_reported_attended`, `organizer_verified`; `cancelled` dapat digunakan untuk catatan yang dibatalkan di JamHub.
- **A-04 disetujui:** internal `pending_review` langsung menahan kapasitas. `approved` tetap menahan kapasitas. `rejected` dan `cancelled` melepas kapasitas. Tidak ada waiting list pada MVP.
- Unit kapasitas dipilih melalui `capacity_basis`: `entries` atau `participants`. `capacity_limit=NULL` berarti kapasitas tidak dibatasi/tidak diketahui. Aturan default untuk jenis opportunity tertentu masih TBD.
- Untuk `entries`, hitung jumlah header `opportunity_participations` internal yang menahan kapasitas. Untuk `participants`, hitung jumlah anggota pada `participation_members` untuk header yang menahan kapasitas.
- Pembuatan internal registration harus mengunci row `opportunities` dalam database transaction sebelum menghitung kapasitas dan membuat record. Jika kapasitas penuh, submit ditolak; tidak dibuat waitlist.
- **A-15/A-16 disetujui:** team registration membuat snapshot roster dan role saat submit; roster terkunci setelah itu. Satu anggota tidak boleh terdaftar melalui dua tim untuk opportunity yang sama.
- `active_participation_key` diset untuk status yang menahan/menunjukkan partisipasi aktif dan dikosongkan pada status yang melepas keikutsertaan. Daftar status final perlu konsisten dengan A-18.

### 8.4 Integritas dan transaksi

1. Foreign key digunakan untuk seluruh hubungan yang memiliki parent jelas.
2. Unique constraint: email, slug, pivot user-skill, team-user, team-member-role, bookmark user-opportunity, sync run-source, source-url hash, active application key (jika A-08 disahkan), dan active participation key.
3. Validasi `participation_mode` dan `team_id`: mode team wajib memiliki team_id; mode individual wajib NULL.
4. Validasi captain: `teams.captain_user_id` wajib menunjuk anggota aktif pada `team_members` untuk team yang sama.
5. Recruitment acceptance: transaction + `SELECT ... FOR UPDATE` pada row `team_recruitments`; hitung accepted slots setelah lock; update lamaran diterima, membership, role assignment, vacancy status, dan auto-expiration semua lamaran pending lain ketika penuh, seluruhnya atomic.
6. Internal registration: transaction + lock row `opportunities`; hitung reservasi pending_review/approved menurut `capacity_basis`; jika tersedia, simpan header dan snapshot peserta; jika tidak, rollback/tolak tanpa waiting list.
7. Internal approval: hanya user dengan `global_role='admin'` boleh menyetujui/menolak. Approval tidak mengambil slot kedua karena reservasi sudah dibuat saat submit. Rejection/cancellation melepaskan reservasi.
8. Team participation: roster snapshot dibuat pada submission dan tidak dapat diedit setelah submit; validasi one-team-per-opportunity dilakukan dalam transaksi dan didukung `active_participation_key`.
9. External sync harus idempotent dan menyimpan provenance; satu connector gagal tidak boleh menghentikan connector lain.
10. Expired applications: status `expired`, `expired_at` diisi, `active_application_key=NULL`, dan tidak diisi reviewer manual.

## 9. Indeks, Constraint, dan Aturan Implementasi MySQL

- Gunakan InnoDB untuk tabel transaksional.
- Gunakan BIGINT UNSIGNED untuk primary/foreign key agar serasi dengan migration Laravel default.
- `recruitment_applications`: UNIQUE(`active_application_key`) hanya diterapkan jika A-08 disahkan; key diisi untuk pending/accepted dan NULL untuk rejected/expired.
- `participation_members`: UNIQUE(`active_participation_key`) untuk mencegah satu user tercatat aktif pada dua tim untuk opportunity yang sama. Key diturunkan dari opportunity_id + user_id selama partisipasi aktif.
- `team_member_roles`: UNIQUE(`team_member_id`, `development_role_id`); satu membership boleh memiliki beberapa role berbeda.
- `opportunity_participations`: INDEX(`opportunity_id`, `status`, `capacity_reserved_at`) untuk perhitungan kapasitas; indeks final disesuaikan query dan EXPLAIN.
- `participation_members`: UNIQUE(`opportunity_participation_id`, `user_id`) dan INDEX(`opportunity_id`, `user_id`). Roster snapshot tidak boleh diubah setelah submit.
- Gunakan JSON untuk payload eksternal mentah yang dibutuhkan audit; jangan render raw HTML sebagai konten tepercaya.
- CHECK constraints dapat ditambahkan setelah versi MySQL target dipastikan mendukungnya; tetap lakukan validasi di server.
- Validasi captain membership tidak cukup hanya dengan FK `captain_user_id -> users.id`; gunakan service/transaction dan test.
- Recruitment acceptance dan internal registration wajib dites untuk race condition pada InnoDB.

## 10. Asumsi dan Keputusan yang Masih Terbuka

Keputusan berikut **sudah disetujui** dan tidak lagi dianggap TBD: A-02 (Admin-only approval), A-04 (pending internal registration menahan kapasitas, tanpa waiting list), A-06 (lowongan umum atau terikat opportunity), A-07 (multi-role per anggota diperbolehkan), A-09 (pending lain auto-expired saat vacancy penuh), A-15/A-16 (roster snapshot dan dikunci setelah submit).

| ID | Topik | Yang masih perlu diputuskan | Rekomendasi / dampak |
|---|---|---|---|
| A-01 | Visitor access | Apakah Visitor boleh melihat daftar dan detail opportunity tanpa login? | Tidak mengubah ERD inti; berpengaruh ke middleware/visibility. |
| A-03 | Internal opportunity ownership | Siapa selain Admin, jika ada, yang boleh membuat/mempublikasikan opportunity internal? | MVP sederhana: Admin mengelola opportunity; tetap perlu persetujuan pengguna. |
| A-08 | Duplicate active application | Apakah satu user dibatasi maksimal satu lamaran pending/accepted pada vacancy yang sama? | `active_application_key` sudah disiapkan sebagai proposal; jangan anggap rule final sebelum disetujui. |
| A-10 | Recruitment deadline | Apakah lowongan otomatis ditutup saat `deadline_at` tercapai? | Scheduler/validasi saat submit; status transition belum ditetapkan. |
| A-12 | Daily sync time/timezone | Jam sinkronisasi dan timezone operasional. | Pilih waktu dan timezone aplikasi saat deployment; field source timezone sudah tersedia. |
| A-13 | Canonical event matching | Aturan penggabungan dan penyelesaian konflik antar-sumber. | Exact match otomatis; fuzzy match masuk review Admin. |
| A-14 | External evidence | Bukti apa yang cukup untuk status `organizer_verified`? | Default self-report; hanya Admin dapat menandai verified setelah pemeriksaan manual. |
| A-17 | Captain transfer audit | Apakah tabel audit khusus wajib untuk laporan/demo? | `team_captain_transfers` tetap disediakan dalam model; dapat dipertahankan karena murah dan membantu traceability. |
| A-18 | Opportunity lifecycle | Transisi status draft, verification, publish, ongoing, completed, cancelled, archived. | State model perlu dipisahkan/difinalisasi; v1.1 belum mengubah enum status dari v1.0. |
| A-20 | Notifications | Kanal dan cakupan notifikasi MVP. | Notifikasi in-app/email dapat ditunda; tidak menambah tabel sekarang. |
| A-22 | MySQL version | Versi MySQL dan storage engine yang terpasang pada CachyOS. | InnoDB wajib untuk row-level lock; verifikasi versi/engine sebelum DDL. |
| A-23 | Authentication approach | Implementasi session auth Blade tanpa Node/Vite. | Gunakan autentikasi session Laravel; tentukan apakah dibuat manual atau memakai paket yang tidak membutuhkan build frontend. |
| A-24 | Capacity basis default | Kapan opportunity memakai `entries` dan kapan `participants`? | Simpan secara eksplisit per opportunity; jangan menebak default tanpa kebijakan. |
| A-25 | Roster correction after submit | Bagaimana memperbaiki salah pilih roster setelah submit? | Jangan edit snapshot; tentukan apakah cancel + resubmit diizinkan dan siapa yang boleh melakukannya. |
| A-26 | Vacancy reopening | Apakah vacancy `filled` dapat dibuka lagi setelah slot ditambah/anggota keluar? | MVP: belum ada kebijakan reopen otomatis; keputusan manual dan dampak slot perlu ditetapkan. |
| A-27 | Slot after member leaves | Apakah accepted application tetap mengonsumsi slot setelah anggota keluar? | Proposal v1.0: slot tetap terpakai; perlu konfirmasi atau aturan penggantian/reopening. |
| A-28 | Multi-role primary | Apakah perlu satu role ditandai sebagai primary? | MVP: tidak ada primary role; daftar role dianggap setara. |

### Keputusan yang telah disahkan untuk v1.1

1. **A-02:** hanya Admin yang dapat approve/reject internal registration pada MVP; tidak ada permission Panitia terpisah.
2. **A-04:** `pending_review` langsung menahan kapasitas internal; `approved` tetap memakai kapasitas; `rejected`/`cancelled` melepas kapasitas; tidak ada waiting list.
3. **A-06:** `team_recruitments.opportunity_id` nullable; NULL = lowongan umum, terisi = lowongan khusus opportunity.
4. **A-07:** satu anggota boleh memiliki beberapa development role dalam satu tim; tidak ada primary role di MVP.
5. **A-09:** ketika acceptance memenuhi `slots_total`, vacancy menjadi `filled` dan semua application `pending` lain pada vacancy itu menjadi `expired` di dalam transaksi yang sama.
6. **A-15/A-16:** team roster disnapshot saat submission dan dikunci sesudahnya; child snapshot tidak dapat diedit melalui roster management biasa.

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

1. Finalisasi A-08, A-10, A-12, A-13, A-14, A-18, A-22, A-23, A-24, A-25, A-26, A-27, dan A-28 sebelum migration yang bergantung padanya.
2. Verifikasi MySQL dan InnoDB pada CachyOS; pastikan row-level locking bekerja.
3. Buat physical schema / DDL review; belum dibuat pada dokumen ini.
4. Setelah schema disetujui, buat migrations berdasarkan dependency parent-child.
5. Buat models dan Eloquent relationships.
6. Buat factories/seeders untuk Admin, Member, skills, organizers, opportunities, teams, dan roles.
7. Tambahkan feature tests untuk recruitment capacity/auto-expiration, internal capacity reservation/no-waitlist, snapshot roster immutability, admin-only approval, dan one-team-per-opportunity.
8. Baru implementasikan Controller/Service dan Blade pages.

## 13. Catatan Perubahan v1.0 ke v1.1

- Memperbarui keputusan A-02 menjadi Admin-only approval pada MVP.
- Menetapkan bahwa internal `pending_review` registration langsung menahan kapasitas dan tidak menggunakan waiting list.
- Mengonfirmasi lowongan umum dan lowongan terkait opportunity melalui nullable `opportunity_id`.
- Mengonfirmasi multi-role per anggota pada `team_member_roles`.
- Menambahkan status application `expired` dan field `expired_at`; pending lain otomatis expired saat vacancy penuh.
- Menambahkan `capacity_reserved_at` dan `roster_snapshot_at` pada `opportunity_participations`.
- Menetapkan snapshot roster team dan mengunci roster setelah submission.
- Memperbarui daftar asumsi terbuka; enam keputusan yang disahkan tidak lagi ditandai TBD.

## 14. Referensi Dokumen

- GameKita JamHub SRS v1.0 (GKJH-SRS-001).
- GameKita JamHub Use Case Description v1.0 (GKJH-UCD-001).
- GameKita JamHub Activity Diagram v1.0 (GKJH-AD-001).
- GameKita JamHub Sequence Diagram v1.0.
- Semua status/TBD di SRS tetap berlaku kecuali keputusan desain eksplisit pada dokumen ini disetujui oleh pemilik project.

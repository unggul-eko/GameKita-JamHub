# GameKita JamHub — Physical Database Design v1.0

**Document ID:** GKJH-PDD-001  
**Version:** 1.0  
**Date:** 23 November 2026  
**Status:** Physical schema specification for review — no migration/DDL generated  
**Basis:** ERD & Data Dictionary v1.1, SRS v1.0, approved Database Decision Review

## 1. Tujuan dan batasan
Dokumen ini menerjemahkan model logis ERD/Data Dictionary v1.1 ke spesifikasi fisik MySQL: tipe kolom, nullability, key, index, aturan referensial, storage, urutan dependency, dan pola transaksi. Dokumen ini **bukan** migration Laravel, SQL DDL, seed, atau kode aplikasi. Tidak ada schema yang dijalankan atau database yang diubah.

## 2. Target platform dan versi
- Target database: **MySQL 8.4 LTS** sebagai baseline stabil yang direkomendasikan. Per tanggal dokumen ini, seri 8.4 adalah LTS dan catatan rilis resmi mencatat 8.4.13 pada 20 Oktober 2026. Versi patch yang benar-benar tersedia pada repository CachyOS harus diperiksa ketika setup. [MySQL 8.4 FAQ](https://dev.mysql.com/doc/refman/8.4/en/faqs-general.html) · [MySQL 8.4.13 release notes](https://dev.mysql.com/doc/relnotes/mysql/8.4/en/news-8-4-13.html).
- Storage engine: **InnoDB untuk semua tabel** yang membutuhkan transaksi, FK, dan row-level locks.
- Character set: `utf8mb4`; recommended collation untuk MySQL 8.4: `utf8mb4_0900_ai_ci` untuk teks umum. Untuk key hash gunakan ASCII/binary collation agar perbandingan hash tepat.
- SQL mode: gunakan strict mode; jangan mengandalkan coercion nilai invalid.
- PHP/Laravel connection timezone: simpan instants dalam UTC; konversi tampilan ke zona waktu aplikasi. Zona waktu aplikasi dan jam scheduler masih perlu dikunci (A-12).
- Jika server di CachyOS ternyata MariaDB, jangan menganggap kompatibel secara otomatis: verifikasi versi dan fitur lalu revisi spesifikasi sebelum DDL.

## 3. Konvensi fisik
| Item | Standar |
|---|---|
| Table/column | `snake_case`, nama tabel plural |
| PK | `BIGINT UNSIGNED AUTO_INCREMENT` untuk tabel dengan `id`; `user_skills` memakai composite PK |
| FK | Tipe harus sama persis dengan kolom parent (`BIGINT UNSIGNED`) |
| Boolean | `TINYINT(1)` / Laravel `boolean` |
| Date/time event | `DATETIME`; simpan UTC untuk instant yang sudah dinormalisasi |
| Laravel timestamps | `created_at`, `updated_at` sebagai `TIMESTAMP` sesuai convention Laravel |
| Text/URL | Gunakan ukuran eksplisit; URL panjang tidak di-index langsung |
| JSON | MySQL native `JSON` untuk payload dan snapshot terstruktur |
| Engine | InnoDB |
| Charset | `utf8mb4` |
| Naming constraint/index | Nama eksplisit singkat; pastikan unik dalam schema dan tidak melebihi batas identifier MySQL |

## 4. Ringkasan 20 tabel
| Domain | Tables | Count |
|---|---|---:|
| Identity & Access | users, skills, user_skills | 3 |
| Opportunity & External Sources | organizers, opportunities, event_sources, external_event_records, event_sync_runs, event_sync_logs, event_suggestions | 7 |
| Teams & Recruitment | teams, team_members, team_captain_transfers, development_roles, team_member_roles, team_recruitments, recruitment_applications | 7 |
| Participation & Discovery | opportunity_participations, participation_members, event_bookmarks | 3 |
| **Total** | | **20** |

## 5. Spesifikasi fisik per tabel
Kolom berikut mempertahankan tipe dasar dari Data Dictionary v1.1. PK `id` ditafsirkan sebagai auto-increment. Detail index dan FK tambahan dijelaskan setelah setiap tabel.

### 5.1 `users` — Identity & Access

Menyimpan akun pengguna, kredensial, role global, dan atribut profil dasar. Ketua Tim bukan role global; status ketua ditentukan pada relasi tim.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas unik pengguna. |

| name | VARCHAR(120) | Tidak | - | Nama tampilan pengguna. |

| email | VARCHAR(190) | Tidak | UQ | Alamat email untuk login; harus unik. |

| email_verified_at | TIMESTAMP | Ya | - | Waktu verifikasi email; mekanisme verifikasi masih perlu diputuskan. |

| password | VARCHAR(255) | Tidak | - | Password hash; tidak pernah menyimpan plaintext. |

| global_role | ENUM('admin','member') | Tidak | IDX | Role global pengguna. Nilai awal member; admin diberikan melalui proses administrasi. |

| bio | TEXT | Ya | - | Deskripsi singkat anggota. |

| avatar_path | VARCHAR(255) | Ya | - | Path file avatar pada storage; bukan URL file eksternal mentah. |

| portfolio_url | VARCHAR(2048) | Ya | - | Tautan portofolio anggota. |

| is_active | BOOLEAN | Tidak | IDX | Menandai apakah akun dapat digunakan. |

| remember_token | VARCHAR(100) | Ya | - | Token remember-me Laravel. |

| created_at | TIMESTAMP | Tidak | - | Waktu pembuatan record. |

| updated_at | TIMESTAMP | Ya | - | Waktu perubahan terakhir. |


**Index/constraint dari ERD v1.1:** UNIQUE(email); INDEX(global_role, is_active).


**Catatan fisik:** Gunakan email unik. Akun nonaktif dinonaktifkan dengan is_active=false; jangan hard-delete pengguna yang sudah memiliki riwayat relasi.

### 5.2 `skills` — Identity & Access

Katalog keahlian yang dapat dipilih anggota, misalnya Game Programming, Game Design, 2D Art, 3D Modeling, dan Audio Composing.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas keahlian. |

| name | VARCHAR(100) | Tidak | UQ | Nama keahlian. |

| slug | VARCHAR(120) | Tidak | UQ | Identifier URL-friendly. |

| description | TEXT | Ya | - | Penjelasan keahlian. |

| is_active | BOOLEAN | Tidak | IDX | Menentukan apakah skill tersedia untuk dipilih. |

| created_at | TIMESTAMP | Tidak | - | Waktu pembuatan. |

| updated_at | TIMESTAMP | Ya | - | Waktu perubahan terakhir. |


**Index/constraint dari ERD v1.1:** UNIQUE(name); UNIQUE(slug); INDEX(is_active).


**Catatan fisik:** Skill yang tidak digunakan lagi sebaiknya dinonaktifkan, bukan dihapus bila sudah direferensikan.

### 5.3 `user_skills` — Identity & Access

Tabel penghubung many-to-many antara pengguna dan katalog keahlian.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| user_id | BIGINT UNSIGNED | Tidak | PK, FK | Mengacu ke users.id. |

| skill_id | BIGINT UNSIGNED | Tidak | PK, FK | Mengacu ke skills.id. |

| created_at | TIMESTAMP | Tidak | - | Waktu skill ditambahkan ke profil. |


**Index/constraint dari ERD v1.1:** PRIMARY KEY(user_id, skill_id); INDEX(skill_id).


**Catatan fisik:** Composite PK (user_id, skill_id); tidak perlu kolom id surrogate.

### 5.4 `organizers` — Opportunity & Sources

Menyimpan organisasi atau pihak penyelenggara opportunity, baik internal GameKita/PENS maupun eksternal.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas penyelenggara. |

| name | VARCHAR(180) | Tidak | IDX | Nama penyelenggara. |

| organizer_type | ENUM('internal','external') | Tidak | IDX | Klasifikasi penyelenggara. |

| website_url | VARCHAR(2048) | Ya | - | Website resmi penyelenggara. |

| description | TEXT | Ya | - | Deskripsi penyelenggara. |

| contact_email | VARCHAR(190) | Ya | - | Email kontak publik bila tersedia. |

| is_active | BOOLEAN | Tidak | IDX | Status aktif penyelenggara. |

| created_at | TIMESTAMP | Tidak | - | Waktu pembuatan. |

| updated_at | TIMESTAMP | Ya | - | Waktu perubahan terakhir. |


**Index/constraint dari ERD v1.1:** INDEX(organizer_type, is_active).


**Catatan fisik:** Organizer dinonaktifkan alih-alih dihapus jika sudah direferensikan oleh opportunity.

### 5.5 `opportunities` — Opportunity & Sources

Entitas utama untuk empat kategori: Game Jam, Competition, Workshop, dan Volunteer Opportunity; menampung data internal maupun eksternal yang telah dinormalisasi.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas opportunity. |

| organizer_id | BIGINT UNSIGNED | Ya | FK | Penyelenggara; mengacu ke organizers.id. |

| created_by_user_id | BIGINT UNSIGNED | Ya | FK | Admin/pengguna yang memasukkan atau membuat record; null dapat dipakai untuk ingestion otomatis sebelum atribusi admin. |

| origin | ENUM('internal','external') | Tidak | IDX | Asal opportunity. |

| category | ENUM('game_jam','competition','workshop','volunteer') | Tidak | IDX | Kategori opportunity. |

| title | VARCHAR(220) | Tidak | - | Judul opportunity. |

| slug | VARCHAR(240) | Tidak | UQ | Identifier URL-friendly. |

| description | LONGTEXT | Ya | - | Deskripsi lengkap. |

| location_name | VARCHAR(180) | Ya | - | Nama venue, kota, atau lokasi online. |

| location_address | VARCHAR(255) | Ya | - | Alamat lokasi bila relevan. |

| country_code | CHAR(2) | Ya | IDX | Kode negara ISO 3166-1 alpha-2 bila diketahui. |

| delivery_mode | ENUM('online','offline','hybrid') | Tidak | IDX | Format pelaksanaan. |

| participation_mode | ENUM('individual','team','both') | Tidak | IDX | Mode partisipasi yang diperbolehkan. |

| start_at | DATETIME | Ya | IDX | Tanggal dan waktu mulai. |

| end_at | DATETIME | Ya | - | Tanggal dan waktu selesai. |

| source_timezone | VARCHAR(64) | Ya | - | Zona waktu lokal dari sumber jika tersedia; default aplikasi masih TBD. |

| registration_open_at | DATETIME | Ya | - | Waktu mulai pendaftaran jika diketahui. |

| registration_deadline | DATETIME | Ya | IDX | Batas akhir pendaftaran jika diketahui. |

| capacity_limit | INT UNSIGNED | Ya | - | Batas kapasitas internal; NULL berarti tidak dibatasi/tidak diketahui. |

| capacity_basis | ENUM('entries','participants') | Ya | - | Satuan kapasitas internal: jumlah header pendaftaran (`entries`) atau jumlah anggota peserta (`participants`). Jika capacity_limit diisi, field ini wajib ditentukan; default kategori masih TBD. |

| minimum_age | TINYINT UNSIGNED | Ya | - | Batas usia minimum dari penyelenggara bila tersedia. |

| official_registration_url | VARCHAR(2048) | Ya | - | URL resmi pendaftaran eksternal; tidak digunakan untuk mengklaim pendaftaran telah sukses. |

| status | ENUM('draft','pending_verification','published','unpublished','completed','cancelled','archived') | Tidak | IDX | Status pengelolaan/publikasi dan siklus opportunity; state machine rinci A-18 perlu divalidasi. |

| published_at | DATETIME | Ya | - | Waktu publikasi. |

| created_at | TIMESTAMP | Tidak | - | Waktu pembuatan record. |

| updated_at | TIMESTAMP | Ya | - | Waktu perubahan terakhir. |


**Index/constraint dari ERD v1.1:** UNIQUE(slug); INDEX(origin, category, status); INDEX(start_at, registration_deadline); INDEX(organizer_id); INDEX(participation_mode, delivery_mode).


**Catatan fisik:** Untuk internal registration, capacity_limit NULL berarti tidak ada kuota yang ditentukan. Jika ada kuota, capacity_basis wajib bernilai entries atau participants. A-18 masih menahan finalisasi status lifecycle.

### 5.6 `event_sources` — Opportunity & Sources

Katalog sumber eksternal yang dapat disinkronkan, misalnya itch.io, GameJamPlus, Global Game Jam, Dicoding, dan Indorelawan.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas sumber. |

| name | VARCHAR(160) | Tidak | UQ | Nama platform/website/feed yang menjadi sumber data. |

| base_url | VARCHAR(2048) | Tidak | - | URL dasar sumber. |

| connector_type | ENUM('api','feed','public_page','manual_import') | Tidak | IDX | Metode connector yang digunakan. |

| status | ENUM('active','inactive') | Tidak | IDX | Status connector. |

| last_checked_at | DATETIME | Ya | - | Waktu terakhir sumber diperiksa. |

| created_at | TIMESTAMP | Tidak | - | Waktu pembuatan. |

| updated_at | TIMESTAMP | Ya | - | Waktu perubahan terakhir. |


**Index/constraint dari ERD v1.1:** UNIQUE(name); INDEX(status, connector_type).


**Catatan fisik:** Sumber yang tidak tersedia dinonaktifkan; jangan hapus histori connector atau credentials/log secrets.

### 5.7 `external_event_records` — Opportunity & Sources

Menyimpan jejak record yang ditemukan dari suatu sumber eksternal, termasuk URL asli, external ID, payload, dan hubungan ke opportunity kanonis.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas record eksternal. |

| event_source_id | BIGINT UNSIGNED | Tidak | FK | Sumber asal; mengacu ke event_sources.id. |

| opportunity_id | BIGINT UNSIGNED | Ya | FK | Opportunity JamHub yang terkait setelah normalisasi/matching. |

| external_identifier | VARCHAR(191) | Ya | - | ID record dari sumber jika tersedia. |

| source_url | VARCHAR(2048) | Tidak | - | URL halaman asli record. |

| source_url_hash | CHAR(64) | Tidak | UQ* | SHA-256 URL ternormalisasi untuk deduplikasi per sumber. |

| canonical_url | VARCHAR(2048) | Ya | - | URL kanonis bila sumber menyediakan. |

| source_title | VARCHAR(255) | Ya | - | Judul asli yang ditemukan. |

| raw_payload | JSON | Ya | - | Payload mentah yang relevan untuk audit/debug; jangan dirender sebagai HTML tepercaya. |

| review_status | ENUM('candidate','needs_review','linked','rejected') | Tidak | IDX | Status pemrosesan record eksternal. |

| first_seen_at | DATETIME | Tidak | - | Waktu pertama kali ditemukan. |

| last_seen_at | DATETIME | Tidak | - | Waktu terakhir ditemukan. |

| last_synced_at | DATETIME | Ya | - | Waktu terakhir berhasil diproses. |

| created_at | TIMESTAMP | Tidak | - | Waktu pembuatan. |

| updated_at | TIMESTAMP | Ya | - | Waktu perubahan terakhir. |


**Index/constraint dari ERD v1.1:** UNIQUE(event_source_id, source_url_hash); UNIQUE(event_source_id, external_identifier) jika external_identifier tidak null; INDEX(opportunity_id); INDEX(review_status).


**Catatan fisik:** source_url_hash harus dihitung dari URL yang dinormalisasi dan konsisten. Simpan raw_payload hanya untuk provenance/debug, jangan ditampilkan mentah.

### 5.8 `event_sync_runs` — Opportunity & Sources

Mencatat satu eksekusi sinkronisasi, baik yang dijalankan scheduler harian maupun dipicu Admin secara manual.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas run sinkronisasi. |

| trigger_type | ENUM('scheduled','manual') | Tidak | IDX | Jenis pemicu. |

| triggered_by_user_id | BIGINT UNSIGNED | Ya | FK | Admin yang memicu secara manual; null untuk scheduler. |

| status | ENUM('running','succeeded','partial_failed','failed','skipped') | Tidak | IDX | Status keseluruhan run. |

| started_at | DATETIME | Tidak | IDX | Waktu mulai. |

| finished_at | DATETIME | Ya | - | Waktu selesai. |

| summary | TEXT | Ya | - | Ringkasan hasil. |

| created_at | TIMESTAMP | Tidak | - | Waktu record dibuat. |


**Index/constraint dari ERD v1.1:** INDEX(trigger_type, started_at); INDEX(status, started_at).


**Catatan fisik:** Satu row untuk satu pemicu scheduled atau manual. Waktu disimpan sebagai instant UTC; timezone penjadwalan A-12 belum diputuskan.

### 5.9 `event_sync_logs` — Opportunity & Sources

Mencatat hasil sinkronisasi setiap sumber dalam satu run agar kegagalan satu connector tidak menghilangkan hasil connector lain.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas log per sumber. |

| event_sync_run_id | BIGINT UNSIGNED | Tidak | FK | Run induk; mengacu ke event_sync_runs.id. |

| event_source_id | BIGINT UNSIGNED | Tidak | FK | Sumber yang diproses. |

| status | ENUM('succeeded','partial_failed','failed','skipped') | Tidak | IDX | Hasil connector. |

| records_found | INT UNSIGNED | Tidak | - | Jumlah kandidat ditemukan. |

| records_created | INT UNSIGNED | Tidak | - | Jumlah record baru. |

| records_updated | INT UNSIGNED | Tidak | - | Jumlah record diperbarui. |

| records_linked | INT UNSIGNED | Tidak | - | Jumlah record yang ditautkan ke opportunity kanonis. |

| records_flagged | INT UNSIGNED | Tidak | - | Jumlah record yang perlu review. |

| error_summary | TEXT | Ya | - | Ringkasan error yang tidak mengandung secret. |

| started_at | DATETIME | Tidak | - | Waktu mulai connector. |

| finished_at | DATETIME | Ya | - | Waktu selesai connector. |


**Index/constraint dari ERD v1.1:** UNIQUE(event_sync_run_id, event_source_id); INDEX(event_source_id, started_at).


**Catatan fisik:** UNIQUE(event_sync_run_id, event_source_id) menjamin satu ringkasan per sumber per run. Satu connector gagal tidak menghentikan connector lain.

### 5.10 `teams` — Teams & Recruitment

Menyimpan identitas tim pengembangan game dan ketua tim saat ini.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas tim. |

| name | VARCHAR(140) | Tidak | - | Nama tim. |

| slug | VARCHAR(160) | Tidak | UQ | Identifier URL-friendly. |

| description | TEXT | Ya | - | Deskripsi tim. |

| created_by_user_id | BIGINT UNSIGNED | Tidak | FK | Pengguna pembuat tim. |

| captain_user_id | BIGINT UNSIGNED | Tidak | FK | Ketua tim saat ini; harus merupakan anggota aktif tim menurut validasi aplikasi. |

| status | ENUM('active','archived') | Tidak | IDX | Status tim. |

| created_at | TIMESTAMP | Tidak | - | Waktu pembuatan. |

| updated_at | TIMESTAMP | Ya | - | Waktu perubahan terakhir. |


**Index/constraint dari ERD v1.1:** UNIQUE(slug); INDEX(captain_user_id); INDEX(status).


**Catatan fisik:** Captain harus anggota aktif dari team yang sama. FK captain_user_id -> users.id saja tidak cukup; tegakkan dengan service transaction dan feature test.

### 5.11 `team_members` — Teams & Recruitment

Mencatat keanggotaan pengguna dalam tim. Satu pengguna boleh mempunyai beberapa record keanggotaan di tim berbeda.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas keanggotaan. |

| team_id | BIGINT UNSIGNED | Tidak | FK | Tim terkait. |

| user_id | BIGINT UNSIGNED | Tidak | FK | Anggota terkait. |

| status | ENUM('active','left') | Tidak | IDX | Status keanggotaan. |

| joined_at | DATETIME | Tidak | - | Waktu bergabung. |

| left_at | DATETIME | Ya | - | Waktu keluar bila sudah tidak aktif. |

| invited_by_user_id | BIGINT UNSIGNED | Ya | FK | Pengguna yang mengundang/menambahkan anggota jika berlaku. |

| created_at | TIMESTAMP | Tidak | - | Waktu pembuatan. |

| updated_at | TIMESTAMP | Ya | - | Waktu perubahan terakhir. |


**Index/constraint dari ERD v1.1:** UNIQUE(team_id, user_id); INDEX(user_id, status); INDEX(team_id, status).


**Catatan fisik:** UNIQUE(team_id, user_id) berarti satu row per pasangan; keluar lalu bergabung kembali mengaktifkan row yang sama. Ini bukan histori lengkap untuk setiap periode keanggotaan.

### 5.12 `team_captain_transfers` — Teams & Recruitment

Audit riwayat perpindahan kepemimpinan tim, termasuk ketua lama, ketua baru, pelaku, dan waktu transfer.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas riwayat transfer. |

| team_id | BIGINT UNSIGNED | Tidak | FK | Tim yang mengalami transfer. |

| previous_captain_user_id | BIGINT UNSIGNED | Tidak | FK | Ketua sebelum transfer. |

| new_captain_user_id | BIGINT UNSIGNED | Tidak | FK | Ketua setelah transfer. |

| transferred_by_user_id | BIGINT UNSIGNED | Tidak | FK | Pengguna yang melakukan transfer; normalnya ketua lama. |

| note | TEXT | Ya | - | Catatan transfer bila diperlukan. |

| transferred_at | DATETIME | Tidak | IDX | Waktu transfer. |


**Index/constraint dari ERD v1.1:** INDEX(team_id, transferred_at); INDEX(new_captain_user_id).


**Catatan fisik:** Tabel audit tetap ada pada rancangan; A-17 tentang kebutuhan wajib audit belum dikonfirmasi. Simpan transfer sebagai append-only.

### 5.13 `development_roles` — Teams & Recruitment

Katalog peran dalam pengembangan game, misalnya Game Programmer, Game Designer, Game Artist, Sound Designer, Game Producer, dan QA Tester.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas role. |

| name | VARCHAR(120) | Tidak | UQ | Nama role. |

| slug | VARCHAR(140) | Tidak | UQ | Identifier role. |

| description | TEXT | Ya | - | Deskripsi tanggung jawab. |

| is_active | BOOLEAN | Tidak | IDX | Ketersediaan role. |

| created_at | TIMESTAMP | Tidak | - | Waktu pembuatan. |

| updated_at | TIMESTAMP | Ya | - | Waktu perubahan terakhir. |


**Index/constraint dari ERD v1.1:** UNIQUE(name); UNIQUE(slug); INDEX(is_active).


**Catatan fisik:** Jangan hard-delete role yang telah dipakai; gunakan is_active=false.

### 5.14 `team_member_roles` — Teams & Recruitment

Mencatat satu atau lebih development role yang diberikan kepada suatu keanggotaan tim.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas assignment role. |

| team_member_id | BIGINT UNSIGNED | Tidak | FK | Keanggotaan tim yang menerima role. |

| development_role_id | BIGINT UNSIGNED | Tidak | FK | Role yang diberikan. |

| assigned_by_user_id | BIGINT UNSIGNED | Tidak | FK | Ketua tim yang menetapkan role. |

| status | ENUM('active','inactive') | Tidak | IDX | Status assignment. |

| assigned_at | DATETIME | Tidak | - | Waktu role diberikan. |

| ended_at | DATETIME | Ya | - | Waktu assignment dihentikan. |

| created_at | TIMESTAMP | Tidak | - | Waktu record dibuat. |


**Index/constraint dari ERD v1.1:** UNIQUE(team_member_id, development_role_id); INDEX(development_role_id, status).


**Catatan fisik:** A-07 disetujui: beberapa role aktif boleh dimiliki satu membership. UNIQUE(team_member_id, development_role_id) mencegah assignment role yang sama dua kali. Role lama dapat diaktifkan kembali pada row yang sama.

### 5.15 `team_recruitments` — Teams & Recruitment

Menyimpan lowongan anggota tim. Setiap lowongan terkait tepat satu development role dan mempunyai jumlah slot.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas lowongan. |

| team_id | BIGINT UNSIGNED | Tidak | FK | Tim yang membuka lowongan. |

| opportunity_id | BIGINT UNSIGNED | Ya | FK | Opportunity yang dituju; NULL berarti lowongan umum tim, terisi berarti lowongan terkait opportunity tertentu (A-06 disetujui). |

| development_role_id | BIGINT UNSIGNED | Tidak | FK | Satu role yang dicari pada lowongan. |

| created_by_user_id | BIGINT UNSIGNED | Tidak | FK | Ketua tim pembuat lowongan. |

| description | TEXT | Ya | - | Deskripsi kebutuhan dan kualifikasi. |

| slots_total | SMALLINT UNSIGNED | Tidak | - | Total slot yang tersedia; harus lebih dari nol. |

| deadline_at | DATETIME | Ya | - | Batas lamaran jika ditetapkan. |

| status | ENUM('draft','open','filled','closed','cancelled') | Tidak | IDX | Status lowongan. |

| created_at | TIMESTAMP | Tidak | - | Waktu pembuatan. |

| updated_at | TIMESTAMP | Ya | - | Waktu perubahan terakhir. |


**Index/constraint dari ERD v1.1:** INDEX(team_id, status); INDEX(opportunity_id, status); INDEX(development_role_id).


**Catatan fisik:** A-06 disetujui: opportunity_id NULL = lowongan umum; terisi = lowongan khusus opportunity. slots_total wajib > 0. accepted applications mengonsumsi slot; pending tidak menahan slot.

### 5.16 `recruitment_applications` — Teams & Recruitment

Menyimpan riwayat lamaran anggota ke lowongan tim, termasuk keputusan ketua. Riwayat rejected tidak ditimpa ketika anggota melamar ulang.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas lamaran. |

| team_recruitment_id | BIGINT UNSIGNED | Tidak | FK | Lowongan yang dilamar. |

| applicant_user_id | BIGINT UNSIGNED | Tidak | FK | Pengguna pelamar. |

| message | TEXT | Ya | - | Pesan atau motivasi pelamar. |

| portfolio_url | VARCHAR(2048) | Ya | - | Tautan portofolio yang disertakan untuk lamaran. |

| status | ENUM('pending','accepted','rejected','expired') | Tidak | IDX | Status lamaran; `expired` diberikan sistem ketika slot lowongan telah penuh. |

| reviewed_by_user_id | BIGINT UNSIGNED | Ya | FK | Ketua tim yang mengambil keputusan manual (accepted/rejected); NULL untuk auto-expired. |

| reviewed_at | DATETIME | Ya | - | Waktu keputusan. |

| rejection_reason | TEXT | Ya | - | Alasan penolakan jika diisi. |

| active_application_key | CHAR(64) | Ya | UQ* | Guard unik untuk lamaran aktif per pasangan lowongan-pelamar; diisi selama pending/accepted, NULL untuk rejected/expired. Kebijakan A-08 masih proposed. |

| expired_at | DATETIME | Ya | - | Waktu sistem mengubah lamaran pending menjadi expired karena seluruh slot vacancy terisi. |

| applied_at | DATETIME | Tidak | IDX | Waktu pengajuan. |

| created_at | TIMESTAMP | Tidak | - | Waktu pembuatan record. |

| updated_at | TIMESTAMP | Ya | - | Waktu perubahan terakhir. |


**Index/constraint dari ERD v1.1:** UNIQUE(active_application_key) [aktif hanya jika A-08 disahkan]; INDEX(team_recruitment_id, status); INDEX(applicant_user_id, applied_at); INDEX(team_recruitment_id, expired_at).


**Catatan fisik:** A-09 disetujui: saat jumlah accepted mencapai slots_total, vacancy menjadi filled dan seluruh pending lain pada vacancy tersebut menjadi expired dalam transaksi acceptance yang sama. expired_at diisi; reviewed_by_user_id dan reviewed_at tetap NULL untuk auto-expire. A-08 unique active application key masih proposed.

### 5.17 `opportunity_participations` — Participation

Menyimpan satu pendaftaran atau catatan partisipasi untuk satu opportunity, baik dilakukan secara individual maupun oleh satu tim.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas partisipasi/pendaftaran. |

| opportunity_id | BIGINT UNSIGNED | Tidak | FK | Opportunity yang diikuti. |

| participation_mode | ENUM('individual','team') | Tidak | IDX | Jenis partisipasi pada record ini. |

| team_id | BIGINT UNSIGNED | Ya | FK | Tim untuk partisipasi team; NULL untuk individual. |

| created_by_user_id | BIGINT UNSIGNED | Tidak | FK | Member atau ketua yang membuat record. |

| registration_channel | ENUM('internal','external') | Tidak | IDX | Jalur pendaftaran resmi opportunity. |

| status | ENUM('pending_review','approved','rejected','cancelled','planned','self_reported_registered','self_reported_attended','organizer_verified') | Tidak | IDX | Status internal JamHub; `pending_review` dan `approved` menahan kapasitas untuk pendaftaran internal. |

| capacity_reserved_at | DATETIME | Ya | - | Waktu kapasitas internal ditahan saat pendaftaran `pending_review`; NULL untuk external atau tanpa kapasitas. |

| roster_snapshot_at | DATETIME | Ya | - | Waktu roster team disalin ke participation_members dan dikunci; digunakan untuk participation_mode=team. |

| external_link_opened_at | DATETIME | Ya | - | Waktu link resmi eksternal dibuka bila dicatat. |

| reviewed_by_user_id | BIGINT UNSIGNED | Ya | FK | Admin/reviewer yang memutuskan pendaftaran internal. |

| reviewed_at | DATETIME | Ya | - | Waktu review. |

| decision_note | TEXT | Ya | - | Catatan persetujuan/penolakan. |

| self_reported_at | DATETIME | Ya | - | Waktu pengguna melakukan pelaporan mandiri. |

| organizer_evidence_url | VARCHAR(2048) | Ya | - | Tautan bukti dari penyelenggara bila ada; tidak otomatis mengubah status tanpa verifikasi. |

| created_at | TIMESTAMP | Tidak | - | Waktu pembuatan. |

| updated_at | TIMESTAMP | Ya | - | Waktu perubahan terakhir. |


**Index/constraint dari ERD v1.1:** INDEX(opportunity_id, status); INDEX(team_id, opportunity_id); INDEX(created_by_user_id, created_at); INDEX(registration_channel, status); INDEX(opportunity_id, capacity_reserved_at).


**Catatan fisik:** A-04 disetujui: internal pending_review langsung menahan kapasitas; approved tetap menahan; rejected/cancelled melepas. Tidak ada waiting list pada MVP. Team roster snapshot dibuat saat submit dan dikunci. Hanya Admin boleh approve/reject.

### 5.18 `participation_members` — Participation

Menyimpan daftar anggota yang tercakup pada setiap partisipasi, termasuk snapshot roster tim saat pendaftaran. Ini menjadi dasar penegakan satu tim per opportunity.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas peserta pada satu partisipasi. |

| opportunity_participation_id | BIGINT UNSIGNED | Tidak | FK | Partisipasi induk. |

| opportunity_id | BIGINT UNSIGNED | Tidak | FK | Opportunity yang sama; disimpan untuk constraint unik per opportunity. |

| user_id | BIGINT UNSIGNED | Tidak | FK | Anggota peserta. |

| role_snapshot | JSON | Ya | - | Snapshot JSON berisi seluruh development_role_id dan nama role anggota pada saat pendaftaran diajukan; mendukung lebih dari satu role per anggota. |

| active_participation_key | CHAR(64) | Ya | UQ* | Guard unik agar satu pengguna tidak aktif pada lebih dari satu partisipasi untuk opportunity yang sama. |

| added_at | DATETIME | Tidak | - | Waktu anggota dimasukkan ke roster. |


**Index/constraint dari ERD v1.1:** UNIQUE(opportunity_participation_id, user_id); UNIQUE(active_participation_key); INDEX(opportunity_id, user_id).


**Catatan fisik:** A-15/A-16 disetujui: snapshot anggota dan role disimpan saat team submission; setelah submit roster tidak dapat diedit melalui team management. active_participation_key unik menegakkan satu partisipasi aktif per user per opportunity.

### 5.19 `event_bookmarks` — Participation & Discovery

Menyimpan opportunity yang disimpan sebagai bookmark oleh Member.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas bookmark. |

| user_id | BIGINT UNSIGNED | Tidak | FK | Member pemilik bookmark. |

| opportunity_id | BIGINT UNSIGNED | Tidak | FK | Opportunity yang disimpan. |

| created_at | TIMESTAMP | Tidak | - | Waktu bookmark dibuat. |


**Index/constraint dari ERD v1.1:** UNIQUE(user_id, opportunity_id); INDEX(opportunity_id).


**Catatan fisik:** Fitur P1; jika waktu MVP terbatas, tabel boleh dibuat belakangan tanpa memengaruhi transaksi inti.

### 5.20 `event_suggestions` — Opportunity & Sources

Menyimpan usulan opportunity eksternal dari Member untuk ditinjau Admin.

| Field | MySQL type | NULL? | Key | Keterangan |
|---|---|---|---|---|

| id | BIGINT UNSIGNED | Tidak | PK | Identitas usulan. |

| suggested_by_user_id | BIGINT UNSIGNED | Tidak | FK | Member pengusul. |

| suggested_title | VARCHAR(220) | Tidak | - | Judul yang diusulkan. |

| source_url | VARCHAR(2048) | Tidak | - | URL sumber. |

| category | ENUM('game_jam','competition','workshop','volunteer') | Tidak | IDX | Kategori yang diusulkan. |

| notes | TEXT | Ya | - | Catatan tambahan. |

| status | ENUM('pending','accepted','rejected') | Tidak | IDX | Status review. |

| reviewed_by_user_id | BIGINT UNSIGNED | Ya | FK | Admin yang memeriksa. |

| reviewed_at | DATETIME | Ya | - | Waktu review. |

| decision_note | TEXT | Ya | - | Catatan keputusan. |

| opportunity_id | BIGINT UNSIGNED | Ya | FK | Opportunity yang dibuat/ditautkan jika disetujui. |

| created_at | TIMESTAMP | Tidak | - | Waktu pengajuan. |

| updated_at | TIMESTAMP | Ya | - | Waktu perubahan terakhir. |


**Index/constraint dari ERD v1.1:** INDEX(status, created_at); INDEX(suggested_by_user_id).


**Catatan fisik:** Fitur P1; jika waktu MVP terbatas, tabel boleh dibuat belakangan. Usulan tidak otomatis menjadi published opportunity.

## 6. Aturan FK dan penghapusan
Prinsip utama: data historis dan audit tidak dihapus secara cascade dari entitas induk. Gunakan soft-disable (`is_active=false`, status `archived`/`left`/`inactive`) untuk akun, organizer, sumber, skill, role, tim, opportunity, atau lowongan yang sudah memiliki riwayat.

| Relasi | On delete yang direkomendasikan | Alasan |
|---|---|---|
| `users` → `user_skills` | CASCADE | Baris pivot tidak bermakna tanpa user; hard-delete user tetap dibatasi relasi historis lain. |
| `skills` → `user_skills` | RESTRICT | Skill yang terpakai dinonaktifkan, bukan dihapus. |
| `organizers` → `opportunities` | SET NULL atau RESTRICT | Pertahankan opportunity; lebih baik nonaktifkan organizer. |
| `event_sources` → external records/logs | RESTRICT | Pertahankan provenance dan audit sinkronisasi; nonaktifkan source. |
| `event_sync_runs` → `event_sync_logs` | CASCADE hanya untuk pembersihan run yang memang diizinkan; default operasional RESTRICT | Log merupakan audit run. Retensi perlu ditetapkan. |
| `opportunities` → participations/recruitments | RESTRICT | Riwayat partisipasi/lowongan tidak boleh hilang bersama event. |
| `opportunities` → bookmarks | CASCADE | Bookmark hanya relasi kenyamanan; boleh ikut hilang saat opportunity dihapus permanen. |
| `teams` → members/recruitments/participations/transfers | RESTRICT | Arsipkan tim; pertahankan riwayat. |
| `team_recruitments` → applications | RESTRICT | Lamaran adalah riwayat transaksi. Tutup lowongan, jangan hapus. |
| `opportunity_participations` → participation_members | RESTRICT | Snapshot roster adalah bukti siapa yang diajukan; gunakan cancel, bukan delete. |
| Reviewer FK (`reviewed_by_user_id`) | SET NULL | Pertahankan transaksi jika akun reviewer dihapus permanen; normalnya akun dinonaktifkan. |
| Creator/applicant/member FK | RESTRICT | Menjaga audit dan riwayat. |

Catatan: aturan ON DELETE final harus konsisten dengan kebijakan retensi akun dan audit. Rekomendasi ini tidak dijalankan sebagai DDL pada tahap ini.

## 7. Indeks dan constraint inti
### 7.1 Unique constraints
| Table | Unique key | Tujuan | Status |
|---|---|---|---|
| users | email | Login identity | Wajib |
| skills | name, slug | Mencegah skill duplikat | Wajib |
| user_skills | (user_id, skill_id) | Pivot unik | Wajib |
| opportunities | slug | URL unik | Wajib |
| event_sources | name | Nama source unik | Wajib |
| external_event_records | (event_source_id, source_url_hash) | Deduplikasi per source | Wajib |
| external_event_records | (event_source_id, external_identifier) | ID eksternal unik bila ada | Wajib jika identifier tersedia |
| event_sync_logs | (event_sync_run_id, event_source_id) | Satu log per source per run | Wajib |
| teams | slug | URL tim unik | Wajib |
| team_members | (team_id, user_id) | Satu row membership per pasangan | Wajib pada model saat ini |
| team_member_roles | (team_member_id, development_role_id) | Cegah role assignment ganda | Wajib |
| event_bookmarks | (user_id, opportunity_id) | Bookmark unik | Wajib jika fitur dipasang |
| participation_members | (opportunity_participation_id, user_id) | Anggota tidak berulang di snapshot yang sama | Wajib |
| participation_members | active_participation_key | Satu user aktif pada satu opportunity | Wajib; key nullable sesuai status |
| recruitment_applications | active_application_key | Satu lamaran aktif per pair | **Opsional sampai A-08 disahkan** |

MySQL unique index mengizinkan beberapa nilai NULL pada kolom yang nullable. Ini memungkinkan key kondisional dikosongkan setelah record menjadi `rejected`, `expired`, atau `cancelled`, sementara nilai aktif tetap harus unik. Rujukan: [MySQL CREATE INDEX - Unique Indexes](https://dev.mysql.com/doc/refman/8.4/en/create-index.html).

### 7.2 Indeks pencarian utama
- `opportunities(origin, category, status)` untuk discovery/filter; `opportunities(start_at, registration_deadline)` untuk urutan waktu dan deadline.
- `team_members(user_id, status)` dan `team_members(team_id, status)` untuk roster.
- `team_recruitments(team_id, status)`, `team_recruitments(opportunity_id, status)` untuk lowongan.
- `recruitment_applications(team_recruitment_id, status)` untuk antrian ketua dan auto-expiration.
- `opportunity_participations(opportunity_id, status, capacity_reserved_at)` untuk hitung reservasi; `participation_members(opportunity_id, user_id)` untuk konflik per peserta.
- `external_event_records(review_status)` dan `(event_source_id, source_url_hash)` untuk review/dedup.

Jangan menambah index tanpa query yang jelas. Index menambah biaya insert/update dan storage. Nama index harus eksplisit, singkat, serta dicek agar tidak melebihi batas identifier MySQL.

## 8. Aturan transaksi database
### 8.1 Recruitment acceptance (A-09 disetujui)
1. Mulai transaction.
2. Ambil row `team_recruitments` dengan `SELECT ... FOR UPDATE` berdasarkan primary key.
3. Periksa status vacancy masih `open`; hitung jumlah aplikasi `accepted` setelah lock.
4. Periksa lamaran target masih `pending`, pemohon belum melanggar aturan membership, dan pengguna yang bertindak adalah ketua aktif team.
5. Ubah aplikasi target menjadi `accepted`, buat/aktifkan `team_members`, dan buat/aktifkan `team_member_roles` sesuai `development_role_id` lowongan.
6. Hitung ulang jumlah accepted. Jika mencapai `slots_total`, ubah vacancy menjadi `filled` dan ubah semua aplikasi lain yang masih `pending` pada vacancy itu menjadi `expired`, isi `expired_at`, kosongkan `active_application_key`.
7. Commit. Jika satu langkah gagal, rollback seluruh perubahan.

Pending recruitment applications **tidak** menahan slot. Slot dikonsumsi saat application accepted. Race condition diselesaikan dengan lock pada row vacancy; seluruh penerimaan untuk vacancy yang sama harus mengunci row yang sama.

### 8.2 Internal opportunity registration (A-04 disetujui)
1. Mulai transaction.
2. Lock row `opportunities` (`FOR UPDATE`) agar dua pengajuan untuk opportunity yang sama tidak sama-sama membaca kapasitas tersedia.
3. Periksa origin internal, status boleh didaftarkan, participation mode, eligibility, deadline, dan capacity_limit.
4. Hitung reservasi existing: status `pending_review` dan `approved` menahan kapasitas; `rejected` dan `cancelled` tidak. Untuk `capacity_basis=entries`, hitung header; untuk `participants`, hitung `participation_members` pada header yang menahan kapasitas.
5. Jika penuh, tolak submit. Tidak ada waiting list pada MVP.
6. Jika tersedia, buat header `opportunity_participations` berstatus `pending_review`, isi `capacity_reserved_at`, buat `participation_members`; untuk mode team, salin roster dan role snapshot dan isi `roster_snapshot_at`.
7. Buat active keys untuk semua participant sesuai status aktif dan commit.
8. Jika Admin menolak/cancel, lepaskan capacity reservation dan active keys dalam transaction. Jika Admin approve, kapasitas tetap terpakai; tidak ada reservasi kedua.

### 8.3 Team captain transfer
1. Mulai transaction dan lock row `teams`.
2. Pastikan aktor masih captain, target adalah `team_members` aktif dari team yang sama.
3. Update `teams.captain_user_id` dan insert row `team_captain_transfers`.
4. Commit bersama-sama.

### 8.4 External synchronization
- Satu `event_sync_runs` merepresentasikan satu eksekusi scheduled/manual.
- Satu `event_sync_logs` untuk tiap source yang dicoba.
- Deduplikasi menggunakan `(event_source_id, source_url_hash)` dan external identifier bila tersedia.
- Upsert/import harus idempotent; kegagalan connector per-source dicatat dan tidak menghentikan source lain.
- Raw payload tidak boleh ditampilkan sebagai HTML tepercaya dan error log tidak boleh memuat token/secret.

MySQL InnoDB `SELECT ... FOR UPDATE` mengunci record yang dibaca dan lock dilepas ketika transaksi commit/rollback; locking reads memerlukan transaction/autocommit off. Rujukan: [MySQL Locking Reads](https://dev.mysql.com/doc/refman/8.4/en/innodb-locking-reads.html).

## 9. Urutan dependency pembuatan tabel (rencana, bukan migration)
1. `users`, `skills`, `organizers`, `event_sources`, `development_roles`.
2. `user_skills`.
3. `opportunities`.
4. `external_event_records`, `event_sync_runs`, `event_sync_logs`, `event_suggestions`.
5. `teams`, `team_members`, `team_captain_transfers`.
6. `team_member_roles`, `team_recruitments`.
7. `recruitment_applications`.
8. `opportunity_participations`.
9. `participation_members`, `event_bookmarks`.

Karena `teams.captain_user_id` mengacu ke `users`, tidak ada siklus FK wajib ke `team_members`; aturan captain harus menjadi anggota aktif ditegakkan melalui service dan transaction, kecuali kelak diputuskan memakai composite FK.

## 10. Keputusan yang masih terbuka
| ID | Topik | Dampak fisik |
|---|---|---|
| A-01 | Akses Visitor | Tidak mengubah tabel inti; memengaruhi route/middleware. |
| A-03 | Kepemilikan/pengelolaan event internal | Dapat memengaruhi `created_by_user_id` dan otorisasi. |
| A-08 | Satu lamaran pending/accepted per pelamar per vacancy | Menentukan apakah unique index `active_application_key` wajib. |
| A-10 | Deadline recruitment | Menentukan kapan status vacancy ditutup otomatis. |
| A-12 | Jam & timezone sinkronisasi harian | Menentukan scheduler timezone dan default timezone event. |
| A-13 | Aturan canonical matching event | Menentukan algoritme matching dan kebutuhan kolom canonical identifier; tidak perlu mengubah FK dasar saat ini. |
| A-14 | Bukti external verified | Menentukan apakah `organizer_evidence_url` cukup atau perlu tabel evidence/audit tambahan. |
| A-17 | Audit captain transfer | `team_captain_transfers` sudah disiapkan; keputusan apakah wajib dipertahankan masih terbuka. |
| A-18 | Lifecycle opportunity | Menentukan enum/check state `opportunities.status`; perlu diputuskan sebelum migration final. |
| A-20 | Notifikasi MVP | Dapat memerlukan tabel notifications atau cukup notifikasi sesi; belum ditambahkan. |
| A-22 | Versi MySQL & engine terpasang | Wajib verifikasi MySQL 8.4 LTS/patch dan InnoDB pada CachyOS sebelum migration. |
| A-23 | Implementasi session authentication tanpa Node | Memilih manual Blade auth atau paket yang tidak membutuhkan frontend build. |
| A-24 | Default capacity_basis | Kolom tersedia; aturan kategori mana yang menghitung `entries` versus `participants` belum diputuskan. |
| A-25 | Koreksi roster setelah submit | Menentukan apakah cancel + resubmit atau Admin override diperlukan. |
| A-26 | Reopen vacancy `filled` | Menentukan apakah slots_total boleh dinaikkan dan siapa yang boleh membuka ulang. |
| A-27 | Slot setelah anggota accepted keluar | Menentukan apakah slot accepted tetap digunakan atau dapat dilepas/rekrut pengganti. |
| A-28 | Primary role | Multi-role sudah disetujui; apakah satu role perlu ditandai primary masih terbuka. |

### Keputusan yang telah dikunci
A-02 Admin-only approval; A-04 pending internal registration menahan kapasitas dan tanpa waitlist; A-06 vacancy umum atau opportunity-linked; A-07 multi-role; A-09 pending lain auto-expired ketika slots penuh; A-15/A-16 snapshot roster dan lock setelah submit.

## 11. Checklist kesiapan sebelum migration
- [ ] Jalankan `mysql --version` dan catat versi server, bukan hanya client.
- [ ] Jalankan `SELECT VERSION();` dan `SHOW ENGINES;`; pastikan InnoDB tersedia dan default.
- [ ] Pastikan database/schema menggunakan `utf8mb4` dan collation yang didukung server.
- [ ] Putuskan A-08, A-12, A-18, A-22, A-24, A-25, A-26, dan A-27 yang berdampak langsung pada constraint atau lifecycle.
- [ ] Review FK `ON DELETE` dan kebijakan soft-delete/retention.
- [ ] Review daftar index terhadap query halaman discovery, admin queue, roster, recruitment, dan participation.
- [ ] Buat migration hanya setelah physical design disetujui.
- [ ] Buat feature tests untuk recruitment capacity race, auto-expire, internal capacity reservation, duplicate participation, roster snapshot lock, dan captain transfer.

**Tidak ada migration, SQL DDL, atau perubahan database yang dibuat pada dokumen ini.**

## 12. Referensi
- GameKita JamHub — ERD & Data Dictionary v1.1 (GKJH-ERD-DD-001).
- GameKita JamHub — SRS v1.0 (GKJH-SRS-001).
- GameKita JamHub — Use Case Description v1.0 (GKJH-UCD-001).
- GameKita JamHub — Activity Diagram v1.0 (GKJH-AD-001).
- GameKita JamHub — Sequence Diagram v1.0.
- MySQL 8.4 Reference Manual: [General FAQ / LTS](https://dev.mysql.com/doc/refman/8.4/en/faqs-general.html); [InnoDB tables](https://dev.mysql.com/doc/refman/8.4/en/using-innodb-tables.html); [CREATE TABLE / CHECK constraints](https://dev.mysql.com/doc/refman/8.4/en/create-table.html); [Locking reads](https://dev.mysql.com/doc/refman/8.4/en/innodb-locking-reads.html); [Unique indexes and NULL](https://dev.mysql.com/doc/refman/8.4/en/create-index.html).

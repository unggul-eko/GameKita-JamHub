# GameKita JamHub — Activity Diagram v1.0

**Document ID:** GKJH-AD-001  
**Version:** 1.0  
**Status:** Draft for Review  
**Date:** 22 November 2026  
**Reference:** SRS v1.0 and Use Case Description v1.0

## Tujuan dan notasi
Dokumen ini memvisualisasikan alur aktivitas untuk use case JamHub. Diagram mengikuti UCD v1.0; aturan yang belum diputuskan tetap ditandai sebagai TBD.

- Lingkaran penuh: initial node.
- Persegi panjang membulat: activity/action.
- Belah ketupat: decision/merge.
- Lingkaran ganda: activity final.
- Warna node: aktor/penanggung jawab (lihat README).
- Label panah: kondisi cabang.
- Catatan kuning: asumsi atau kebijakan yang masih perlu divalidasi.
- Berkas SVG dapat diedit sebagai vector; berkas DOT adalah sumber diagram Graphviz.

## Indeks diagram

### AD-01 — Autentikasi Pengguna

**Cakupan:** UC-01 | FR-AUTH-01, FR-AUTH-02  
**Tujuan:** Registrasi, login, dan logout

![Autentikasi Pengguna](AD-01-Authentication.png)

Sumber: [AD-01-Authentication.dot](AD-01-Authentication.dot) · [AD-01-Authentication.svg](AD-01-Authentication.svg)

**Catatan diagram:** Catatan validasi: field registrasi dan metode verifikasi akun belum ditentukan dalam SRS/UCD; validasi sebelum implementasi.

### AD-02 — Profil, Skills, dan Opportunity Discovery

**Cakupan:** UC-02–UC-06 | FR-PROF-01..03, FR-OPP-01..04, FR-SRC-10  
**Tujuan:** Pengelolaan profil, pencarian, detail, bookmark, dan usulan

![Profil, Skills, dan Opportunity Discovery](AD-02-Profile-Opportunity-Discovery.png)

Sumber: [AD-02-Profile-Opportunity-Discovery.dot](AD-02-Profile-Opportunity-Discovery.dot) · [AD-02-Profile-Opportunity-Discovery.svg](AD-02-Profile-Opportunity-Discovery.svg)

**Catatan diagram:** Asumsi A-01: akses Visitor ke daftar/detail publik belum diputuskan. Bookmark dan usulan opportunity memerlukan Member terautentikasi. UC-05 dan UC-06 berprioritas P1.

### AD-03 — Administrasi Opportunity dan Verifikasi

**Cakupan:** UC-06, UC-07, UC-13 | FR-ADMIN-01, FR-ADMIN-03, FR-SRC-08, FR-SRC-10  
**Tujuan:** CRUD opportunity/organizer, review usulan/impor, verifikasi, dan publikasi

![Administrasi Opportunity dan Verifikasi](AD-03-Opportunity-Administration.png)

Sumber: [AD-03-Opportunity-Administration.dot](AD-03-Opportunity-Administration.dot) · [AD-03-Opportunity-Administration.svg](AD-03-Opportunity-Administration.svg)

**Catatan diagram:** TBD: hak publikasi opportunity internal/panitia (A-03), state lifecycle dan merge/reject state (A-18). Usulan member berprioritas P1.

### AD-04 — Konfigurasi Sumber dan Sinkronisasi Eksternal

**Cakupan:** UC-08–UC-12, UC-14 | FR-SRC-01–FR-SRC-09  
**Tujuan:** Sinkronisasi harian/manual, retrieval, normalisasi, deduplikasi, dan logging

![Konfigurasi Sumber dan Sinkronisasi Eksternal](AD-04-External-Synchronization.png)

Sumber: [AD-04-External-Synchronization.dot](AD-04-External-Synchronization.dot) · [AD-04-External-Synchronization.svg](AD-04-External-Synchronization.svg)

**Catatan diagram:** TBD: jam dan timezone sinkronisasi (A-12), aturan canonical matching/konflik (A-13), kebijakan record tidak lengkap, dan overlap run. Kegagalan satu connector tidak menghentikan connector lain.

### AD-05 — Pembentukan dan Manajemen Tim

**Cakupan:** UC-15–UC-17, UC-21 | FR-TEAM-01–04, FR-ROLE-01–02  
**Tujuan:** Create team, lihat roster, edit tim, transfer captaincy, dan role assignment

![Pembentukan dan Manajemen Tim](AD-05-Team-Management.png)

Sumber: [AD-05-Team-Management.dot](AD-05-Team-Management.dot) · [AD-05-Team-Management.svg](AD-05-Team-Management.svg)

**Catatan diagram:** TBD: field wajib tim, cakupan keunikan nama/limit pembuatan (UC-15); kebijakan visibilitas roster (UC-16); audit history transfer ketua (A-17); satu anggota boleh memiliki beberapa role/primary role (A-07).

### AD-06 — Recruitment dan Penerimaan Anggota

**Cakupan:** UC-18–UC-20, UC-22 | FR-REC-01–07, BR-06–10  
**Tujuan:** Create vacancy, apply/reapply, review, row lock, dan atomic add-member

![Recruitment dan Penerimaan Anggota](AD-06-Team-Recruitment.png)

Sumber: [AD-06-Team-Recruitment.dot](AD-06-Team-Recruitment.dot) · [AD-06-Team-Recruitment.svg](AD-06-Team-Recruitment.svg)

**Catatan diagram:** TBD A-06: lowongan umum atau terkait event. A-08: satu pending application masih proposed. A-09: nasib lamaran pending lain saat slot penuh belum diputuskan. A-10: kebijakan deadline belum final. Tidak ada auto-expire yang diasumsikan di diagram ini.

### AD-07 — Pendaftaran Opportunity Internal

**Cakupan:** UC-23–UC-25, UC-29 | FR-PART-01–04, FR-ADMIN-02, FR-PART-07  
**Tujuan:** Pendaftaran individual/tim, validasi konflik, pending review, approval/rejection

![Pendaftaran Opportunity Internal](AD-07-Internal-Registration.png)

Sumber: [AD-07-Internal-Registration.dot](AD-07-Internal-Registration.dot) · [AD-07-Internal-Registration.svg](AD-07-Internal-Registration.svg)

**Catatan diagram:** TBD A-02: delegasi approval Panitia. A-04: kapasitas, waiting list, pembatalan, dan field form. A-15/A-16: snapshot roster dan kebijakan perubahan roster setelah pengajuan.

### AD-08 — Partisipasi Opportunity Eksternal

**Cakupan:** UC-26–UC-29 | FR-PART-05–08, FR-PART-07, BR-12  
**Tujuan:** Open official organizer page, self-report, dan riwayat partisipasi

![Partisipasi Opportunity Eksternal](AD-08-External-Participation.png)

Sumber: [AD-08-External-Participation.dot](AD-08-External-Participation.dot) · [AD-08-External-Participation.svg](AD-08-External-Participation.svg)

**Catatan diagram:** TBD A-14: bukti untuk status organizer-verified. A-15/A-16: roster snapshot dan kebijakan perubahan anggota tim setelah registrasi. Klik link tidak pernah berarti pendaftaran resmi telah berhasil.

### AD-09 — Dashboard Summary Admin

**Cakupan:** UC-30 | FR-DASH-01 (P1)  
**Tujuan:** Mengambil dan menampilkan ringkasan opportunity, tim, registrasi, dan recruitment

![Dashboard Summary Admin](AD-09-Admin-Dashboard.png)

Sumber: [AD-09-Admin-Dashboard.dot](AD-09-Admin-Dashboard.dot) · [AD-09-Admin-Dashboard.svg](AD-09-Admin-Dashboard.svg)

**Catatan diagram:** UC-30 berprioritas P1: dashboard statistik diinginkan jika waktu memungkinkan, bukan syarat inti MVP. Metrik persis belum ditetapkan.

## Pemetaan cakupan Use Case

- **AD-01:** UC-01

- **AD-02:** UC-02, UC-03, UC-04, UC-05, UC-06

- **AD-03:** UC-06, UC-07, UC-13

- **AD-04:** UC-08, UC-09, UC-10, UC-11, UC-12, UC-14

- **AD-05:** UC-15, UC-16, UC-17, UC-21

- **AD-06:** UC-18, UC-19, UC-20, UC-22

- **AD-07:** UC-23, UC-24, UC-25, UC-29

- **AD-08:** UC-26, UC-27, UC-28, UC-29

- **AD-09:** UC-30


## Catatan konsistensi dan TBD

- **A-01:** akses Visitor untuk discovery/detail belum diputuskan. AD-02 menunjukkan gerbang akses sebagai keputusan.

- **A-02:** kewenangan Panitia/Event Approver belum ditetapkan; AD-07 menggunakan aktor reviewer berwenang dan menandai delegasi sebagai TBD.

- **A-04:** kapasitas/waitlist kegiatan internal belum diputuskan; AD-07 menampilkan pemeriksaan kapasitas hanya bila konfigurasi tersedia.

- **A-06/A-08/A-09/A-10:** konteks recruitment, pending duplicate, status lamaran pending lainnya ketika slot penuh, dan deadline vacancy belum final; AD-06 tidak menetapkan auto-expire.

- **A-07:** apakah satu anggota dapat memiliki beberapa role dalam tim masih TBD.

- **A-12/A-13:** jam/timezone sinkronisasi serta aturan pencocokan/konflik data eksternal belum final.

- **A-14/A-15/A-16:** bukti external verification, roster snapshot, dan kebijakan roster setelah pendaftaran belum final.

- **A-17/A-18:** audit transfer ketua dan lifecycle status opportunity perlu diputuskan.

- **UC-30:** dashboard berprioritas P1.


## Batasan interpretasi
Diagram aktivitas bukan ERD dan tidak menetapkan struktur tabel, transaksi database, atau permission model yang belum disepakati. Gunakan diagram ini bersama SRS dan UCD, bukan sebagai pengganti keduanya.

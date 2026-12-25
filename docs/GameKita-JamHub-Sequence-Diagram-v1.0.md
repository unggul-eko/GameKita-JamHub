# GameKita JamHub - Sequence Diagram v1.0

**Document ID:** GKJH-SD-001  
**Version:** 1.0  
**Status:** Draft for Review  
**Date:** 22 November 2026  
**References:** SRS v1.0, Use Case Description v1.0, Activity Diagram v1.0

## 1. Purpose and scope

Dokumen ini memodelkan interaksi berurutan antara aktor, antarmuka, komponen aplikasi Laravel, database MySQL, dan sumber eksternal untuk proses inti GameKita JamHub. Diagram merupakan turunan dari SRS dan Use Case Description v1.0. Dokumen ini tidak mengubah business rules; asumsi yang belum diputuskan tetap ditandai sebagai TBD.

## 2. Participants and conventions

- **Actor:** pengguna atau pemicu eksternal yang memulai proses.
- **Browser:** antarmuka web yang mengirim request dan menampilkan response.
- **Controller:** lapisan Laravel yang menerima request, melakukan validasi awal, dan memanggil service.
- **Service:** lapisan business logic yang menjalankan aturan dan transaksi.
- **MySQL Database:** penyimpanan data dan transaksi.
- **External API/Public Page:** sumber eksternal; pengambilan data harus mematuhi kebijakan sumber.
- **Solid arrow:** pemanggilan/permintaan. **Dashed arrow:** response/return. **alt:** percabangan kondisi. **loop:** pengulangan.

## 3. Sequence diagrams

### SD-01 - Sequence Diagram - Accept Recruitment Application

**Use cases:** UC-20 includes UC-22 | FR-REC-04, FR-REC-05, FR-REC-06, BR-07, BR-09

Ketua Tim menerima lamaran. Service mengunci baris lowongan sebelum memeriksa kapasitas dan menjalankan perubahan application, membership, serta role dalam satu transaksi. Jika validasi gagal, transaksi dibatalkan dan tidak boleh ada perubahan parsial.

![Sequence Diagram - Accept Recruitment Application](SD-01-Recruitment-Acceptance.png)

- [SVG editable](./SD-01-Recruitment-Acceptance.svg)
- [PlantUML source](./SD-01-Recruitment-Acceptance.puml)

**Asumsi/TBD yang terkait:**
- A-08: aturan satu pending application per Member per vacancy masih berstatus proposed di SRS.
- A-09: ketika slot habis, status lamaran pending lainnya belum diputuskan; diagram tidak mengasumsikan auto-expire.
- A-10: aturan deadline lowongan dan penutupan otomatis masih TBD.

### SD-02 - Sequence Diagram - Submit Internal Opportunity Registration

**Use cases:** UC-23, UC-24, UC-29 | FR-PART-01 to FR-PART-04, FR-PART-07, BR-05, BR-11

Member mengajukan pendaftaran individual atau Ketua Tim mengajukan satu pendaftaran tim. Sistem memvalidasi opportunity, mode partisipasi, eligibility, konflik satu tim per opportunity, dan kapasitas jika dikonfigurasi. Registrasi internal disimpan dengan status pending_review.

![Sequence Diagram - Submit Internal Opportunity Registration](SD-02-Internal-Registration-Submission.png)

- [SVG editable](./SD-02-Internal-Registration-Submission.svg)
- [PlantUML source](./SD-02-Internal-Registration-Submission.puml)

**Asumsi/TBD yang terkait:**
- A-04: kapasitas dan waitlist kegiatan internal belum ditetapkan; pemeriksaan kapasitas hanya berlaku jika dikonfigurasi.
- A-15: penyimpanan snapshot roster belum diputuskan.
- A-16: kebijakan perubahan roster setelah pendaftaran masih TBD.
- A-02: approval dilakukan Admin atau Panitia yang mempunyai kewenangan; model delegasi Panitia belum ditetapkan.

### SD-03 - Sequence Diagram - Approve or Reject Internal Registration

**Use cases:** UC-25 | FR-PART-04, FR-ADMIN-02, BR-11

Admin atau Panitia yang memiliki permission membuka antrean, memeriksa pendaftaran, lalu menyetujui atau menolak. Sistem mencatat keputusan, reviewer, dan waktu. Keputusan hanya dapat dilakukan pada registration yang masih pending_review.

![Sequence Diagram - Approve or Reject Internal Registration](SD-03-Internal-Registration-Approval.png)

- [SVG editable](./SD-03-Internal-Registration-Approval.svg)
- [PlantUML source](./SD-03-Internal-Registration-Approval.puml)

**Asumsi/TBD yang terkait:**
- A-02: Admin adalah role global; apakah Panitia memperoleh delegated permission per opportunity belum diputuskan.
- A-04: kapasitas dan waitlist internal belum final.
- Notifikasi push/email tidak diasumsikan; pemohon dapat melihat status terbaru di JamHub sesuai UCD.

### SD-04 - Sequence Diagram - External Event Synchronization

**Use cases:** UC-09, UC-10, UC-11, UC-12, UC-13 | FR-SRC-02 to FR-SRC-09, BR-13, BR-14

Sinkronisasi dapat dipicu oleh Admin atau Daily Scheduler. Keduanya menggunakan pipeline yang sama: ambil sumber aktif, retrieve, normalize, deduplicate, simpan kandidat dan provenance, catat hasil. Kegagalan satu connector tidak menghentikan connector lain. Hasil impor tetap menunggu verifikasi sebelum dipublikasikan.

![Sequence Diagram - External Event Synchronization](SD-04-External-Event-Synchronization.png)

- [SVG editable](./SD-04-External-Event-Synchronization.svg)
- [PlantUML source](./SD-04-External-Event-Synchronization.puml)

**Asumsi/TBD yang terkait:**
- A-11: kelayakan metode otomatis harus divalidasi per sumber.
- A-12: frekuensi harian disepakati; jam eksekusi dan timezone belum ditetapkan.
- A-13: aturan canonical matching dan resolusi konflik lintas sumber belum final.
- Waktu dan hasil per-source dicatat; kebijakan overlap/concurrent sync masih perlu divalidasi.

### SD-05 - Sequence Diagram - External Opportunity Participation Tracking

**Use cases:** UC-26, UC-27, UC-28 | FR-PART-05, FR-PART-06, FR-PART-08, BR-12

Pengguna diarahkan ke website resmi penyelenggara untuk mendaftar. Setelah itu, pengguna dapat mencatat intent, pendaftaran yang dilaporkan sendiri, atau kehadiran. JamHub membedakan status self-reported dari status yang benar-benar diverifikasi penyelenggara.

![Sequence Diagram - External Opportunity Participation Tracking](SD-05-External-Participation-Tracking.png)

- [SVG editable](./SD-05-External-Participation-Tracking.svg)
- [PlantUML source](./SD-05-External-Participation-Tracking.puml)

**Asumsi/TBD yang terkait:**
- A-14: bukti yang diperlukan untuk mengubah self-reported menjadi organizer-verified belum ditentukan.
- JamHub tidak melakukan pendaftaran eksternal otomatis pada MVP.

### SD-06 - Sequence Diagram - Transfer Team Captaincy

**Use cases:** UC-17 | FR-TEAM-03, BR-02, BR-03

Ketua saat ini memilih anggota aktif yang akan menjadi ketua baru. Sistem memeriksa ulang kewenangan dan keanggotaan sebelum memperbarui kepemimpinan. Jika gagal, captain lama tetap berlaku. Riwayat khusus transfer mengikuti keputusan A-17.

![Sequence Diagram - Transfer Team Captaincy](SD-06-Team-Captain-Transfer.png)

- [SVG editable](./SD-06-Team-Captain-Transfer.svg)
- [PlantUML source](./SD-06-Team-Captain-Transfer.puml)

**Asumsi/TBD yang terkait:**
- A-17: dedicated captain-transfer audit history masih TBD.
- Model data perlu menjamin tepat satu current captain per tim; detail constraint ditetapkan di ERD.

## 4. Consistency notes and open assumptions

- **A-02:** kewenangan Panitia/Event Approver masih perlu diputuskan. Diagram approval mengasumsikan Panitia hanya dapat bertindak jika mendapat delegated permission; Admin tetap role global yang disepakati.
- **A-04:** kapasitas, waiting list, cancellation, dan field formulir internal belum final. Pemeriksaan kapasitas hanya berlaku jika opportunity mengonfigurasikannya.
- **A-08/A-09/A-10:** aturan duplicate pending application, auto-expire pending lain saat slot penuh, dan deadline recruitment masih perlu divalidasi. Tidak ada auto-expire yang diasumsikan.
- **A-11/A-13:** metode koneksi per sumber dan matching/deduplication lintas sumber masih perlu diuji dan disepakati.
- **A-14:** bukti untuk mengubah external self-report menjadi organizer-verified belum ditetapkan.
- **A-15/A-16:** roster snapshot dan kebijakan perubahan roster setelah team registration masih TBD.
- **A-17:** kebutuhan audit history khusus transfer ketua masih TBD.
- Detail class/service names dan endpoint pada diagram adalah logical design labels untuk membantu perancangan; nama implementasi final ditentukan saat coding.

## 5. Recommended use

Gunakan diagram ini sebagai input pembuatan ERD, Data Dictionary, dan test cases. Untuk implementasi, detail tabel, constraint, lock strategy, authorization policy, serta state transition harus diselaraskan kembali dengan keputusan yang telah divalidasi.

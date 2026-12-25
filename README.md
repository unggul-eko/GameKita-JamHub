# GameKita JamHub

**GameKita JamHub** adalah aplikasi web server-rendered untuk komunitas developer game GameKita PENS. Platform ini membantu mahasiswa dan member menemukan lomba atau Game Jam, membentuk tim berdasarkan role, membuka recruitment, dan mencatat partisipasi lomba.

Dokumen ini dapat digunakan sebagai ringkasan project untuk presentasi, demonstrasi, dan penilaian dosen.

## Tujuan Project

Project dikembangkan untuk menjawab kebutuhan berikut:

1. Menyatukan informasi lomba, Game Jam, competition, workshop, dan volunteer opportunity.
2. Membantu pengguna membuat tim development game.
3. Menyediakan pencarian member berdasarkan skill dan pengelompokan role.
4. Membuka lowongan recruitment dengan jumlah slot yang jelas.
5. Mengelola lamaran recruitment dan penerimaan anggota oleh ketua tim.
6. Mengelola pendaftaran individu atau tim pada lomba.
7. Menyediakan panel Admin untuk verifikasi, publikasi, approval, dan sinkronisasi.

## Teknologi

| Komponen | Teknologi |
|---|---|
| Framework backend | Laravel 13 |
| Bahasa backend | PHP 8.3 atau lebih baru |
| Database | MySQL |
| Template frontend | Laravel Blade |
| UI | Custom CSS, Tailwind CSS browser CDN, dan Bootstrap-style utility |
| JavaScript | JavaScript standar bila diperlukan, tanpa frontend framework |
| Build frontend | Tidak membutuhkan Node.js atau NPM saat aplikasi dijalankan |
| Testing | PHPUnit dan Laravel Feature Testing |
| Formatter | Laravel Pint |
| Tooling AI | Laravel Boost |

Project menggunakan pendekatan server-rendered. Tampilan tidak bergantung pada React, Vue, atau Inertia.

## Aktor dan Hak Akses

### Visitor

- Melihat daftar lomba publik.
- Melihat detail lomba dan poster.
- Melihat recruitment terbuka.
- Membuat akun atau masuk.

### Member

- Mengelola profile dan skill.
- Membuat tim.
- Menjadi ketua tim pada tim yang dibuatnya.
- Mengirim lamaran recruitment.
- Mendaftarkan diri sebagai peserta individu.
- Mendaftarkan tim sebagai peserta lomba.
- Melihat riwayat pendaftaran dan bookmark lomba.

### Team Captain

- Mengatur informasi tim.
- Menerima atau menolak lamaran member.
- Mengubah role anggota tim.
- Mengeluarkan anggota dari tim.
- Mengalihkan kepemimpinan tim.
- Mendaftarkan tim pada lomba yang mendukung tim.

### Admin

- Membuat, mengubah, memublikasikan, menutup, mengarsipkan, atau menghapus lomba.
- Mengunggah poster atau pamflet lomba.
- Menyetujui atau menolak pendaftaran lomba.
- Mengelola sumber lomba eksternal.
- Menjalankan sinkronisasi eksternal manual.
- Melihat riwayat dan status sinkronisasi.
- Meninjau saran lomba dari member.
- Melihat dashboard ringkasan application.

## Fitur Utama

### 1. Authentication dan Profile

- Registrasi member.
- Login dan logout.
- Role `member` dan `admin`.
- Profile dengan nama tampilan, bio, dan skill.
- Dashboard member berisi tim, lamaran, bookmark, dan riwayat partisipasi.

### 2. Manajemen Tim

- Membuat tim beserta role yang dibutuhkan.
- Menentukan jumlah slot untuk setiap role.
- Lowongan recruitment dibuat otomatis pada saat tim dibuat.
- Melihat roster dan role anggota.
- Mengubah role anggota.
- Mengeluarkan anggota.
- Mengalihkan ketua tim dengan pencatatan audit transfer.

### 3. Recruitment

- Recruitment terbuka berdasarkan role dan jumlah slot.
- Pencarian berdasarkan tim, role, atau deskripsi.
- Lamaran berstatus `pending`, `accepted`, atau `rejected`.
- Member tidak dapat membuat lamaran pending ganda pada vacancy yang sama.
- Penerimaan lamaran menggunakan database transaction dan row locking.
- Lamaran yang ditolak dapat dilamar kembali.

### 4. Informasi Lomba

- Empat kategori: Game Jam, Competition, Workshop, dan Volunteer Opportunity.
- Pencarian dan filter kategori serta sumber.
- Informasi penyelenggara, deskripsi, lokasi, format, tanggal, deadline, dan mode partisipasi.
- Upload poster atau pamflet lomba oleh Admin.
- Lomba internal dan eksternal memiliki status yang berbeda.
- URL pendaftaran resmi ditampilkan untuk lomba eksternal.

### 5. Partisipasi Lomba

- Pendaftaran individu untuk lomba yang mendukung mode individu.
- Pendaftaran tim untuk lomba yang mendukung mode tim.
- Status `pending`, `approved`, `rejected`, `self_reported`, dan `withdrawn`.
- Pendaftaran internal menunggu approval Admin.
- Pendaftaran eksternal dicatat sebagai `self-reported` agar tidak disamakan dengan verifikasi penyelenggara.
- Pencegahan satu member tercatat pada lebih dari satu tim untuk lomba yang sama.

### 6. Pengelolaan Admin

- Dashboard jumlah member, tim, lomba, recruitment, dan pendaftaran menunggu.
- CRUD lomba.
- Publish, unpublish, close, archive, dan delete.
- Approval atau rejection partisipasi.
- Kelola sumber lomba eksternal.
- Sinkronisasi eksternal manual dan sinkronisasi terjadwal harian.
- Riwayat status, jumlah data, dan error sinkronisasi.
- Review saran lomba dari member.

### 7. Identitas Visual

Frontend memakai tema **pop idol / rhythm game** dengan:

- Off-white bright canvas dan pola halftone.
- Electric royal blue, vivid magenta, cyber violet, yellow, cyan, dan coral.
- Frame motif layar GameKita.
- Card dengan border tegas, hard offset shadow, sticker, dan bentuk bento.
- Typography Outfit, Plus Jakarta Sans, dan JetBrains Mono.
- Elemen responsif untuk desktop dan mobile.

## Database dan Struktur Utama

Database MySQL berisi tabel utama sebagai berikut:

| Tabel | Fungsi |
|---|---|
| `users` | Akun, role, profile, dan password |
| `skills` | Master skill member |
| `skill_user` | Relasi member dan skill |
| `development_roles` | Master role game development |
| `teams` | Data tim dan ketua tim |
| `team_memberships` | Keanggotaan dan role anggota tim |
| `team_leadership_transfers` | Riwayat pengalihan ketua |
| `recruitments` | Lowongan role dan kapasitas slot |
| `recruitment_applications` | Lamaran recruitment beserta histori |
| `opportunities` | Informasi lomba, status, sumber, dan poster |
| `opportunity_participations` | Pendaftaran individu atau tim pada lomba |
| `opportunity_teams` | Relasi tim dengan lomba |
| `opportunity_bookmarks` | Bookmark lomba oleh member |
| `opportunity_suggestions` | Saran lomba dari member |
| `event_sources` | Katalog API atau feed lomba eksternal |
| `event_sync_logs` | Hasil sinkronisasi eksternal |

Relasi penting:

- Satu user dapat memiliki banyak tim.
- Satu tim memiliki satu ketua dan banyak anggota.
- Satu tim dapat mempunyai banyak recruitment.
- Satu recruitment hanya berhubungan dengan satu development role.
- Satu member dapat mengirim banyak lamaran selama riwayatnya tetap tersimpan.
- Satu lomba dapat menerima banyak tim atau member.
- Member dibatasi agar tidak menjadi peserta lebih dari satu tim pada lomba yang sama.

## Sinkronisasi Eksternal

Sinkronisasi didesain sebagai MVP connector untuk API atau feed JSON. Data yang diproses dapat memakai format array langsung atau berada pada key `data`, `events`, atau `items`.

Contoh field JSON:

```json
{
  "id": "game-jam-1",
  "title": "Nama Game Jam",
  "url": "https://contoh.com/game-jam",
  "description": "Deskripsi lomba",
  "organizer": "Nama penyelenggara",
  "deadline": "2026-12-31"
}
```

Sinkronisasi:

- Dapat dijalankan melalui halaman Admin.
- Dapat dijalankan melalui command Artisan.
- Dapat dijadwalkan harian menggunakan Laravel Scheduler.
- Memproses source satu per satu agar kegagalan satu sumber tidak menghentikan sumber lain.
- Menyimpan hasil dan pesan error pada log sinkronisasi.
- Membuat data eksternal sebagai `pending_verification` agar tidak langsung dipublikasikan tanpa review.

Command sinkronisasi:

```bash
php artisan opportunities:sync-external --trigger=manual
```

Jadwal harian dapat diperiksa dengan:

```bash
php artisan schedule:list
```

## Dummy Data untuk Demonstrasi

Project menyediakan seeder data demo melalui:

```bash
php artisan db:seed --class=DummyDataSeeder
```

Seeder dapat dijalankan berulang tanpa membuat duplikasi menggunakan pola `updateOrCreate`.

### Akun Demo

Password semua akun dummy:

```text
password123
```

Admin:

```text
admin@gamekita.test
```

Contoh member:

```text
arya@gamekita.test
nabila@gamekita.test
raka@gamekita.test
dinda@gamekita.test
farhan@gamekita.test
kayla@gamekita.test
bagas@gamekita.test
salsa@gamekita.test
```

Dummy data mencakup lomba, tim, anggota tim, role, skill, recruitment, lamaran, partisipasi, bookmark, dan saran lomba.

## Instalasi

### Persyaratan

- PHP 8.3 atau lebih baru.
- Composer.
- MySQL/MariaDB.
- Web server atau PHP development server.
- Ekstensi PDO MySQL.

Node.js tidak diperlukan untuk menjalankan tampilan Blade utama.

### Langkah Setup

1. Masuk ke folder project.

```bash
cd /path/to/GameKita-JamHub
```

2. Install dependency PHP.

```bash
composer install
```

3. Buat konfigurasi environment dari contoh.

```bash
cp .env.example .env
php artisan key:generate
```

4. Konfigurasi MySQL pada `.env`, lalu buat database.

Contoh nama konfigurasi:

```text
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gamekita_jamhub
```

Nilai username dan password harus disesuaikan dengan konfigurasi lokal.

5. Jalankan migration.

```bash
php artisan migrate
```

6. Isi data awal dan dummy untuk demonstrasi.

```bash
php artisan db:seed
php artisan db:seed --class=DummyDataSeeder
```

Jika data role sudah ada, DummyDataSeeder dapat dijalankan secara terpisah.

7. Buat storage link agar poster dan gambar dapat diakses.

```bash
php artisan storage:link
```

8. Jalankan aplikasi.

```bash
php artisan serve
```

Aplikasi dapat dibuka di:

```text
http://127.0.0.1:8000
```

## Upload Poster Lomba

Admin dapat mengunggah poster atau pamflet melalui form tambah/edit lomba.

Aturan upload:

- Format JPG, JPEG, PNG, atau WebP.
- Ukuran maksimal 4 MB.
- File disimpan pada `storage/app/public/opportunity-posters`.
- Link file dapat diakses melalui folder `public/storage`.

Poster lama akan dihapus ketika poster diganti atau lomba dihapus.

## Logo dan Aset Visual

Logo project diatur pada:

```text
public/images/gamekita-logo.svg
```

Untuk mengganti logo tanpa mengubah struktur tampilan:

1. Siapkan logo dalam format SVG atau PNG transparan.
2. Simpan sebagai `public/images/gamekita-logo.svg` atau ubah nama aset pada layout Blade.
3. Gunakan rasio landscape untuk brand bar agar tidak terpotong.
4. Utamakan versi transparan agar sesuai dengan palet warna navbar.

Aset visual utama menggunakan warna:

```text
Royal Blue : #2B59FF
Magenta    : #FF3B9A
Cyber Violet: #7B2CBF
Arcade Yellow: #FFD23F
Cyan       : #00E5FF
Coral      : #FF6B4A
```

## Struktur Project Ringkas

```text
app/
  Console/Commands/       Command sinkronisasi eksternal
  Http/Controllers/       Controller Member dan Admin
  Http/Middleware/        Middleware authorization Admin
  Models/                 Model Eloquent domain utama
  Policies/               Policy tim dan recruitment

database/
  migrations/             Struktur tabel MySQL
  factories/              Factory testing
  seeders/                Data role, data awal, dan dummy data

resources/views/
  auth/                   Login dan registrasi
  admin/                  Dashboard dan pengelolaan Admin
  opportunities/          Daftar dan detail lomba
  recruitments/           Daftar dan detail recruitment
  teams/                  Tim dan roster member

public/
  css/app.css             Identitas visual dan responsive layout
  images/                 Logo dan aset statis

routes/
  web.php                 Routing Blade utama
  console.php             Jadwal sinkronisasi

tests/
  Feature/                Feature test authentication, tim, recruitment, lomba
```

## Alur Demonstrasi Rekomendasi

Urutan berikut dapat digunakan untuk presentasi dosen:

1. Login sebagai Admin.
2. Membuka dashboard Admin.
3. Menambah atau mengubah lomba dan mengunggah poster.
4. Memublikasikan lomba.
5. Logout dan login sebagai Member.
6. Membuat tim beserta role dan jumlah slot.
7. Menunjukkan recruitment yang otomatis terbentuk.
8. Login sebagai Member lain.
9. Mengirim lamaran ke tim.
10. Login kembali sebagai ketua tim.
11. Menerima atau menolak lamaran.
12. Mengubah role anggota tim.
13. Mendaftarkan tim pada lomba.
14. Login Admin dan menyetujui pendaftaran lomba.
15. Menunjukkan riwayat, bookmark, dan dashboard member.

## Testing

Test project berisi feature test untuk:

- Authentication register, login, dan logout.
- Pembuatan tim beserta recruitment otomatis.
- Penerimaan lamaran recruitment.
- Pengelolaan Admin lomba.
- Pendaftaran tim pada lomba.
- Pendaftaran individu dan bookmark.
- Pembatasan akses Admin.

Menjalankan test:

```bash
php artisan test --compact
```

Testing saat ini dikonfigurasi menggunakan SQLite in-memory pada `phpunit.xml`. Environment development harus menyediakan PDO SQLite agar seluruh test dapat dijalankan.

## Status Implementasi

Fitur inti yang sudah tersedia:

- Authentication dan authorization.
- Profile dan skill.
- Tim dan captain.
- Recruitment dan lamaran.
- Atomic acceptance dengan row locking.
- Lomba internal dan eksternal.
- Poster/pamflet lomba.
- Pendaftaran individu dan tim.
- Approval participation.
- Bookmark dan riwayat.
- Dashboard Admin dan Member.
- Sinkronisasi JSON eksternal MVP.
- Dummy data demonstrasi.

Pengembangan lanjutan yang dapat disiapkan:

- Integrasi API resmi penyedia lomba tertentu.
- Sistem notifikasi in-app atau email.
- Halaman submit dan penilaian build game.
- Leaderboard mingguan.
- Weekly progress report.
- Approval panitia berbasis event.
- Upload visual team atau showcase project.

## Desain Database

Dokumentasi desain dan analisis tersedia pada:

- `docs/GameKita-JamHub-SRS-v1.0.md`
- `GameKita-JamHub-ERD-DataDictionary-v1.1.md`
- `GameKita-JamHub-Sequence-Diagram-v1.0.md`
- Folder ERD dan activity diagram.
- Folder use case description dan diagram.
- Folder physical database design.

## Lisensi

Project berbasis Laravel dan dikembangkan sebagai project akademik untuk kebutuhan pembelajaran serta demonstrasi UAS.

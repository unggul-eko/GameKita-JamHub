# GameKita JamHub — Use Case Diagram v1.0

Package ini berisi satu diagram overview dan tiga diagram detail berdasarkan SRS GameKita JamHub v1.0.

## File

- `GameKita-JamHub-Use-Case-Overview-v1.0.svg/png` — diagram use case keseluruhan.
- `GameKita-JamHub-Use-Case-Event-Discovery-v1.0.svg/png` — discovery, event sources, synchronization, dan administrasi opportunity.
- `GameKita-JamHub-Use-Case-Team-Recruitment-v1.0.svg/png` — pembentukan tim, recruitment, captaincy, dan development roles.
- `GameKita-JamHub-Use-Case-Participation-v1.0.svg/png` — pendaftaran internal/eksternal dan tracking partisipasi.
- `GameKita-JamHub-Use-Case-v1.0.puml` — sumber PlantUML untuk overview.

## Konvensi

- Garis solid: asosiasi aktor dengan use case.
- Garis putus-putus berlabel `<<include>>`: perilaku pendukung yang selalu menjadi bagian dari use case utama.
- Label `P1`: fungsi desirable/non-esensial untuk acceptance MVP menurut SRS.
- Catatan merah: asumsi yang belum diputuskan.
- Team Captain adalah status pada tim tertentu, bukan role global.

## Asumsi yang dipertahankan dari SRS Section 12

- A-01: akses Visitor untuk melihat listing/detail opportunity publik belum diputuskan.
- A-02: mekanisme pemberian kewenangan Panitia/Event Approver belum ditetapkan.
- A-06: lowongan recruitment umum atau terhubung dengan event masih perlu diputuskan.
- A-07: apakah satu anggota boleh memiliki beberapa development role dalam satu tim belum diputuskan.
- A-08/A-09: kebijakan duplikasi pending application dan penanganan lamaran pending saat slot penuh masih perlu divalidasi.
- A-10: aturan deadline lowongan belum final.
- Asumsi lain dalam SRS Section 12 tetap terbuka dan tidak dianggap selesai oleh diagram ini.

## Editing

SVG dapat diimpor ke Figma atau dibuka dengan Inkscape sebagai artwork vektor. File PlantUML adalah sumber teks yang dapat diedit untuk diagram overview.

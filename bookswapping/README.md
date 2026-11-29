# BookSwapping

Platform web pertukaran (barter) dan hibah buku bekas antar mahasiswa - proyek capstone Proyek Perangkat Lunak, STMIK El Rahma.

| Bagian | Teknologi |
|---|---|
| Frontend | React 18, Vite, Tailwind CSS, React Router, Axios |
| Backend | Node.js 20, Express 4, mysql2, JWT, bcryptjs, Nodemailer |
| Basis data | MySQL 8 (skema 18 tabel pada `backend/database/migrations`) |

Dokumen acuan: DPPL, Dokumen Desain Sistem, Dokumen Desain Basis Data, dan Dokumen Rancangan UI/UX.

## Status pengerjaan

| Minggu | Fokus | Status |
|---|---|---|
| 1 | Fondasi proyek, basis data, autentikasi (UI-02, 03, 04) | **Selesai (kode ini)** |
| 2 | Profil, verifikasi KTM, lemari buku (UI-05, 05A, 06, 06A) | Belum |
| 3 | Katalog, detail buku, wishlist, notifikasi (UI-01, 07, 08, 09) | Belum |
| 4 | Transaksi hibah dan barter (UI-10, 10A) | Belum |
| 5 | Konfirmasi, rating, pembatalan, laporan konten | Belum |
| 6 | Modul admin (UI-11 sampai 15) | Belum |
| 7 | Integrasi, pengujian, perbaikan, deployment | Belum |

## Prasyarat

- Node.js 20 LTS (`node -v`), Git, VS Code
- MySQL 8 **atau** Docker Desktop (disarankan, sudah disiapkan `docker-compose.yml`)

## Menjalankan di komputer sendiri

```bash
# 1. Ambil kode
git clone <URL-REPOSITORI> bookswapping && cd bookswapping

# 2. Basis data (pilih salah satu)
docker compose up -d          # opsi A: Docker (MySQL + Adminer)
# opsi B: pakai MySQL/XAMPP sendiri -> sesuaikan DB_* di backend/.env

# 3. Backend
cd backend
cp .env.example .env          # Windows: copy .env.example .env  (lalu isi JWT_SECRET)
npm install
npm run db:migrate            # membuat 18 tabel + 3 view
npm run db:seed               # data awal: jurusan, kategori, mata kuliah, meeting point, akun admin
npm run dev                   # http://localhost:4000

# 4. Frontend (terminal kedua)
cd frontend
cp .env.example .env
npm install
npm run dev                   # http://localhost:5173
```

Cek cepat: buka `http://localhost:4000/api/health` (harus `"database": "terhubung"`), lalu `http://localhost:5173`.

**Akun admin awal:** `admin@bookswapping.local` / `Admin#12345` (ubah lewat `SEED_ADMIN_*` di `.env`).
**Kode OTP** pada mode pengembangan (`MAIL_MODE=console`) dicetak di terminal backend, bukan dikirim ke email.

## Perintah penting

| Lokasi | Perintah | Fungsi |
|---|---|---|
| backend | `npm run dev` | Jalankan API dengan nodemon (otomatis muat ulang) |
| backend | `npm test` | Tes unit (validator, OTP, format respons) |
| backend | `npm run db:migrate` | Jalankan migrasi yang belum dijalankan |
| backend | `npm run db:fresh` | HAPUS dan buat ulang basis data (hanya pengembangan) |
| backend | `npm run db:seed` | Isi data awal (aman diulang) |
| frontend | `npm run dev` | Jalankan Vite |
| frontend | `npm test` | Tes validator frontend |
| frontend | `npm run build` | Build produksi |

## Struktur proyek

```
bookswapping/
├─ docker-compose.yml          MySQL 8 + Adminer
├─ backend/
│  ├─ database/migrations/     001_init_schema.sql (DDL 18 tabel)
│  ├─ scripts/                 migrate.js, seed.js
│  ├─ src/
│  │  ├─ config/               env.js, db.js
│  │  ├─ middleware/           auth.js, rateLimit.js, errorHandler.js
│  │  ├─ modules/              auth/, users/, master/   (satu folder per modul; pola routes -> controller -> service -> repository)
│  │  ├─ services/             mail.service.js
│  │  ├─ utils/                validators.js, otp.js, response.js, errors.js
│  │  ├─ app.js, server.js
│  └─ tests/                   *.test.js
├─ frontend/
│  └─ src/
│     ├─ api/                  client.js, auth.js, master.js
│     ├─ context/              AuthContext.jsx, ToastContext.jsx
│     ├─ components/ui/        Button, FormField, Badge, Alert, Modal, OtpInput, ...
│     ├─ components/layout/    Navbar, BottomNav, AdminSidebar, PublicLayout, AdminLayout, ProtectedRoute
│     ├─ pages/                RegisterPage, VerifyOtpPage, LoginPage, ...
│     └─ utils/                validators.js
└─ docs/                       API-minggu-1.md, CHECKLIST-minggu-1.md
```

## Pola menambah fitur backend

1. Tambah query SQL di `modules/<nama>/<nama>.repository.js`.
2. Tambah aturan bisnis di `<nama>.service.js` (lempar `AppError` untuk galat yang aman ditampilkan).
3. Tambah validasi di `utils/validators.js` dan handler di `<nama>.controller.js`.
4. Daftarkan rute di `<nama>.routes.js` lalu pasang di `src/app.js`.
5. Tulis tes unit untuk logika murni di `backend/tests/`.

## Pemecahan masalah umum

| Gejala | Penyebab dan solusi |
|---|---|
| `Variabel lingkungan JWT_SECRET wajib diisi` | Belum membuat `backend/.env`. Salin dari `.env.example`. |
| `ECONNREFUSED 127.0.0.1:3306` | MySQL belum jalan. `docker compose up -d` lalu tunggu beberapa detik. |
| `Access denied for user` | `DB_USER` / `DB_PASSWORD` di `.env` tidak cocok dengan MySQL Anda. |
| `GAGAL pada 001_init_schema.sql` | Versi MySQL < 8.0.16 (tidak mendukung CHECK). Pakai MySQL 8 / Docker. Lalu `npm run db:fresh`. |
| Frontend: `Tidak dapat terhubung ke server` | Backend belum jalan, atau port bukan 4000 (ubah `VITE_API_PROXY_TARGET`). |
| OTP tidak masuk email | Normal pada `MAIL_MODE=console`; lihat terminal backend. |
| Port 5173/4000 terpakai | Hentikan proses lain atau ubah `PORT` / port Vite. |

Panduan kerja tim, pembagian tugas, dan rencana 7 minggu ada pada dokumen **Panduan Implementasi 7 Minggu**. Aturan kontribusi: lihat `CONTRIBUTING.md`.

# Daftar Periksa Minggu 1

## Anggota 1 - Ketua Tim / Project Manager
- [ ] Buat repositori GitHub/GitLab, undang semua anggota, unggah kode awal ke `main`, buat cabang `develop`
- [ ] Aktifkan proteksi cabang `main` dan `develop` (wajib PR + 1 persetujuan + CI hijau)
- [ ] Buat papan tugas (GitHub Projects/Trello) dengan kolom: Backlog, Dikerjakan, Review, Selesai
- [ ] Pastikan semua anggota berhasil menjalankan aplikasi di komputer masing-masing (README)
- [ ] Pimpin stand-up 15 menit tiga kali seminggu dan demo Jumat
- [ ] Tinjau PR, catat keputusan, buat tag `v0.1.0`

## Anggota 2 - Backend Autentikasi
- [ ] Pahami `modules/auth/*` dan jalankan semua endpoint dengan curl/REST Client
- [ ] Uji skenario: registrasi, email ganda, OTP benar/salah/kedaluwarsa, kirim ulang < 60 detik, login, akun belum verifikasi
- [ ] Tulis tes unit tambahan untuk aturan baru yang Anda ubah
- [ ] Atur SMTP Gmail (kata sandi aplikasi) dan uji `MAIL_MODE=smtp` sekali
- [ ] Dokumentasikan kasus galat yang ditemukan di `docs/API-minggu-1.md`

## Anggota 3 - Backend dan Basis Data
- [ ] Jalankan `db:fresh`, `db:migrate`, `db:seed`; periksa 18 tabel dan 3 view di Adminer
- [ ] Sesuaikan data seed (jurusan, mata kuliah, meeting point) dengan data kampus sebenarnya
- [ ] Pastikan endpoint master: `/api/jurusan`, `/api/kategori`, `/api/mata-kuliah`, `/api/meeting-points`
- [ ] Tinjau `errorHandler`, `db.js` (transaksi), dan format respons; tambahkan tes bila perlu
- [ ] Siapkan koleksi uji API (Postman/Thunder Client) dan bagikan ke tim

## Anggota 4 - Frontend Mahasiswa
- [ ] Jalankan frontend, uji alur: daftar -> OTP -> masuk -> keluar di desktop dan ponsel
- [ ] Pastikan pesan galat per kolom dan pesan server tampil benar
- [ ] Rapikan halaman `RegisterPage`, `VerifyOtpPage`, `LoginPage`, `ForgotPasswordPage`, `ResetPasswordPage` sesuai wireframe UI-02, 03, 04
- [ ] Siapkan kerangka rute untuk Minggu 2 (UI-05, 05A, 06, 06A)

## Anggota 5 - UI/UX, Frontend Admin, QA
- [ ] Periksa komponen `components/ui` terhadap sistem desain (warna, tipografi, tinggi tombol 44 px)
- [ ] Uji aksesibilitas: keyboard, fokus terlihat, label formulir, kontras (Lighthouse/axe)
- [ ] Susun skenario uji manual Minggu 1 (ST-01 pada dokumen UI/UX) dan catat hasil
- [ ] Lengkapi `AdminLayout` dan `AdminSidebar` sesuai wireframe UI-11 (kerangka)
- [ ] Buat daftar bug awal dan laporkan sebagai issue di repositori

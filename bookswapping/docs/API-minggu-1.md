# Kontrak API Minggu 1

Basis URL: `http://localhost:4000/api`. Semua respons berformat JSON.

- Sukses: `{ "success": true, "message"?: "...", "data": ..., "meta"?: ... }`
- Galat: `{ "success": false, "message": "...", "errors"?: { "kolom": ["pesan"] }, "code"?: "KODE" }`

| Metode | Endpoint | Akses | Fungsi |
|---|---|---|---|
| GET | `/health` | Publik | Cek API dan koneksi basis data |
| GET | `/jurusan` | Publik | Daftar jurusan |
| GET | `/kategori` | Publik | Daftar kategori buku |
| GET | `/mata-kuliah?jurusan_id=1` | Publik | Daftar mata kuliah (opsional filter jurusan) |
| GET | `/meeting-points` | Publik | Daftar meeting point aktif |
| POST | `/auth/register` | Publik | Registrasi akun + kirim OTP |
| POST | `/auth/verify-otp` | Publik | Verifikasi kode OTP |
| POST | `/auth/resend-otp` | Publik | Kirim ulang OTP (jeda 60 detik) |
| POST | `/auth/login` | Publik | Login, mengembalikan JWT |
| POST | `/auth/forgot-password` | Publik | Minta tautan atur ulang kata sandi |
| POST | `/auth/reset-password` | Publik | Atur ulang kata sandi dengan token |
| GET | `/me` | Bearer | Profil pengguna yang sedang login |

## POST /auth/register
```json
{ "nama": "Dina Rahayu", "email": "dina@gmail.com", "no_whatsapp": "081234567890",
  "jurusan_id": 1, "password": "Buku2026", "konfirmasi_password": "Buku2026" }
```
201: `{ "success": true, "message": "Akun dibuat...", "data": { "email": "dina@gmail.com", "email_terkirim": true } }`
Galat: 422 (validasi, lihat `errors`), 409 (email sudah terdaftar dan terverifikasi).

## POST /auth/verify-otp
```json
{ "email": "dina@gmail.com", "kode": "048123" }
```
200 sukses. 400 dengan `code`: `OTP_INVALID` (salah, ada sisa percobaan), `OTP_EXPIRED`, `OTP_NOT_FOUND`. 429 `OTP_LOCKED` (5 percobaan).

## POST /auth/resend-otp
```json
{ "email": "dina@gmail.com" }
```
200 selalu sama (tidak membocorkan email). 429 `OTP_RESEND_WAIT` dengan `errors.retry_after[0]` = sisa detik.

## POST /auth/login
```json
{ "email": "dina@gmail.com", "password": "Buku2026" }
```
200: `{ "data": { "token": "<JWT>", "user": { "id": 2, "nama": "...", "email": "...", "peran": "mahasiswa", "jurusan_id": 1, "status_verifikasi": "belum" } } }`
Galat: 401 `INVALID_CREDENTIALS`, 403 `EMAIL_NOT_VERIFIED`, 403 `ACCOUNT_BLOCKED`, 429 `RATE_LIMITED`.

Gunakan token pada header: `Authorization: Bearer <JWT>`.

## POST /auth/forgot-password
```json
{ "email": "dina@gmail.com" }
```
200 selalu sama. Tautan dikirim ke email: `FRONTEND_URL/atur-ulang-kata-sandi?uid=<id>&token=<64 hex>` (berlaku 30 menit).

## POST /auth/reset-password
```json
{ "uid": 2, "token": "<64 karakter hex>", "password": "BukuBaru2026", "konfirmasi_password": "BukuBaru2026" }
```
200 sukses. 400 `RESET_INVALID` bila tautan salah atau kedaluwarsa.

## Uji cepat dengan curl
```bash
curl http://localhost:4000/api/health
curl -X POST http://localhost:4000/api/auth/register -H "Content-Type: application/json" \
  -d '{"nama":"Dina Rahayu","email":"dina@gmail.com","no_whatsapp":"081234567890","jurusan_id":1,"password":"Buku2026","konfirmasi_password":"Buku2026"}'
# Kode OTP muncul di terminal backend (MAIL_MODE=console)
curl -X POST http://localhost:4000/api/auth/verify-otp -H "Content-Type: application/json" -d '{"email":"dina@gmail.com","kode":"123456"}'
curl -X POST http://localhost:4000/api/auth/login -H "Content-Type: application/json" -d '{"email":"dina@gmail.com","password":"Buku2026"}'
```

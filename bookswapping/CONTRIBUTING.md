# Panduan Kontribusi Tim

## Cabang (branch)

| Cabang | Fungsi | Aturan |
|---|---|---|
| `main` | Versi stabil untuk demo/rilis | Dilindungi; hanya menerima merge dari `develop` oleh Ketua Tim |
| `develop` | Integrasi harian | Dilindungi; hanya lewat Pull Request (PR) |
| `feature/<nama>-<fitur>` | Pekerjaan per anggota | Contoh: `feature/rina-otp-backend`, `feature/andi-register-page` |
| `fix/<nama>-<masalah>` | Perbaikan galat | Contoh: `fix/budi-login-redirect` |

Alur: `git switch develop && git pull` -> `git switch -c feature/<nama>-<fitur>` -> kerjakan -> commit kecil -> `git push -u origin <cabang>` -> buka PR ke `develop`.

## Pesan commit

Format: `jenis(ruang-lingkup): ringkasan singkat dalam bahasa Indonesia`

Jenis: `fitur`, `perbaikan`, `dokumen`, `gaya`, `refaktor`, `tes`, `konfigurasi`.

Contoh: `fitur(auth): tambah endpoint verifikasi OTP`, `perbaikan(ui): rapikan pesan galat form registrasi`.

## Pull Request dan review

1. Satu PR = satu tujuan, idealnya kurang dari 400 baris perubahan.
2. Isi templat PR (ringkasan, kode halaman/fungsi, cara uji, daftar periksa).
3. Minimal **1 persetujuan** dari anggota lain; PR yang menyentuh basis data atau autentikasi wajib ditinjau oleh Anggota 3 atau Anggota 2.
4. Reviewer menjawab dalam 24 jam; penulis memperbaiki komentar lalu meminta tinjau ulang.
5. Gunakan **Squash and merge** ke `develop`. Hapus cabang setelah merge.
6. CI (tes dan build) harus hijau sebelum merge.

## Definisi selesai (Definition of Done)

- Fitur berjalan end-to-end (antarmuka -> API -> basis data) sesuai dokumen desain.
- Validasi dan pesan galat sesuai pedoman bahasa; tampilan diperiksa di lebar 360 px dan desktop.
- Tes unit untuk logika murni lulus; tidak ada galat di konsol browser/terminal.
- Tidak ada rahasia pada kode. Dokumentasi/README diperbarui bila perlu.
- Sudah di-review dan di-merge ke `develop`.

## Aturan kode ringkas

- Nama berkas: komponen React `PascalCase.jsx`; lainnya `camelCase.js`; SQL `NNN_deskripsi.sql`.
- Nama variabel dan fungsi dalam bahasa Inggris atau Indonesia secara konsisten per modul; kolom basis data mengikuti skema (snake_case).
- Jangan menaruh logika bisnis di controller atau komponen; letakkan di service (backend) atau fungsi/hook (frontend).
- Semua kueri SQL memakai parameter (`?`), **tidak** menyambung string dari masukan pengguna.
- Jangan commit `.env`, `node_modules`, atau berkas unggahan.

## Konflik dan rilis

- Tarik `develop` ke cabang Anda sering-sering (`git pull origin develop`) agar konflik kecil.
- Konflik diselesaikan oleh pemilik cabang; bila ragu, selesaikan berdua lewat panggilan singkat.
- Setiap akhir minggu: Ketua Tim membuat tag `v0.<minggu>.0` dari `develop` setelah demo.

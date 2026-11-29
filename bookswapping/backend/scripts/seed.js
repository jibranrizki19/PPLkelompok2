/**
 * Data awal (aman dijalankan berulang kali / idempoten).
 *   npm run db:seed
 * Catatan: daftar jurusan, mata kuliah, dan meeting point di bawah hanyalah CONTOH.
 * Sesuaikan dengan data STMIK El Rahma sebelum demo.
 */
import bcrypt from 'bcryptjs';
import { pool } from '../src/config/db.js';

const JURUSAN = ['Informatika', 'Sistem Informasi'];
const KATEGORI = [
  ['Buku Teks', 'Buku utama mata kuliah'],
  ['Buku Referensi', 'Buku pendamping dan referensi'],
  ['Modul Praktikum', 'Modul atau panduan praktikum'],
  ['Kamus dan Panduan', 'Kamus, panduan, dan buku saku'],
  ['Lainnya', 'Kategori buku lain'],
];
const MATA_KULIAH = {
  Informatika: [
    ['Algoritma dan Pemrograman', 1], ['Struktur Data', 2], ['Basis Data', 3], ['Pemrograman Web', 3],
    ['Jaringan Komputer', 4], ['Rekayasa Perangkat Lunak', 5], ['Proyek Perangkat Lunak', 5],
  ],
  'Sistem Informasi': [
    ['Pengantar Sistem Informasi', 1], ['Basis Data', 2], ['Analisis dan Perancangan Sistem', 3], ['Sistem Informasi Manajemen', 4],
  ],
};
const MEETING_POINTS = [
  ['Perpustakaan Kampus', 'Dekat resepsionis, ramai dan ada petugas.'],
  ['Kantin Utama', 'Area terbuka, ramai pada jam istirahat.'],
  ['Lobi Gedung Utama', 'Dekat satpam, ada CCTV.'],
];

const conn = await pool.getConnection();
try {
  await conn.beginTransaction();
  for (const nama of JURUSAN) await conn.query('INSERT IGNORE INTO jurusan (nama_jurusan) VALUES (?)', [nama]);
  for (const [nama, desk] of KATEGORI) await conn.query('INSERT IGNORE INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)', [nama, desk]);
  for (const [jur, list] of Object.entries(MATA_KULIAH)) {
    const [[row]] = await conn.query('SELECT id FROM jurusan WHERE nama_jurusan = ?', [jur]);
    for (const [nama, sem] of list) {
      await conn.query('INSERT IGNORE INTO mata_kuliah (jurusan_id, nama_mk, semester) VALUES (?, ?, ?)', [row.id, nama, sem]);
    }
  }
  for (const [nama, ket] of MEETING_POINTS) await conn.query('INSERT IGNORE INTO meeting_points (nama_lokasi, keterangan) VALUES (?, ?)', [nama, ket]);

  const email = (process.env.SEED_ADMIN_EMAIL || 'admin@bookswapping.local').toLowerCase();
  const pass = process.env.SEED_ADMIN_PASSWORD || 'Admin#12345';
  const [[inf]] = await conn.query("SELECT id FROM jurusan WHERE nama_jurusan = 'Informatika'");
  const [exists] = await conn.query('SELECT id FROM users WHERE email = ?', [email]);
  if (!exists.length) {
    await conn.query(
      `INSERT INTO users (nama, email, password_hash, no_whatsapp, jurusan_id, peran, status_verifikasi, email_terverifikasi_pada)
       VALUES ('Admin Komunitas', ?, ?, '6281200000000', ?, 'admin', 'terverifikasi', NOW())`,
      [email, await bcrypt.hash(pass, 10), inf.id]);
    console.log(`Akun admin dibuat: ${email}`);
  } else {
    console.log(`Akun admin sudah ada: ${email}`);
  }
  await conn.commit();
  console.log('Seeder selesai.');
} catch (err) {
  await conn.rollback();
  console.error('Seeder gagal:', err.message);
  process.exitCode = 1;
} finally {
  conn.release();
  await pool.end();
}

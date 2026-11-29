import { select, exec } from '../../config/db.js';

const PUBLIC_COLUMNS = `u.id, u.nama, u.email, u.no_whatsapp, u.jurusan_id, j.nama_jurusan, u.foto_profil_url, u.nim,
  u.peran, u.status_verifikasi, u.status_akun, u.rating_rata, u.jumlah_rating, u.created_at`;

export async function findByEmail(email, conn) {
  const rows = await select('SELECT * FROM users WHERE email = ? LIMIT 1', [email], conn);
  return rows[0] || null;
}

export async function findById(id, conn) {
  const rows = await select('SELECT * FROM users WHERE id = ? LIMIT 1', [id], conn);
  return rows[0] || null;
}

export async function findPublicProfile(id) {
  const rows = await select(
    `SELECT ${PUBLIC_COLUMNS} FROM users u JOIN jurusan j ON j.id = u.jurusan_id WHERE u.id = ? LIMIT 1`, [id]);
  return rows[0] || null;
}

export async function create({ nama, email, passwordHash, noWhatsapp, jurusanId }, conn) {
  const r = await exec(
    `INSERT INTO users (nama, email, password_hash, no_whatsapp, jurusan_id) VALUES (?, ?, ?, ?, ?)`,
    [nama, email, passwordHash, noWhatsapp, jurusanId], conn);
  return r.insertId;
}

/** Dipakai ketika pengguna mendaftar ulang dengan email yang belum terverifikasi. */
export function updateRegistration(id, { nama, passwordHash, noWhatsapp, jurusanId }, conn) {
  return exec(
    `UPDATE users SET nama = ?, password_hash = ?, no_whatsapp = ?, jurusan_id = ? WHERE id = ?`,
    [nama, passwordHash, noWhatsapp, jurusanId, id], conn);
}

export const markEmailVerified = (id, conn) =>
  exec('UPDATE users SET email_terverifikasi_pada = NOW() WHERE id = ?', [id], conn);

export const updatePassword = (id, passwordHash, conn) =>
  exec('UPDATE users SET password_hash = ? WHERE id = ?', [passwordHash, id], conn);

export const touchLastLogin = (id) => exec('UPDATE users SET terakhir_login = NOW() WHERE id = ?', [id]);

import { select, exec } from '../../config/db.js';

/** Waktu kedaluwarsa dihitung di MySQL (NOW) agar tidak terpengaruh perbedaan zona waktu aplikasi dan DB. */
export async function create({ userId, tujuan, kodeHash, ttlMinutes }, conn) {
  const r = await exec(
    `INSERT INTO otp_codes (user_id, tujuan, kode_hash, kedaluwarsa_pada)
     VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL ? MINUTE))`,
    [userId, tujuan, kodeHash, ttlMinutes], conn);
  return r.insertId;
}

/** Kode terbaru yang belum dipakai. */
export async function findLatestActive(userId, tujuan, conn) {
  const rows = await select(
    `SELECT id, kode_hash, percobaan, (kedaluwarsa_pada < NOW()) AS kedaluwarsa
       FROM otp_codes WHERE user_id = ? AND tujuan = ? AND terpakai = 0
      ORDER BY id DESC LIMIT 1`, [userId, tujuan], conn);
  return rows[0] || null;
}

/** Umur (detik) kode terbaru, dipakai untuk jeda kirim ulang. */
export async function latestAgeSeconds(userId, tujuan) {
  const rows = await select(
    `SELECT TIMESTAMPDIFF(SECOND, created_at, NOW()) AS umur
       FROM otp_codes WHERE user_id = ? AND tujuan = ? ORDER BY id DESC LIMIT 1`, [userId, tujuan]);
  return rows[0] ? Number(rows[0].umur) : null;
}

export const incrementAttempts = (id) => exec('UPDATE otp_codes SET percobaan = percobaan + 1 WHERE id = ?', [id]);
export const markUsed = (id, conn) => exec('UPDATE otp_codes SET terpakai = 1 WHERE id = ?', [id], conn);
export const invalidateAll = (userId, tujuan, conn) =>
  exec('UPDATE otp_codes SET terpakai = 1 WHERE user_id = ? AND tujuan = ? AND terpakai = 0', [userId, tujuan], conn);
/** Dapat dijalankan berkala untuk membersihkan kode lama. */
export const deleteExpired = () => exec('DELETE FROM otp_codes WHERE kedaluwarsa_pada < NOW() - INTERVAL 1 DAY');

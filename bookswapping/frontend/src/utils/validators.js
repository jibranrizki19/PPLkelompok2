/**
 * Validasi sisi klien untuk umpan balik cepat. Backend tetap menjadi sumber kebenaran
 * (aturan yang sama ada di backend/src/utils/validators.js). Ubah keduanya bersamaan.
 */
const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

export const isEmail = (v) => EMAIL_RE.test(String(v || '').trim());

export function normalizeWhatsapp(input) {
  const digits = String(input ?? '').replace(/[\s\-().+]/g, '');
  if (!/^\d+$/.test(digits)) return null;
  let n = digits;
  if (n.startsWith('08')) n = `62${n.slice(1)}`;
  else if (!n.startsWith('62')) return null;
  if (n.length < 10 || n.length > 15) return null;
  return n;
}

export function validatePassword(pw) {
  if (typeof pw !== 'string' || pw.length < 8) return 'Kata sandi minimal 8 karakter.';
  if (pw.length > 72) return 'Kata sandi maksimal 72 karakter.';
  if (!/[A-Za-z]/.test(pw) || !/\d/.test(pw)) return 'Kata sandi harus memuat huruf dan angka.';
  return null;
}

/** Mengembalikan pesan galat satu kolom (atau '' bila valid). */
export const rules = {
  nama: (v) => (String(v || '').trim().length >= 3 && String(v).trim().length <= 100 ? '' : 'Nama harus 3 sampai 100 karakter.'),
  email: (v) => (isEmail(v) ? '' : 'Format email tidak valid.'),
  no_whatsapp: (v) => (normalizeWhatsapp(v) ? '' : 'Nomor WhatsApp tidak valid. Gunakan format 08xxxxxxxxxx.'),
  jurusan_id: (v) => (Number(v) > 0 ? '' : 'Pilih jurusan Anda.'),
  password: (v) => validatePassword(v) || '',
  loginPassword: (v) => (v ? '' : 'Kata sandi wajib diisi.'),
};

export const confirmRule = (password, konfirmasi) => (password === konfirmasi ? '' : 'Konfirmasi kata sandi tidak sama.');

export const hasAny = (errors) => Object.values(errors).some(Boolean);

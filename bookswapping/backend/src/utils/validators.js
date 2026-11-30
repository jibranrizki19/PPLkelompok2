/**
 * Validator manual tanpa dependensi (mudah dipahami dan diuji).
 * Setiap fungsi mengembalikan { value, errors } ; errors kosong berarti valid.
 * Pesan galat mengikuti pedoman bahasa pada Dokumen Rancangan UI/UX (Subbab 4.6).
 */
const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

export const isEmail = (v) => typeof v === 'string' && v.trim().length <= 150 && EMAIL_RE.test(v.trim());
export const isPositiveInt = (v) => Number.isInteger(Number(v)) && Number(v) > 0;
const str = (v) => (typeof v === 'string' ? v.trim() : '');

/**
 * Normalisasi nomor WhatsApp ke format internasional tanpa tanda plus (untuk tautan wa.me).
 * "0812-3456-7890" -> "6281234567890"; "+62 812..." -> "62812..."; selain itu mengembalikan null.
 */
export function normalizeWhatsapp(input) {
  const digits = String(input ?? '').replace(/[\s\-().+]/g, '');
  if (!/^\d+$/.test(digits)) return null;
  let n = digits;
  if (n.startsWith('08')) n = `62${n.slice(1)}`;
  else if (!n.startsWith('62')) return null;
  if (n.length < 10 || n.length > 15) return null;
  return n;
}

/** Kata sandi: minimal 8 karakter, memuat huruf dan angka. */
export function validatePassword(pw) {
  if (typeof pw !== 'string' || pw.length < 8) return 'Kata sandi minimal 8 karakter.';
  if (pw.length > 72) return 'Kata sandi maksimal 72 karakter.';
  if (!/[A-Za-z]/.test(pw) || !/\d/.test(pw)) return 'Kata sandi harus memuat huruf dan angka.';
  return null;
}

const add = (errors, field, message) => { (errors[field] ||= []).push(message); };

export function validateRegister(body = {}) {
  const errors = {};
  const nama = str(body.nama);
  const email = str(body.email).toLowerCase();
  const wa = normalizeWhatsapp(body.no_whatsapp);
  const jurusanId = Number(body.jurusan_id);

  if (nama.length < 3 || nama.length > 100) add(errors, 'nama', 'Nama harus 3 sampai 100 karakter.');
  if (!isEmail(email)) add(errors, 'email', 'Format email tidak valid.');
  if (!wa) add(errors, 'no_whatsapp', 'Nomor WhatsApp tidak valid. Gunakan format 08xxxxxxxxxx atau 62xxxxxxxxxx.');
  if (!isPositiveInt(jurusanId)) add(errors, 'jurusan_id', 'Pilih jurusan Anda.');
  const pwErr = validatePassword(body.password);
  if (pwErr) add(errors, 'password', pwErr);
  else if (body.password !== body.konfirmasi_password) add(errors, 'konfirmasi_password', 'Konfirmasi kata sandi tidak sama.');

  return { value: { nama, email, no_whatsapp: wa, jurusan_id: jurusanId, password: body.password }, errors };
}

export function validateLogin(body = {}) {
  const errors = {};
  const email = str(body.email).toLowerCase();
  if (!isEmail(email)) add(errors, 'email', 'Format email tidak valid.');
  if (typeof body.password !== 'string' || body.password.length === 0) add(errors, 'password', 'Kata sandi wajib diisi.');
  return { value: { email, password: body.password }, errors };
}

export function validateVerifyOtp(body = {}) {
  const errors = {};
  const email = str(body.email).toLowerCase();
  const kode = str(body.kode);
  if (!isEmail(email)) add(errors, 'email', 'Format email tidak valid.');
  if (!/^\d{6}$/.test(kode)) add(errors, 'kode', 'Kode harus 6 digit angka.');
  return { value: { email, kode }, errors };
}

export function validateEmailOnly(body = {}) {
  const errors = {};
  const email = str(body.email).toLowerCase();
  if (!isEmail(email)) add(errors, 'email', 'Format email tidak valid.');
  return { value: { email }, errors };
}

export function validateResetPassword(body = {}) {
  const errors = {};
  const uid = Number(body.uid);
  const token = str(body.token);
  if (!isPositiveInt(uid)) add(errors, 'uid', 'Tautan atur ulang tidak valid.');
  if (!/^[a-f0-9]{64}$/.test(token)) add(errors, 'token', 'Tautan atur ulang tidak valid.');
  const pwErr = validatePassword(body.password);
  if (pwErr) add(errors, 'password', pwErr);
  else if (body.password !== body.konfirmasi_password) add(errors, 'konfirmasi_password', 'Konfirmasi kata sandi tidak sama.');
  return { value: { uid, token, password: body.password }, errors };
}

export const hasErrors = (errors) => Object.keys(errors).length > 0;

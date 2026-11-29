import { randomBytes, randomInt, createHash, timingSafeEqual } from 'node:crypto';

/** Kode OTP numerik, misalnya "048123" (selalu berisi digit, panjang tetap). */
export function generateOtp(length = 6) {
  let code = '';
  for (let i = 0; i < length; i += 1) code += String(randomInt(0, 10));
  return code;
}

/** Token acak heksadesimal untuk tautan atur ulang kata sandi. */
export function generateToken(bytes = 32) {
  return randomBytes(bytes).toString('hex');
}

export const sha256 = (text) => createHash('sha256').update(String(text)).digest('hex');

/** Perbandingan string yang tahan serangan timing. */
export function safeEqual(a, b) {
  const bufA = Buffer.from(String(a), 'utf8');
  const bufB = Buffer.from(String(b), 'utf8');
  if (bufA.length !== bufB.length) return false;
  return timingSafeEqual(bufA, bufB);
}

import bcrypt from 'bcryptjs';
import jwt from 'jsonwebtoken';
import { env } from '../../config/env.js';
import { select, withTransaction } from '../../config/db.js';
import * as users from '../users/user.repository.js';
import * as otps from './otp.repository.js';
import { generateOtp, generateToken, sha256, safeEqual } from '../../utils/otp.js';
import { sendOtpEmail, sendResetEmail } from '../../services/mail.service.js';
import { AppError, conflict, forbidden, unauthorized, tooManyRequests, badRequest, unprocessable } from '../../utils/errors.js';

const BCRYPT_ROUNDS = 10;
// Hash tiruan agar waktu respons login tidak membocorkan apakah email terdaftar.
const DUMMY_HASH = bcrypt.hashSync('kata-sandi-tiruan-1', BCRYPT_ROUNDS);

const publicUser = (u) => ({
  id: u.id, nama: u.nama, email: u.email, peran: u.peran, jurusan_id: u.jurusan_id,
  status_verifikasi: u.status_verifikasi,
});

async function issueVerificationOtp(user) {
  const kode = generateOtp(6);
  const kodeHash = await bcrypt.hash(kode, BCRYPT_ROUNDS);
  await withTransaction(async (conn) => {
    await otps.invalidateAll(user.id, 'verifikasi_email', conn);
    await otps.create({ userId: user.id, tujuan: 'verifikasi_email', kodeHash, ttlMinutes: env.otp.ttlMinutes }, conn);
  });
  try {
    await sendOtpEmail({ to: user.email, nama: user.nama, kode, ttlMinutes: env.otp.ttlMinutes });
    return true;
  } catch (err) {
    console.error('[MAIL] Gagal mengirim OTP:', err.message);
    return false;
  }
}

/** F-01 / UC-01: registrasi akun lalu kirim OTP. */
export async function register(input) {
  const jurusan = await select('SELECT id FROM jurusan WHERE id = ? LIMIT 1', [input.jurusan_id]);
  if (!jurusan[0]) throw unprocessable('Data yang dikirim belum valid.', { jurusan_id: ['Jurusan tidak ditemukan.'] });

  const passwordHash = await bcrypt.hash(input.password, BCRYPT_ROUNDS);
  let user = await users.findByEmail(input.email);

  if (user && user.email_terverifikasi_pada) {
    throw conflict('Email sudah terdaftar. Silakan masuk atau gunakan email lain.', { errors: { email: ['Email sudah terdaftar. Silakan masuk.'] } });
  }
  if (user) {
    // Email pernah mendaftar tetapi belum diverifikasi: perbarui data lalu kirim ulang OTP.
    await users.updateRegistration(user.id, { nama: input.nama, passwordHash, noWhatsapp: input.no_whatsapp, jurusanId: input.jurusan_id });
    user = { ...user, nama: input.nama };
  } else {
    const id = await users.create({ nama: input.nama, email: input.email, passwordHash, noWhatsapp: input.no_whatsapp, jurusanId: input.jurusan_id });
    user = { id, nama: input.nama, email: input.email };
  }
  const emailSent = await issueVerificationOtp(user);
  return { email: user.email, email_terkirim: emailSent };
}

/** F-01 / UC-02: verifikasi kode OTP. */
export async function verifyEmail({ email, kode }) {
  const generic = badRequest('Kode salah atau kedaluwarsa. Anda dapat meminta kode baru.', { code: 'OTP_INVALID' });
  const user = await users.findByEmail(email);
  if (!user) throw generic;
  if (user.email_terverifikasi_pada) return { sudah_terverifikasi: true };

  const otp = await otps.findLatestActive(user.id, 'verifikasi_email');
  if (!otp) throw badRequest('Kode tidak ditemukan. Kirim ulang kode.', { code: 'OTP_NOT_FOUND' });
  if (Number(otp.kedaluwarsa) === 1) throw badRequest('Kode kedaluwarsa. Kirim ulang kode.', { code: 'OTP_EXPIRED' });
  if (otp.percobaan >= env.otp.maxAttempts) {
    throw tooManyRequests('Terlalu banyak percobaan. Minta kode baru.', { code: 'OTP_LOCKED' });
  }

  const match = await bcrypt.compare(kode, otp.kode_hash);
  if (!match) {
    await otps.incrementAttempts(otp.id);
    const sisa = Math.max(env.otp.maxAttempts - (otp.percobaan + 1), 0);
    throw badRequest(`Kode salah. Sisa percobaan: ${sisa}.`, { code: 'OTP_INVALID', errors: { kode: [`Kode salah. Sisa percobaan: ${sisa}.`] } });
  }

  await withTransaction(async (conn) => {
    await otps.markUsed(otp.id, conn);
    await users.markEmailVerified(user.id, conn);
  });
  return { sudah_terverifikasi: false };
}

/** Kirim ulang OTP dengan jeda minimal 60 detik. */
export async function resendOtp({ email }) {
  const user = await users.findByEmail(email);
  // Respons selalu sama agar tidak membocorkan email terdaftar atau tidak.
  if (!user || user.email_terverifikasi_pada) return { dikirim: true };

  const umur = await otps.latestAgeSeconds(user.id, 'verifikasi_email');
  if (umur !== null && umur < env.otp.resendSeconds) {
    const tunggu = env.otp.resendSeconds - umur;
    throw tooManyRequests(`Tunggu ${tunggu} detik sebelum meminta kode baru.`, { code: 'OTP_RESEND_WAIT', errors: { retry_after: [tunggu] } });
  }
  await issueVerificationOtp(user);
  return { dikirim: true };
}

/** F-02 / UC-03: login dan penerbitan JWT. */
export async function login({ email, password }) {
  const user = await users.findByEmail(email);
  const hash = user ? user.password_hash : DUMMY_HASH;
  const match = await bcrypt.compare(password, hash);
  if (!user || !match) throw unauthorized('Email atau kata sandi salah. Periksa kembali lalu coba lagi.', { code: 'INVALID_CREDENTIALS' });

  if (user.status_akun !== 'aktif') throw forbidden('Akun Anda diblokir. Hubungi pengurus komunitas.', { code: 'ACCOUNT_BLOCKED' });
  if (!user.email_terverifikasi_pada) throw forbidden('Email Anda belum terverifikasi. Masukkan kode OTP yang kami kirim.', { code: 'EMAIL_NOT_VERIFIED' });

  await users.touchLastLogin(user.id);
  const token = jwt.sign({ sub: user.id, role: user.peran }, env.jwt.secret, { expiresIn: env.jwt.expiresIn });
  return { token, user: publicUser(user) };
}

/** Lupa kata sandi: selalu merespons sama; email dikirim hanya bila akun layak. */
export async function forgotPassword({ email }) {
  const user = await users.findByEmail(email);
  if (!user || !user.email_terverifikasi_pada || user.status_akun !== 'aktif') return { dikirim: true };

  const umur = await otps.latestAgeSeconds(user.id, 'reset_password');
  if (umur !== null && umur < env.otp.resendSeconds) return { dikirim: true };

  const token = generateToken(32);
  await withTransaction(async (conn) => {
    await otps.invalidateAll(user.id, 'reset_password', conn);
    await otps.create({ userId: user.id, tujuan: 'reset_password', kodeHash: sha256(token), ttlMinutes: env.reset.ttlMinutes }, conn);
  });
  const link = `${env.frontendUrl}/atur-ulang-kata-sandi?uid=${user.id}&token=${token}`;
  try {
    await sendResetEmail({ to: user.email, nama: user.nama, link, ttlMinutes: env.reset.ttlMinutes });
  } catch (err) {
    console.error('[MAIL] Gagal mengirim tautan atur ulang:', err.message);
  }
  return { dikirim: true };
}

export async function resetPassword({ uid, token, password }) {
  const invalid = badRequest('Tautan atur ulang tidak valid atau sudah kedaluwarsa. Minta tautan baru.', { code: 'RESET_INVALID' });
  const user = await users.findById(uid);
  if (!user) throw invalid;
  const record = await otps.findLatestActive(uid, 'reset_password');
  if (!record || Number(record.kedaluwarsa) === 1) throw invalid;
  if (!safeEqual(record.kode_hash, sha256(token))) throw invalid;

  const passwordHash = await bcrypt.hash(password, BCRYPT_ROUNDS);
  await withTransaction(async (conn) => {
    await users.updatePassword(uid, passwordHash, conn);
    await otps.invalidateAll(uid, 'reset_password', conn);
  });
  return { berhasil: true };
}

export { AppError };

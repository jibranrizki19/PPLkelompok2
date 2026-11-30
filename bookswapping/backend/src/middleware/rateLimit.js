import rateLimit from 'express-rate-limit';
import { failBody } from '../utils/response.js';

const make = (windowMinutes, limit, message) =>
  rateLimit({
    windowMs: windowMinutes * 60 * 1000,
    limit,
    standardHeaders: true,
    legacyHeaders: false,
    handler: (req, res) => res.status(429).json(failBody(message, { code: 'RATE_LIMITED' })),
  });

// Batas per alamat IP (NF-04 pada DPPL: pembatasan percobaan login dan OTP)
export const loginLimiter = make(15, 10, 'Terlalu banyak percobaan masuk. Coba lagi dalam 15 menit.');
export const otpLimiter = make(15, 20, 'Terlalu banyak permintaan kode. Coba lagi dalam 15 menit.');
export const registerLimiter = make(60, 10, 'Terlalu banyak pendaftaran dari perangkat ini. Coba lagi nanti.');

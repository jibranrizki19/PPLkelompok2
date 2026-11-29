import { AppError } from '../utils/errors.js';
import { failBody } from '../utils/response.js';
import { env } from '../config/env.js';

export function notFoundHandler(req, res) {
  res.status(404).json(failBody(`Endpoint ${req.method} ${req.originalUrl} tidak ditemukan.`));
}

// eslint-disable-next-line no-unused-vars
export function errorHandler(err, req, res, next) {
  if (err instanceof AppError) {
    return res.status(err.status).json(failBody(err.message, { errors: err.errors, code: err.code }));
  }
  // JSON body rusak
  if (err instanceof SyntaxError && err.status === 400 && 'body' in err) {
    return res.status(400).json(failBody('Format JSON yang dikirim tidak valid.'));
  }
  // Pelanggaran UNIQUE pada MySQL
  if (err && err.code === 'ER_DUP_ENTRY') {
    return res.status(409).json(failBody('Data sudah ada dan tidak boleh duplikat.'));
  }
  console.error('[ERROR]', err);
  const message = env.isProd ? 'Terjadi kesalahan pada server. Silakan coba lagi.' : `Kesalahan server: ${err?.message || err}`;
  return res.status(500).json(failBody(message));
}

import jwt from 'jsonwebtoken';
import { env } from '../config/env.js';
import { select } from '../config/db.js';
import { unauthorized, forbidden } from '../utils/errors.js';

/** Memastikan permintaan membawa JWT valid dan akun masih aktif. */
export async function authenticate(req, res, next) {
  try {
    const header = req.headers.authorization || '';
    const [scheme, token] = header.split(' ');
    if (scheme !== 'Bearer' || !token) throw unauthorized();

    let payload;
    try {
      payload = jwt.verify(token, env.jwt.secret);
    } catch {
      throw unauthorized('Sesi Anda berakhir. Silakan masuk kembali.', { code: 'TOKEN_INVALID' });
    }

    const rows = await select('SELECT id, peran, status_akun FROM users WHERE id = ? LIMIT 1', [payload.sub]);
    const user = rows[0];
    if (!user) throw unauthorized();
    if (user.status_akun !== 'aktif') throw forbidden('Akun Anda diblokir. Hubungi pengurus komunitas.', { code: 'ACCOUNT_BLOCKED' });

    req.user = { id: user.id, peran: user.peran };
    next();
  } catch (err) {
    next(err);
  }
}

/** Membatasi akses berdasarkan peran: requireRole('admin') atau requireRole('mahasiswa', 'admin'). */
export const requireRole = (...roles) => (req, res, next) => {
  if (!req.user || !roles.includes(req.user.peran)) return next(forbidden());
  return next();
};

import { Router } from 'express';
import { authenticate } from '../../middleware/auth.js';
import { findPublicProfile } from './user.repository.js';
import { ok } from '../../utils/response.js';
import { notFound } from '../../utils/errors.js';

const router = Router();

// UC-05 (bagian baca): profil pengguna yang sedang login. PUT /api/me dikerjakan pada Minggu 2.
router.get('/', authenticate, async (req, res, next) => {
  try {
    const profile = await findPublicProfile(req.user.id);
    if (!profile) throw notFound('Pengguna tidak ditemukan.');
    ok(res, profile);
  } catch (err) {
    next(err);
  }
});

export default router;

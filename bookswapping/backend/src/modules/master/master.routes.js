import { Router } from 'express';
import * as repo from './master.repository.js';
import { ok } from '../../utils/response.js';
import { isPositiveInt } from '../../utils/validators.js';
import { unprocessable } from '../../utils/errors.js';

const router = Router();
const wrap = (fn) => async (req, res, next) => { try { await fn(req, res); } catch (e) { next(e); } };

router.get('/jurusan', wrap(async (req, res) => ok(res, await repo.listJurusan())));
router.get('/kategori', wrap(async (req, res) => ok(res, await repo.listKategori())));
router.get('/meeting-points', wrap(async (req, res) => ok(res, await repo.listMeetingPoints())));
router.get('/mata-kuliah', wrap(async (req, res) => {
  const { jurusan_id: jurusanId } = req.query;
  if (jurusanId !== undefined && !isPositiveInt(jurusanId)) throw unprocessable('Parameter tidak valid.', { jurusan_id: ['jurusan_id harus berupa angka positif.'] });
  ok(res, await repo.listMataKuliah(jurusanId ? Number(jurusanId) : null));
}));

export default router;

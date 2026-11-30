import { test } from 'node:test';
import assert from 'node:assert/strict';
import { ok, created, failBody } from '../src/utils/response.js';
import { AppError, unprocessable } from '../src/utils/errors.js';

const fakeRes = () => {
  const res = { statusCode: null, body: null };
  res.status = (c) => { res.statusCode = c; return res; };
  res.json = (b) => { res.body = b; return res; };
  return res;
};

test('ok: format sukses seragam', () => {
  const res = fakeRes();
  ok(res, { a: 1 }, { message: 'Berhasil', meta: { page: 1 } });
  assert.equal(res.statusCode, 200);
  assert.deepEqual(res.body, { success: true, message: 'Berhasil', data: { a: 1 }, meta: { page: 1 } });
});

test('created: status 201', () => {
  const res = fakeRes();
  created(res, { id: 7 });
  assert.equal(res.statusCode, 201);
  assert.equal(res.body.data.id, 7);
});

test('failBody dan AppError', () => {
  assert.deepEqual(failBody('Galat', { code: 'X' }), { success: false, message: 'Galat', code: 'X' });
  const err = unprocessable('Tidak valid', { email: ['salah'] });
  assert.ok(err instanceof AppError);
  assert.equal(err.status, 422);
  assert.deepEqual(err.errors, { email: ['salah'] });
});

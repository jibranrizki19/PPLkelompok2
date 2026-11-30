import { test } from 'node:test';
import assert from 'node:assert/strict';
import { generateOtp, generateToken, sha256, safeEqual } from '../src/utils/otp.js';

test('generateOtp: 6 digit angka dan tidak selalu sama', () => {
  const seen = new Set();
  for (let i = 0; i < 200; i += 1) {
    const code = generateOtp();
    assert.match(code, /^\d{6}$/);
    seen.add(code);
  }
  assert.ok(seen.size > 100, 'kode harus acak');
});

test('generateToken: 64 karakter heksadesimal', () => {
  assert.match(generateToken(32), /^[a-f0-9]{64}$/);
  assert.notEqual(generateToken(), generateToken());
});

test('sha256 dan safeEqual', () => {
  assert.equal(sha256('abc'), 'ba7816bf8f01cfea414140de5dae2223b00361a396177a9cb410ff61f20015ad');
  assert.ok(safeEqual(sha256('x'), sha256('x')));
  assert.ok(!safeEqual(sha256('x'), sha256('y')));
  assert.ok(!safeEqual('abc', 'abcd'));
});

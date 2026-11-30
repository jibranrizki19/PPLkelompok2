import { test } from 'node:test';
import assert from 'node:assert/strict';
import {
  normalizeWhatsapp, validatePassword, validateRegister, validateLogin, validateVerifyOtp, validateResetPassword, hasErrors, isEmail,
} from '../src/utils/validators.js';

test('normalizeWhatsapp: mengubah format lokal ke internasional', () => {
  assert.equal(normalizeWhatsapp('0812-3456-7890'), '6281234567890');
  assert.equal(normalizeWhatsapp('+62 812 3456 7890'), '6281234567890');
  assert.equal(normalizeWhatsapp('6281234567890'), '6281234567890');
});

test('normalizeWhatsapp: menolak masukan tidak valid', () => {
  assert.equal(normalizeWhatsapp('12345'), null);
  assert.equal(normalizeWhatsapp('0812abc'), null);
  assert.equal(normalizeWhatsapp('0812'), null);
  assert.equal(normalizeWhatsapp('0812345678901234567'), null);
  assert.equal(normalizeWhatsapp(undefined), null);
});

test('validatePassword: aturan huruf, angka, dan panjang', () => {
  assert.ok(validatePassword('abc123'));
  assert.ok(validatePassword('abcdefgh'));
  assert.ok(validatePassword('12345678'));
  assert.equal(validatePassword('Buku2026'), null);
});

test('isEmail', () => {
  assert.ok(isEmail('dina@gmail.com'));
  assert.ok(!isEmail('dina@'));
  assert.ok(!isEmail('dina gmail.com'));
});

const validBody = {
  nama: 'Dina Rahayu', email: ' Dina@Gmail.com ', no_whatsapp: '081234567890', jurusan_id: '1',
  password: 'Buku2026', konfirmasi_password: 'Buku2026',
};

test('validateRegister: data valid dinormalisasi', () => {
  const { value, errors } = validateRegister(validBody);
  assert.equal(hasErrors(errors), false);
  assert.equal(value.email, 'dina@gmail.com');
  assert.equal(value.no_whatsapp, '6281234567890');
  assert.equal(value.jurusan_id, 1);
});

test('validateRegister: mengumpulkan semua galat per kolom', () => {
  const { errors } = validateRegister({ nama: 'Di', email: 'x', no_whatsapp: '1', jurusan_id: '', password: '123' });
  for (const f of ['nama', 'email', 'no_whatsapp', 'jurusan_id', 'password']) assert.ok(errors[f], `harus ada galat untuk ${f}`);
});

test('validateRegister: konfirmasi kata sandi harus sama', () => {
  const { errors } = validateRegister({ ...validBody, konfirmasi_password: 'Berbeda1' });
  assert.ok(errors.konfirmasi_password);
});

test('validateLogin dan validateVerifyOtp', () => {
  assert.equal(hasErrors(validateLogin({ email: 'a@b.co', password: 'x' }).errors), false);
  assert.ok(validateLogin({ email: 'bukan-email', password: '' }).errors.password);
  assert.equal(hasErrors(validateVerifyOtp({ email: 'a@b.co', kode: '048123' }).errors), false);
  assert.ok(validateVerifyOtp({ email: 'a@b.co', kode: '12345' }).errors.kode);
  assert.ok(validateVerifyOtp({ email: 'a@b.co', kode: '12345a' }).errors.kode);
});

test('validateResetPassword: token heksadesimal 64 karakter', () => {
  const token = 'a'.repeat(64);
  assert.equal(hasErrors(validateResetPassword({ uid: 5, token, password: 'Buku2026', konfirmasi_password: 'Buku2026' }).errors), false);
  assert.ok(validateResetPassword({ uid: 5, token: 'pendek', password: 'Buku2026', konfirmasi_password: 'Buku2026' }).errors.token);
  assert.ok(validateResetPassword({ uid: 0, token, password: 'Buku2026', konfirmasi_password: 'Buku2026' }).errors.uid);
});

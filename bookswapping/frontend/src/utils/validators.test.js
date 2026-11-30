import { test } from 'node:test';
import assert from 'node:assert/strict';
import { rules, confirmRule, hasAny, normalizeWhatsapp, validatePassword } from './validators.js';

test('rules dasar', () => {
  assert.equal(rules.email('dina@gmail.com'), '');
  assert.ok(rules.email('dina@'));
  assert.ok(rules.nama('Di'));
  assert.equal(rules.nama('Dina Rahayu'), '');
  assert.ok(rules.jurusan_id(''));
  assert.equal(rules.jurusan_id('2'), '');
});

test('whatsapp dan kata sandi mengikuti aturan backend', () => {
  assert.equal(normalizeWhatsapp('0812-3456-7890'), '6281234567890');
  assert.equal(normalizeWhatsapp('abc'), null);
  assert.ok(validatePassword('abcdefgh'));
  assert.equal(validatePassword('Buku2026'), null);
});

test('confirmRule dan hasAny', () => {
  assert.equal(confirmRule('a', 'a'), '');
  assert.ok(confirmRule('a', 'b'));
  assert.equal(hasAny({ a: '', b: '' }), false);
  assert.equal(hasAny({ a: '', b: 'x' }), true);
});

import * as service from './auth.service.js';
import { ok, created } from '../../utils/response.js';
import { unprocessable } from '../../utils/errors.js';
import {
  validateRegister, validateLogin, validateVerifyOtp, validateEmailOnly, validateResetPassword, hasErrors,
} from '../../utils/validators.js';

const run = (validator, handler) => async (req, res, next) => {
  try {
    const { value, errors } = validator(req.body);
    if (hasErrors(errors)) throw unprocessable('Data yang dikirim belum valid.', errors);
    await handler(value, req, res);
  } catch (err) {
    next(err);
  }
};

export const register = run(validateRegister, async (value, req, res) => {
  const data = await service.register(value);
  created(res, data, { message: 'Akun dibuat. Kami mengirim kode verifikasi ke email Anda.' });
});

export const verifyOtp = run(validateVerifyOtp, async (value, req, res) => {
  const data = await service.verifyEmail(value);
  ok(res, data, { message: 'Akun aktif. Silakan masuk.' });
});

export const resendOtp = run(validateEmailOnly, async (value, req, res) => {
  const data = await service.resendOtp(value);
  ok(res, data, { message: 'Jika email terdaftar, kode baru telah dikirim.' });
});

export const login = run(validateLogin, async (value, req, res) => {
  const data = await service.login(value);
  ok(res, data, { message: 'Berhasil masuk.' });
});

export const forgotPassword = run(validateEmailOnly, async (value, req, res) => {
  const data = await service.forgotPassword(value);
  ok(res, data, { message: 'Tautan atur ulang dikirim bila email terdaftar.' });
});

export const resetPassword = run(validateResetPassword, async (value, req, res) => {
  const data = await service.resetPassword(value);
  ok(res, data, { message: 'Kata sandi diperbarui. Silakan masuk.' });
});

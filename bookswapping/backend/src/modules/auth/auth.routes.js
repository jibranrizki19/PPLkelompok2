import { Router } from 'express';
import * as c from './auth.controller.js';
import { loginLimiter, otpLimiter, registerLimiter } from '../../middleware/rateLimit.js';

const router = Router();
router.post('/register', registerLimiter, c.register);
router.post('/verify-otp', otpLimiter, c.verifyOtp);
router.post('/resend-otp', otpLimiter, c.resendOtp);
router.post('/login', loginLimiter, c.login);
router.post('/forgot-password', otpLimiter, c.forgotPassword);
router.post('/reset-password', otpLimiter, c.resetPassword);
export default router;

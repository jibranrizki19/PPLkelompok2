import client, { unwrap } from './client.js';

export const register = (payload) => unwrap(client.post('/auth/register', payload));
export const verifyOtp = (payload) => unwrap(client.post('/auth/verify-otp', payload));
export const resendOtp = (payload) => unwrap(client.post('/auth/resend-otp', payload));
export const login = (payload) => unwrap(client.post('/auth/login', payload));
export const forgotPassword = (payload) => unwrap(client.post('/auth/forgot-password', payload));
export const resetPassword = (payload) => unwrap(client.post('/auth/reset-password', payload));
export const getMe = () => unwrap(client.get('/me'));

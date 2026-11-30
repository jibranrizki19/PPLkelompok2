import 'dotenv/config';

const required = (name) => {
  const value = process.env[name];
  if (value === undefined || value === '') {
    throw new Error(`Variabel lingkungan ${name} wajib diisi. Lihat backend/.env.example`);
  }
  return value;
};

const nodeEnv = process.env.NODE_ENV || 'development';
const jwtSecret = required('JWT_SECRET');
if (nodeEnv === 'production' && jwtSecret.length < 32) {
  throw new Error('JWT_SECRET pada produksi minimal 32 karakter.');
}

export const env = {
  nodeEnv,
  isProd: nodeEnv === 'production',
  port: Number(process.env.PORT || 4000),
  frontendUrl: process.env.FRONTEND_URL || 'http://localhost:5173',
  db: {
    host: process.env.DB_HOST || '127.0.0.1',
    port: Number(process.env.DB_PORT || 3306),
    user: process.env.DB_USER || 'root',
    password: process.env.DB_PASSWORD ?? '',
    database: process.env.DB_NAME || 'bookswapping',
  },
  jwt: { secret: jwtSecret, expiresIn: process.env.JWT_EXPIRES_IN || '1d' },
  // Aturan OTP sesuai DPPL: berlaku 10 menit, maksimal 5 percobaan, jeda kirim ulang 60 detik
  otp: { ttlMinutes: 10, maxAttempts: 5, resendSeconds: 60 },
  reset: { ttlMinutes: 30 },
  mail: {
    mode: process.env.MAIL_MODE || 'console',
    from: process.env.MAIL_FROM || 'BookSwapping <no-reply@bookswapping.local>',
    host: process.env.SMTP_HOST,
    port: Number(process.env.SMTP_PORT || 587),
    user: process.env.SMTP_USER,
    pass: process.env.SMTP_PASS,
  },
};

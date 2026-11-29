import app from './app.js';
import { env } from './config/env.js';
import { ping } from './config/db.js';

const server = app.listen(env.port, async () => {
  console.log(`API BookSwapping berjalan di http://localhost:${env.port} (${env.nodeEnv})`);
  try {
    await ping();
    console.log('Koneksi basis data berhasil.');
  } catch (err) {
    console.error('Koneksi basis data GAGAL:', err.message);
    console.error('Periksa DB_* pada backend/.env dan pastikan MySQL sudah berjalan (docker compose up -d).');
  }
});

const shutdown = () => server.close(() => process.exit(0));
process.on('SIGINT', shutdown);
process.on('SIGTERM', shutdown);

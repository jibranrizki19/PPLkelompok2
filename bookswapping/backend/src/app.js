import express from 'express';
import cors from 'cors';
import helmet from 'helmet';
import morgan from 'morgan';
import { env } from './config/env.js';
import { ping } from './config/db.js';
import { ok } from './utils/response.js';
import authRoutes from './modules/auth/auth.routes.js';
import userRoutes from './modules/users/user.routes.js';
import masterRoutes from './modules/master/master.routes.js';
import { notFoundHandler, errorHandler } from './middleware/errorHandler.js';

const app = express();

app.disable('x-powered-by');
app.use(helmet());
app.use(cors({ origin: env.frontendUrl, credentials: false }));
app.use(express.json({ limit: '1mb' }));
if (!env.isProd) app.use(morgan('dev'));

app.get('/api/health', async (req, res, next) => {
  try {
    await ping();
    ok(res, { status: 'ok', database: 'terhubung', waktu: new Date().toISOString() });
  } catch (err) {
    next(err);
  }
});

app.use('/api/auth', authRoutes);
app.use('/api/me', userRoutes);
app.use('/api', masterRoutes); // /api/jurusan, /api/kategori, /api/mata-kuliah, /api/meeting-points

// TODO Minggu 2: /api/me (PUT), /api/me/verifikasi-ktm, /api/books (lemari buku)
// TODO Minggu 3: /api/books (katalog), /api/wishlists, /api/notifications
// TODO Minggu 4-5: /api/transactions, /api/reports
// TODO Minggu 6: /api/admin/*

app.use(notFoundHandler);
app.use(errorHandler);

export default app;

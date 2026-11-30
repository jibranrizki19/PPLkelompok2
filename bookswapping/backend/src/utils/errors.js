/** Galat aplikasi yang aman ditampilkan kepada klien. */
export class AppError extends Error {
  constructor(status, message, { code = null, errors = null } = {}) {
    super(message);
    this.name = 'AppError';
    this.status = status;
    this.code = code;
    this.errors = errors;
  }
}

export const badRequest = (message, opts) => new AppError(400, message, opts);
export const unauthorized = (message = 'Silakan masuk terlebih dahulu.', opts) => new AppError(401, message, opts);
export const forbidden = (message = 'Anda tidak memiliki akses ke sumber daya ini.', opts) => new AppError(403, message, opts);
export const notFound = (message = 'Data tidak ditemukan.', opts) => new AppError(404, message, opts);
export const conflict = (message, opts) => new AppError(409, message, opts);
export const unprocessable = (message = 'Data yang dikirim belum valid.', errors) => new AppError(422, message, { errors });
export const tooManyRequests = (message, opts) => new AppError(429, message, opts);

import axios from 'axios';

export const TOKEN_KEY = 'bookswapping_token';

/** Galat API yang sudah dinormalisasi agar mudah ditampilkan di antarmuka. */
export class ApiError extends Error {
  constructor(message, { status = 0, code = null, errors = null } = {}) {
    super(message);
    this.name = 'ApiError';
    this.status = status;
    this.code = code;
    this.errors = errors; // { namaKolom: ['pesan', ...] }
  }
  /** Pesan galat pertama untuk satu kolom, atau ''. */
  field(name) {
    return this.errors?.[name]?.[0] || '';
  }
}

const client = axios.create({ baseURL: '/api', timeout: 15000 });

client.interceptors.request.use((config) => {
  const token = localStorage.getItem(TOKEN_KEY);
  if (token) config.headers.Authorization = `Bearer ${token}`;
  return config;
});

client.interceptors.response.use(
  (res) => res,
  (error) => {
    if (!error.response) {
      return Promise.reject(new ApiError('Tidak dapat terhubung ke server. Periksa koneksi internet Anda lalu coba lagi.', { code: 'NETWORK' }));
    }
    const { status, data } = error.response;
    // Sesi berakhir pada endpoint terproteksi: bersihkan token dan beri sinyal ke aplikasi.
    if (status === 401 && data?.code === 'TOKEN_INVALID') {
      localStorage.removeItem(TOKEN_KEY);
      window.dispatchEvent(new Event('auth:expired'));
    }
    return Promise.reject(new ApiError(data?.message || 'Terjadi kesalahan. Silakan coba lagi.', { status, code: data?.code, errors: data?.errors }));
  },
);

/** Mengambil bagian `data` dari respons standar { success, data, meta }. */
export const unwrap = (promise) => promise.then((res) => res.data);

export default client;

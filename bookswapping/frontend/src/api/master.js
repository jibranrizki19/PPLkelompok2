import client, { unwrap } from './client.js';

export const getJurusan = () => unwrap(client.get('/jurusan')).then((r) => r.data);
export const getKategori = () => unwrap(client.get('/kategori')).then((r) => r.data);
export const getMataKuliah = (jurusanId) =>
  unwrap(client.get('/mata-kuliah', { params: jurusanId ? { jurusan_id: jurusanId } : {} })).then((r) => r.data);
export const getMeetingPoints = () => unwrap(client.get('/meeting-points')).then((r) => r.data);

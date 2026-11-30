import { select } from '../../config/db.js';

export const listJurusan = () => select('SELECT id, nama_jurusan FROM jurusan ORDER BY nama_jurusan');
export const listKategori = () => select('SELECT id, nama_kategori, deskripsi, jurusan_id FROM kategori ORDER BY nama_kategori');
export const listMataKuliah = (jurusanId) =>
  jurusanId
    ? select('SELECT id, jurusan_id, kode_mk, nama_mk, semester FROM mata_kuliah WHERE jurusan_id = ? ORDER BY semester, nama_mk', [jurusanId])
    : select('SELECT id, jurusan_id, kode_mk, nama_mk, semester FROM mata_kuliah ORDER BY jurusan_id, semester, nama_mk');
export const listMeetingPoints = () =>
  select('SELECT id, nama_lokasi, keterangan FROM meeting_points WHERE aktif = 1 ORDER BY nama_lokasi');

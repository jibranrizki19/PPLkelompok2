-- BookSwapping v1 - Skrip DDL (MySQL 8 / InnoDB)
-- Urutan pembuatan tabel mengikuti ketergantungan foreign key.
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE jurusan (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_jurusan VARCHAR(100) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT uq_jurusan_nama UNIQUE (nama_jurusan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE mata_kuliah (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  jurusan_id BIGINT UNSIGNED NOT NULL,
  kode_mk VARCHAR(20) NULL,
  nama_mk VARCHAR(150) NOT NULL,
  semester TINYINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT uq_mk_jurusan_nama UNIQUE (jurusan_id, nama_mk),
  CONSTRAINT fk_mata_kuliah_jurusan_id FOREIGN KEY (jurusan_id)
    REFERENCES jurusan (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE kategori (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_kategori VARCHAR(100) NOT NULL,
  deskripsi VARCHAR(255) NULL,
  jurusan_id BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT uq_kategori_nama UNIQUE (nama_kategori),
  CONSTRAINT fk_kategori_jurusan_id FOREIGN KEY (jurusan_id)
    REFERENCES jurusan (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  no_whatsapp VARCHAR(20) NOT NULL,
  jurusan_id BIGINT UNSIGNED NOT NULL,
  foto_profil_url VARCHAR(255) NULL,
  nim VARCHAR(20) NULL,
  peran VARCHAR(10) NOT NULL DEFAULT 'mahasiswa',
  status_verifikasi VARCHAR(15) NOT NULL DEFAULT 'belum',
  email_terverifikasi_pada DATETIME NULL,
  status_akun VARCHAR(10) NOT NULL DEFAULT 'aktif',
  alasan_blokir VARCHAR(255) NULL,
  rating_rata DECIMAL(3,2) NOT NULL DEFAULT 0,
  jumlah_rating INT UNSIGNED NOT NULL DEFAULT 0,
  terakhir_login DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT uq_users_email UNIQUE (email),
  CONSTRAINT uq_users_nim UNIQUE (nim),
  CONSTRAINT chk_users_peran CHECK (peran IN ('mahasiswa','admin')),
  CONSTRAINT chk_users_verif CHECK (status_verifikasi IN ('belum','menunggu','terverifikasi','ditolak')),
  CONSTRAINT chk_users_akun CHECK (status_akun IN ('aktif','diblokir')),
  CONSTRAINT fk_users_jurusan_id FOREIGN KEY (jurusan_id)
    REFERENCES jurusan (id),
  INDEX idx_users_status (status_akun, peran)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE otp_codes (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  tujuan VARCHAR(20) NOT NULL,
  kode_hash VARCHAR(255) NOT NULL,
  kedaluwarsa_pada DATETIME NOT NULL,
  percobaan TINYINT UNSIGNED NOT NULL DEFAULT 0,
  terpakai TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT chk_otp_tujuan CHECK (tujuan IN ('verifikasi_email','reset_password')),
  CONSTRAINT fk_otp_codes_user_id FOREIGN KEY (user_id)
    REFERENCES users (id) ON DELETE CASCADE,
  INDEX idx_otp_user (user_id, tujuan, terpakai),
  INDEX idx_otp_exp (kedaluwarsa_pada)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE verifikasi_ktm (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  nim VARCHAR(20) NOT NULL,
  foto_ktm_url VARCHAR(255) NOT NULL,
  foto_public_id VARCHAR(255) NULL,
  status VARCHAR(15) NOT NULL DEFAULT 'menunggu',
  alasan_penolakan VARCHAR(255) NULL,
  diperiksa_oleh BIGINT UNSIGNED NULL,
  diperiksa_pada DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT chk_vktm_status CHECK (status IN ('menunggu','disetujui','ditolak')),
  CONSTRAINT fk_verifikasi_ktm_user_id FOREIGN KEY (user_id)
    REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_verifikasi_ktm_diperiksa_oleh FOREIGN KEY (diperiksa_oleh)
    REFERENCES users (id) ON DELETE SET NULL,
  INDEX idx_vktm_antrean (status, created_at),
  INDEX idx_vktm_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE books (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  judul VARCHAR(200) NOT NULL,
  pengarang VARCHAR(150) NOT NULL,
  penerbit VARCHAR(150) NULL,
  tahun_terbit SMALLINT UNSIGNED NULL,
  isbn VARCHAR(20) NULL,
  deskripsi_kondisi TEXT NOT NULL,
  kondisi VARCHAR(15) NOT NULL DEFAULT 'baik',
  kategori_id BIGINT UNSIGNED NOT NULL,
  jurusan_id BIGINT UNSIGNED NOT NULL,
  mata_kuliah_id BIGINT UNSIGNED NULL,
  tipe_penawaran VARCHAR(10) NOT NULL,
  status VARCHAR(15) NOT NULL DEFAULT 'tersedia',
  disembunyikan TINYINT(1) NOT NULL DEFAULT 0,
  alasan_disembunyikan VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT chk_books_tipe CHECK (tipe_penawaran IN ('barter','hibah')),
  CONSTRAINT chk_books_status CHECK (status IN ('tersedia','dalam_proses','selesai')),
  CONSTRAINT chk_books_kondisi CHECK (kondisi IN ('baru','baik','cukup','rusak_ringan')),
  CONSTRAINT fk_books_user_id FOREIGN KEY (user_id)
    REFERENCES users (id),
  CONSTRAINT fk_books_kategori_id FOREIGN KEY (kategori_id)
    REFERENCES kategori (id),
  CONSTRAINT fk_books_jurusan_id FOREIGN KEY (jurusan_id)
    REFERENCES jurusan (id),
  CONSTRAINT fk_books_mata_kuliah_id FOREIGN KEY (mata_kuliah_id)
    REFERENCES mata_kuliah (id) ON DELETE SET NULL,
  INDEX idx_books_cari (status, tipe_penawaran, jurusan_id),
  INDEX idx_books_judul (judul),
  INDEX idx_books_pengarang (pengarang),
  INDEX idx_books_pemilik (user_id, status),
  INDEX idx_books_mk (mata_kuliah_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE book_photos (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  book_id BIGINT UNSIGNED NOT NULL,
  foto_url VARCHAR(255) NOT NULL,
  foto_public_id VARCHAR(255) NULL,
  urutan TINYINT UNSIGNED NOT NULL DEFAULT 1,
  is_utama TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT uq_photo_urutan UNIQUE (book_id, urutan),
  CONSTRAINT chk_photo_urutan CHECK (urutan BETWEEN 1 AND 3),
  CONSTRAINT fk_book_photos_book_id FOREIGN KEY (book_id)
    REFERENCES books (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE wishlists (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  judul_dicari VARCHAR(200) NOT NULL,
  pengarang VARCHAR(150) NULL,
  kategori_id BIGINT UNSIGNED NULL,
  mata_kuliah_id BIGINT UNSIGNED NULL,
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_wishlists_user_id FOREIGN KEY (user_id)
    REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_wishlists_kategori_id FOREIGN KEY (kategori_id)
    REFERENCES kategori (id) ON DELETE SET NULL,
  CONSTRAINT fk_wishlists_mata_kuliah_id FOREIGN KEY (mata_kuliah_id)
    REFERENCES mata_kuliah (id) ON DELETE SET NULL,
  INDEX idx_wish_user (user_id, aktif),
  INDEX idx_wish_judul (judul_dicari)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE wishlist_matches (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  wishlist_id BIGINT UNSIGNED NOT NULL,
  book_id BIGINT UNSIGNED NOT NULL,
  notified_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT uq_match UNIQUE (wishlist_id, book_id),
  CONSTRAINT fk_wishlist_matches_wishlist_id FOREIGN KEY (wishlist_id)
    REFERENCES wishlists (id) ON DELETE CASCADE,
  CONSTRAINT fk_wishlist_matches_book_id FOREIGN KEY (book_id)
    REFERENCES books (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE meeting_points (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_lokasi VARCHAR(150) NOT NULL,
  keterangan VARCHAR(255) NULL,
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT uq_mp_nama UNIQUE (nama_lokasi),
  INDEX idx_mp_aktif (aktif)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE transactions (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  jenis VARCHAR(10) NOT NULL,
  book_id BIGINT UNSIGNED NOT NULL,
  pemohon_id BIGINT UNSIGNED NOT NULL,
  pemilik_id BIGINT UNSIGNED NOT NULL,
  book_tukar_id BIGINT UNSIGNED NULL,
  meeting_point_id BIGINT UNSIGNED NULL,
  pesan_pemohon VARCHAR(500) NULL,
  status VARCHAR(15) NOT NULL DEFAULT 'menunggu',
  alasan_penolakan VARCHAR(255) NULL,
  dibatalkan_oleh BIGINT UNSIGNED NULL,
  alasan_pembatalan VARCHAR(255) NULL,
  konfirmasi_pemohon TINYINT(1) NOT NULL DEFAULT 0,
  konfirmasi_pemilik TINYINT(1) NOT NULL DEFAULT 0,
  disetujui_pada DATETIME NULL,
  selesai_pada DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT chk_trx_jenis CHECK (jenis IN ('hibah','barter')),
  CONSTRAINT chk_trx_status CHECK (status IN ('menunggu','disetujui','ditolak','dibatalkan','selesai')),
  CONSTRAINT chk_trx_pihak CHECK (pemohon_id <> pemilik_id),
  CONSTRAINT chk_trx_barter CHECK (jenis = 'barter' OR book_tukar_id IS NULL),
  CONSTRAINT fk_transactions_book_id FOREIGN KEY (book_id)
    REFERENCES books (id),
  CONSTRAINT fk_transactions_pemohon_id FOREIGN KEY (pemohon_id)
    REFERENCES users (id),
  CONSTRAINT fk_transactions_pemilik_id FOREIGN KEY (pemilik_id)
    REFERENCES users (id),
  CONSTRAINT fk_transactions_book_tukar_id FOREIGN KEY (book_tukar_id)
    REFERENCES books (id),
  CONSTRAINT fk_transactions_meeting_point_id FOREIGN KEY (meeting_point_id)
    REFERENCES meeting_points (id) ON DELETE SET NULL,
  CONSTRAINT fk_transactions_dibatalkan_oleh FOREIGN KEY (dibatalkan_oleh)
    REFERENCES users (id) ON DELETE SET NULL,
  INDEX idx_trx_pemohon (pemohon_id, status),
  INDEX idx_trx_pemilik (pemilik_id, status),
  INDEX idx_trx_book (book_id, status),
  INDEX idx_trx_selesai (status, jenis, selesai_pada)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE transaction_offers (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  transaction_id BIGINT UNSIGNED NOT NULL,
  book_id BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT uq_offer UNIQUE (transaction_id, book_id),
  CONSTRAINT fk_transaction_offers_transaction_id FOREIGN KEY (transaction_id)
    REFERENCES transactions (id) ON DELETE CASCADE,
  CONSTRAINT fk_transaction_offers_book_id FOREIGN KEY (book_id)
    REFERENCES books (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE transaction_logs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  transaction_id BIGINT UNSIGNED NOT NULL,
  status_lama VARCHAR(15) NULL,
  status_baru VARCHAR(15) NOT NULL,
  diubah_oleh BIGINT UNSIGNED NULL,
  catatan VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_transaction_logs_transaction_id FOREIGN KEY (transaction_id)
    REFERENCES transactions (id) ON DELETE CASCADE,
  CONSTRAINT fk_transaction_logs_diubah_oleh FOREIGN KEY (diubah_oleh)
    REFERENCES users (id) ON DELETE SET NULL,
  INDEX idx_tlog_trx (transaction_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE ratings (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  transaction_id BIGINT UNSIGNED NOT NULL,
  pemberi_id BIGINT UNSIGNED NOT NULL,
  penerima_id BIGINT UNSIGNED NOT NULL,
  bintang TINYINT UNSIGNED NOT NULL,
  ulasan VARCHAR(500) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT uq_rating UNIQUE (transaction_id, pemberi_id),
  CONSTRAINT chk_rating_bintang CHECK (bintang BETWEEN 1 AND 5),
  CONSTRAINT chk_rating_pihak CHECK (pemberi_id <> penerima_id),
  CONSTRAINT fk_ratings_transaction_id FOREIGN KEY (transaction_id)
    REFERENCES transactions (id) ON DELETE CASCADE,
  CONSTRAINT fk_ratings_pemberi_id FOREIGN KEY (pemberi_id)
    REFERENCES users (id),
  CONSTRAINT fk_ratings_penerima_id FOREIGN KEY (penerima_id)
    REFERENCES users (id),
  INDEX idx_rating_penerima (penerima_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reports (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  pelapor_id BIGINT UNSIGNED NOT NULL,
  book_id BIGINT UNSIGNED NOT NULL,
  kategori_laporan VARCHAR(15) NOT NULL DEFAULT 'lainnya',
  alasan TEXT NOT NULL,
  status VARCHAR(10) NOT NULL DEFAULT 'baru',
  ditangani_oleh BIGINT UNSIGNED NULL,
  catatan_admin VARCHAR(255) NULL,
  ditangani_pada DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT chk_rep_status CHECK (status IN ('baru','ditinjau','ditindak','ditolak')),
  CONSTRAINT chk_rep_kat CHECK (kategori_laporan IN ('spam','tidak_layak','penipuan','lainnya')),
  CONSTRAINT fk_reports_pelapor_id FOREIGN KEY (pelapor_id)
    REFERENCES users (id),
  CONSTRAINT fk_reports_book_id FOREIGN KEY (book_id)
    REFERENCES books (id) ON DELETE CASCADE,
  CONSTRAINT fk_reports_ditangani_oleh FOREIGN KEY (ditangani_oleh)
    REFERENCES users (id) ON DELETE SET NULL,
  INDEX idx_rep_status (status, created_at),
  INDEX idx_rep_book (book_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE notifications (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  jenis VARCHAR(15) NOT NULL,
  pesan VARCHAR(255) NOT NULL,
  tautan VARCHAR(255) NULL,
  dibaca TINYINT(1) NOT NULL DEFAULT 0,
  dibaca_pada DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT chk_notif_jenis CHECK (jenis IN ('auto_match','transaksi','verifikasi','moderasi','sistem')),
  CONSTRAINT fk_notifications_user_id FOREIGN KEY (user_id)
    REFERENCES users (id) ON DELETE CASCADE,
  INDEX idx_notif_user (user_id, dibaca, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE activity_logs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  admin_id BIGINT UNSIGNED NULL,
  aksi VARCHAR(50) NOT NULL,
  objek_tipe VARCHAR(30) NOT NULL,
  objek_id BIGINT UNSIGNED NULL,
  detail TEXT NULL,
  ip_address VARCHAR(45) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_activity_logs_admin_id FOREIGN KEY (admin_id)
    REFERENCES users (id) ON DELETE SET NULL,
  INDEX idx_alog_admin (admin_id, created_at),
  INDEX idx_alog_objek (objek_tipe, objek_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE OR REPLACE VIEW v_buku_tersedia AS
SELECT b.id, b.judul, b.pengarang, b.tipe_penawaran, b.kondisi, b.jurusan_id, b.mata_kuliah_id, b.kategori_id, b.created_at,
       u.id AS pemilik_id, u.nama AS pemilik, u.status_verifikasi, u.rating_rata
FROM books b
JOIN users u ON u.id = b.user_id
WHERE b.status = 'tersedia' AND b.disembunyikan = 0 AND u.status_akun = 'aktif';

CREATE OR REPLACE VIEW v_statistik_dashboard AS
SELECT
  (SELECT COUNT(*) FROM transactions WHERE jenis = 'hibah'  AND status = 'selesai') AS buku_terhibahkan,
  (SELECT COUNT(*) FROM transactions WHERE jenis = 'barter' AND status = 'selesai') AS barter_sukses,
  (SELECT COUNT(*) FROM users WHERE peran = 'mahasiswa' AND status_akun = 'aktif') AS pengguna_aktif,
  (SELECT COUNT(*) FROM verifikasi_ktm WHERE status = 'menunggu') AS antrean_ktm,
  (SELECT COUNT(*) FROM reports WHERE status = 'baru') AS laporan_baru;

CREATE OR REPLACE VIEW v_reputasi_pengguna AS
SELECT penerima_id AS user_id, ROUND(AVG(bintang), 2) AS rating_rata, COUNT(*) AS jumlah_rating
FROM ratings
GROUP BY penerima_id;

SET FOREIGN_KEY_CHECKS = 1;

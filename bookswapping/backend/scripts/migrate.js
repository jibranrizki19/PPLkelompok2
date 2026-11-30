/**
 * Penjalankan migrasi SQL sederhana.
 *   npm run db:migrate   -> menjalankan migrasi yang belum pernah dijalankan
 *   npm run db:fresh     -> HAPUS database lalu buat ulang (hanya untuk pengembangan!)
 * Berkas migrasi: database/migrations/NNN_nama.sql (dijalankan berurutan menurut nama).
 */
import { readdir, readFile } from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import mysql from 'mysql2/promise';
import { env } from '../src/config/env.js';

const dir = path.join(path.dirname(fileURLToPath(import.meta.url)), '..', 'database', 'migrations');
const fresh = process.argv.includes('--fresh');
const dbName = env.db.database;

if (!/^[A-Za-z0-9_]+$/.test(dbName)) throw new Error('DB_NAME hanya boleh berisi huruf, angka, dan garis bawah.');
if (fresh && env.isProd) throw new Error('--fresh dilarang pada NODE_ENV=production.');

const base = { host: env.db.host, port: env.db.port, user: env.db.user, password: env.db.password, multipleStatements: true, charset: 'utf8mb4' };

const admin = await mysql.createConnection(base);
if (fresh) {
  console.log(`[fresh] Menghapus database ${dbName} ...`);
  await admin.query(`DROP DATABASE IF EXISTS \`${dbName}\``);
}
await admin.query(`CREATE DATABASE IF NOT EXISTS \`${dbName}\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci`);
await admin.end();

const conn = await mysql.createConnection({ ...base, database: dbName });
await conn.query(`CREATE TABLE IF NOT EXISTS schema_migrations (
  name VARCHAR(190) NOT NULL PRIMARY KEY,
  applied_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB`);

const [doneRows] = await conn.query('SELECT name FROM schema_migrations');
const done = new Set(doneRows.map((r) => r.name));
const files = (await readdir(dir)).filter((f) => f.endsWith('.sql')).sort();

let applied = 0;
for (const file of files) {
  if (done.has(file)) continue;
  console.log(`Menjalankan ${file} ...`);
  const sql = await readFile(path.join(dir, file), 'utf8');
  try {
    await conn.query(sql);
    await conn.query('INSERT INTO schema_migrations (name) VALUES (?)', [file]);
    applied += 1;
  } catch (err) {
    console.error(`GAGAL pada ${file}: ${err.message}`);
    console.error('Perbaiki berkas migrasi, lalu jalankan: npm run db:fresh');
    await conn.end();
    process.exit(1);
  }
}
console.log(applied ? `Selesai. ${applied} migrasi dijalankan.` : 'Basis data sudah mutakhir.');
await conn.end();

import mysql from 'mysql2/promise';
import { env } from './env.js';

export const pool = mysql.createPool({
  host: env.db.host,
  port: env.db.port,
  user: env.db.user,
  password: env.db.password,
  database: env.db.database,
  waitForConnections: true,
  connectionLimit: 10,
  dateStrings: true, // DATETIME dikembalikan sebagai string agar tidak bergeser zona waktu
  charset: 'utf8mb4',
});

/** Menjalankan SELECT dan mengembalikan array baris. */
export async function select(sql, params = [], conn = pool) {
  const [rows] = await conn.query(sql, params);
  return rows;
}

/** Menjalankan INSERT/UPDATE/DELETE dan mengembalikan { insertId, affectedRows }. */
export async function exec(sql, params = [], conn = pool) {
  const [result] = await conn.query(sql, params);
  return result;
}

/** Menjalankan beberapa operasi dalam satu transaksi (atomik). */
export async function withTransaction(work) {
  const conn = await pool.getConnection();
  try {
    await conn.beginTransaction();
    const result = await work(conn);
    await conn.commit();
    return result;
  } catch (err) {
    await conn.rollback();
    throw err;
  } finally {
    conn.release();
  }
}

export async function ping() {
  await pool.query('SELECT 1');
  return true;
}

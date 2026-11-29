import nodemailer from 'nodemailer';
import { env } from '../config/env.js';

let transporter = null;
function getTransporter() {
  if (!transporter) {
    transporter = nodemailer.createTransport({
      host: env.mail.host,
      port: env.mail.port,
      secure: env.mail.port === 465,
      auth: { user: env.mail.user, pass: env.mail.pass },
    });
  }
  return transporter;
}

async function send({ to, subject, text, html }) {
  if (env.mail.mode === 'console') {
    // Mode pengembangan: tampilkan isi email di terminal agar tidak perlu SMTP.
    console.log('\n================ EMAIL (mode console) ================');
    console.log(`Kepada : ${to}\nSubjek : ${subject}\n\n${text}`);
    console.log('======================================================\n');
    return { mode: 'console' };
  }
  return getTransporter().sendMail({ from: env.mail.from, to, subject, text, html });
}

const wrap = (title, bodyHtml) => `
<div style="font-family:Arial,Helvetica,sans-serif;max-width:480px;margin:auto;color:#0F172A">
  <h2 style="color:#0F766E;margin-bottom:4px">BookSwapping</h2>
  <h3 style="margin-top:0">${title}</h3>
  ${bodyHtml}
  <hr style="border:none;border-top:1px solid #CBD5E1;margin:24px 0">
  <p style="font-size:12px;color:#475569">Abaikan email ini bila Anda tidak merasa memintanya.</p>
</div>`;

export function sendOtpEmail({ to, nama, kode, ttlMinutes }) {
  const text = `Halo ${nama},\n\nKode verifikasi BookSwapping Anda: ${kode}\nKode berlaku ${ttlMinutes} menit. Jangan bagikan kode ini kepada siapa pun.`;
  const html = wrap('Verifikasi Email', `
    <p>Halo ${nama},</p>
    <p>Gunakan kode berikut untuk memverifikasi email Anda:</p>
    <p style="font-size:32px;letter-spacing:8px;font-weight:bold;color:#0F766E">${kode}</p>
    <p>Kode berlaku ${ttlMinutes} menit. Jangan bagikan kode ini kepada siapa pun.</p>`);
  return send({ to, subject: 'Kode verifikasi BookSwapping', text, html });
}

export function sendResetEmail({ to, nama, link, ttlMinutes }) {
  const text = `Halo ${nama},\n\nKami menerima permintaan atur ulang kata sandi.\nBuka tautan berikut (berlaku ${ttlMinutes} menit):\n${link}`;
  const html = wrap('Atur Ulang Kata Sandi', `
    <p>Halo ${nama},</p>
    <p>Kami menerima permintaan atur ulang kata sandi. Klik tombol berikut (berlaku ${ttlMinutes} menit):</p>
    <p><a href="${link}" style="background:#0F766E;color:#fff;padding:10px 18px;border-radius:8px;text-decoration:none">Atur Ulang Kata Sandi</a></p>
    <p style="font-size:12px;word-break:break-all">${link}</p>`);
  return send({ to, subject: 'Atur ulang kata sandi BookSwapping', text, html });
}

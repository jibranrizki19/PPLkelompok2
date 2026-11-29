import { useEffect, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import * as authApi from '../api/auth.js';
import { getJurusan } from '../api/master.js';
import FormField from '../components/ui/FormField.jsx';
import PasswordField from '../components/ui/PasswordField.jsx';
import Button from '../components/ui/Button.jsx';
import Alert from '../components/ui/Alert.jsx';
import { rules, confirmRule, hasAny } from '../utils/validators.js';

const INITIAL = { nama: '', email: '', no_whatsapp: '', jurusan_id: '', password: '', konfirmasi_password: '' };

/** UI-02 Registrasi (UC-01, F-01). */
export default function RegisterPage() {
  const navigate = useNavigate();
  const [form, setForm] = useState(INITIAL);
  const [errors, setErrors] = useState({});
  const [agree, setAgree] = useState(false);
  const [jurusan, setJurusan] = useState([]);
  const [loading, setLoading] = useState(false);
  const [formError, setFormError] = useState('');

  useEffect(() => { getJurusan().then(setJurusan).catch(() => setFormError('Daftar jurusan gagal dimuat. Muat ulang halaman.')); }, []);

  const validateField = (name, value, all = form) => {
    if (name === 'konfirmasi_password') return confirmRule(all.password, value);
    return rules[name] ? rules[name](value) : '';
  };

  const handleChange = (e) => {
    const { name, value } = e.target;
    setForm((f) => ({ ...f, [name]: value }));
    if (errors[name]) setErrors((er) => ({ ...er, [name]: '' }));
  };
  const handleBlur = (e) => {
    const { name, value } = e.target;
    setErrors((er) => ({ ...er, [name]: validateField(name, value) }));
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setFormError('');
    const next = {};
    Object.keys(INITIAL).forEach((k) => { next[k] = validateField(k, form[k]); });
    if (!agree) next.agree = 'Anda harus menyetujui ketentuan penggunaan.';
    setErrors(next);
    if (hasAny(next)) return;

    setLoading(true);
    try {
      const res = await authApi.register(form);
      navigate('/verifikasi-email', { state: { email: res.data.email, emailTerkirim: res.data.email_terkirim } });
    } catch (err) {
      if (err.errors) setErrors((er) => ({ ...er, ...Object.fromEntries(Object.entries(err.errors).map(([k, v]) => [k, v[0]])) }));
      setFormError(err.message);
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="mx-auto max-w-lg rounded-card border border-slate-300 bg-white p-6 shadow-sm">
      <h1 className="text-center text-3xl font-semibold">Buat Akun BookSwapping</h1>
      <p className="mt-1 text-center text-sm text-slate-600">Gunakan email aktif (Gmail, Yahoo, dan lainnya).</p>

      <form onSubmit={handleSubmit} noValidate className="mt-6 space-y-4">
        {formError && <Alert tone="danger">{formError}</Alert>}
        <FormField label="Nama lengkap" name="nama" value={form.nama} onChange={handleChange} onBlur={handleBlur} error={errors.nama} required autoComplete="name" placeholder="Contoh: Dina Rahayu" />
        <FormField label="Email" name="email" type="email" value={form.email} onChange={handleChange} onBlur={handleBlur} error={errors.email} required autoComplete="email" inputMode="email" placeholder="nama@gmail.com" />
        <div className="grid gap-4 sm:grid-cols-2">
          <FormField label="Nomor WhatsApp" name="no_whatsapp" type="tel" value={form.no_whatsapp} onChange={handleChange} onBlur={handleBlur} error={errors.no_whatsapp} required autoComplete="tel" inputMode="tel" placeholder="08xxxxxxxxxx" />
          <FormField as="select" label="Jurusan" name="jurusan_id" value={form.jurusan_id} onChange={handleChange} onBlur={handleBlur} error={errors.jurusan_id} required>
            <option value="">Pilih jurusan</option>
            {jurusan.map((j) => <option key={j.id} value={j.id}>{j.nama_jurusan}</option>)}
          </FormField>
        </div>
        <PasswordField label="Kata sandi" name="password" value={form.password} onChange={handleChange} onBlur={handleBlur} error={errors.password} required autoComplete="new-password" hint="Minimal 8 karakter, memuat huruf dan angka." />
        <PasswordField label="Konfirmasi kata sandi" name="konfirmasi_password" value={form.konfirmasi_password} onChange={handleChange} onBlur={handleBlur} error={errors.konfirmasi_password} required autoComplete="new-password" />

        <div>
          <label className="flex items-start gap-2 text-sm text-slate-700">
            <input type="checkbox" checked={agree} onChange={(e) => { setAgree(e.target.checked); setErrors((er) => ({ ...er, agree: '' })); }} className="mt-1 h-4 w-4 rounded border-slate-300 text-primary" />
            <span>Saya setuju dengan ketentuan penggunaan BookSwapping.</span>
          </label>
          {errors.agree && <p role="alert" className="mt-1 text-sm text-danger">{errors.agree}</p>}
        </div>

        <Button type="submit" fullWidth loading={loading}>Daftar</Button>
        <p className="text-center text-sm text-slate-600">Sudah punya akun? <Link to="/masuk" className="font-semibold text-primary">Masuk</Link></p>
      </form>
    </div>
  );
}

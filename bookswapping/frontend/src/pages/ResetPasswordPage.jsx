import { useState } from 'react';
import { Link, useNavigate, useSearchParams } from 'react-router-dom';
import * as authApi from '../api/auth.js';
import PasswordField from '../components/ui/PasswordField.jsx';
import Button from '../components/ui/Button.jsx';
import Alert from '../components/ui/Alert.jsx';
import { rules, confirmRule, hasAny } from '../utils/validators.js';

/** UI-04 Halaman atur ulang: membuka tautan dari email (?uid=...&token=...). */
export default function ResetPasswordPage() {
  const [params] = useSearchParams();
  const navigate = useNavigate();
  const uid = params.get('uid');
  const token = params.get('token');
  const [form, setForm] = useState({ password: '', konfirmasi_password: '' });
  const [errors, setErrors] = useState({});
  const [formError, setFormError] = useState('');
  const [loading, setLoading] = useState(false);

  if (!uid || !token) {
    return (
      <div className="mx-auto max-w-md">
        <Alert tone="danger">Tautan atur ulang tidak valid. <Link to="/lupa-kata-sandi" className="font-semibold underline">Minta tautan baru</Link>.</Alert>
      </div>
    );
  }

  const submit = async (e) => {
    e.preventDefault();
    setFormError('');
    const next = { password: rules.password(form.password), konfirmasi_password: confirmRule(form.password, form.konfirmasi_password) };
    setErrors(next);
    if (hasAny(next)) return;
    setLoading(true);
    try {
      await authApi.resetPassword({ uid: Number(uid), token, ...form });
      navigate('/masuk', { replace: true, state: { message: 'Kata sandi diperbarui. Silakan masuk.' } });
    } catch (err) {
      setFormError(err.message);
    } finally {
      setLoading(false);
    }
  };

  const change = (e) => { setForm((f) => ({ ...f, [e.target.name]: e.target.value })); setErrors((er) => ({ ...er, [e.target.name]: '' })); };

  return (
    <div className="mx-auto max-w-md rounded-card border border-slate-300 bg-white p-6 shadow-sm">
      <h1 className="text-3xl font-semibold">Buat Kata Sandi Baru</h1>
      <form onSubmit={submit} noValidate className="mt-6 space-y-4">
        {formError && <Alert tone="danger">{formError} <Link to="/lupa-kata-sandi" className="font-semibold underline">Minta tautan baru</Link></Alert>}
        <PasswordField label="Kata sandi baru" name="password" value={form.password} onChange={change} error={errors.password} required autoComplete="new-password" hint="Minimal 8 karakter, memuat huruf dan angka." />
        <PasswordField label="Konfirmasi kata sandi baru" name="konfirmasi_password" value={form.konfirmasi_password} onChange={change} error={errors.konfirmasi_password} required autoComplete="new-password" />
        <Button type="submit" fullWidth loading={loading}>Simpan Kata Sandi</Button>
      </form>
    </div>
  );
}

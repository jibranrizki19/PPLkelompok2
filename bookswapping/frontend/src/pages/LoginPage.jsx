import { useEffect, useState } from 'react';
import { Link, useLocation, useNavigate } from 'react-router-dom';
import * as authApi from '../api/auth.js';
import { useAuth } from '../context/AuthContext.jsx';
import FormField from '../components/ui/FormField.jsx';
import PasswordField from '../components/ui/PasswordField.jsx';
import Button from '../components/ui/Button.jsx';
import Alert from '../components/ui/Alert.jsx';
import { rules, hasAny } from '../utils/validators.js';

/** UI-04 Login (UC-03, F-02). */
export default function LoginPage() {
  const navigate = useNavigate();
  const location = useLocation();
  const { user, signIn } = useAuth();
  const [form, setForm] = useState({ email: location.state?.email || '', password: '' });
  const [errors, setErrors] = useState({});
  const [formError, setFormError] = useState('');
  const [needVerify, setNeedVerify] = useState(false);
  const [loading, setLoading] = useState(false);

  const goHome = (u) => navigate(location.state?.from || (u.peran === 'admin' ? '/admin' : '/'), { replace: true });

  useEffect(() => { if (user) goHome(user); /* eslint-disable-next-line react-hooks/exhaustive-deps */ }, [user]);

  const handleChange = (e) => {
    setForm((f) => ({ ...f, [e.target.name]: e.target.value }));
    setErrors((er) => ({ ...er, [e.target.name]: '' }));
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setFormError(''); setNeedVerify(false);
    const next = { email: rules.email(form.email), password: rules.loginPassword(form.password) };
    setErrors(next);
    if (hasAny(next)) return;

    setLoading(true);
    try {
      const res = await authApi.login(form);
      signIn(res.data.token, res.data.user);
      goHome(res.data.user);
    } catch (err) {
      if (err.code === 'EMAIL_NOT_VERIFIED') setNeedVerify(true);
      setFormError(err.message);
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="mx-auto max-w-md rounded-card border border-slate-300 bg-white p-6 shadow-sm">
      <h1 className="text-3xl font-semibold">Masuk</h1>
      <form onSubmit={handleSubmit} noValidate className="mt-6 space-y-4">
        {location.state?.message && <Alert tone="success">{location.state.message}</Alert>}
        {formError && (
          <Alert tone="danger">
            {formError}
            {needVerify && (
              <div className="mt-2">
                <Link to="/verifikasi-email" state={{ email: form.email.trim().toLowerCase() }} className="font-semibold underline">Masukkan kode verifikasi</Link>
              </div>
            )}
          </Alert>
        )}
        <FormField label="Email" name="email" type="email" value={form.email} onChange={handleChange} error={errors.email} required autoComplete="email" inputMode="email" placeholder="nama@gmail.com" />
        <PasswordField label="Kata sandi" name="password" value={form.password} onChange={handleChange} error={errors.password} required autoComplete="current-password" placeholder="Kata sandi Anda" />
        <div className="text-right"><Link to="/lupa-kata-sandi" className="text-sm font-semibold text-primary">Lupa kata sandi?</Link></div>
        <Button type="submit" fullWidth loading={loading}>Masuk</Button>
        <p className="text-center text-sm text-slate-600">Belum punya akun? <Link to="/daftar" className="font-semibold text-primary">Daftar</Link></p>
      </form>
    </div>
  );
}

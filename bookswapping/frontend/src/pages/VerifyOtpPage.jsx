import { useEffect, useState } from 'react';
import { Link, useLocation, useNavigate, useSearchParams } from 'react-router-dom';
import * as authApi from '../api/auth.js';
import OtpInput from '../components/ui/OtpInput.jsx';
import Button from '../components/ui/Button.jsx';
import Alert from '../components/ui/Alert.jsx';
import FormField from '../components/ui/FormField.jsx';
import { useToast } from '../context/ToastContext.jsx';
import { isEmail } from '../utils/validators.js';

const RESEND_SECONDS = 60;

const maskEmail = (email) => {
  const [name, domain] = String(email).split('@');
  if (!domain) return email;
  return `${name.slice(0, 1)}${'*'.repeat(Math.max(name.length - 1, 2))}@${domain}`;
};

/** UI-03 Verifikasi OTP (UC-02, F-01). */
export default function VerifyOtpPage() {
  const location = useLocation();
  const navigate = useNavigate();
  const [params] = useSearchParams();
  const toast = useToast();

  const initialEmail = location.state?.email || params.get('email') || '';
  const [email, setEmail] = useState(initialEmail);
  const [emailInput, setEmailInput] = useState('');
  const [kode, setKode] = useState('');
  const [error, setError] = useState('');
  const [info, setInfo] = useState(location.state?.emailTerkirim === false ? 'Email belum terkirim. Tekan Kirim ulang kode setelah hitung mundur selesai.' : '');
  const [loading, setLoading] = useState(false);
  const [seconds, setSeconds] = useState(RESEND_SECONDS);

  useEffect(() => {
    if (seconds <= 0) return undefined;
    const t = setTimeout(() => setSeconds((s) => s - 1), 1000);
    return () => clearTimeout(t);
  }, [seconds]);

  const verify = async (code) => {
    if (loading) return;
    setError(''); setLoading(true);
    try {
      await authApi.verifyOtp({ email, kode: code });
      toast.success('Akun aktif. Silakan masuk.');
      navigate('/masuk', { replace: true, state: { message: 'Akun aktif. Silakan masuk.', email } });
    } catch (err) {
      setError(err.message);
      setKode('');
    } finally {
      setLoading(false);
    }
  };

  const resend = async () => {
    setError(''); setInfo('');
    try {
      await authApi.resendOtp({ email });
      setSeconds(RESEND_SECONDS);
      setKode('');
      setInfo('Kode baru telah dikirim. Periksa email Anda.');
    } catch (err) {
      if (err.code === 'OTP_RESEND_WAIT') setSeconds(Number(err.errors?.retry_after?.[0]) || RESEND_SECONDS);
      setError(err.message);
    }
  };

  // Email tidak diketahui (halaman dibuka langsung): minta email dahulu.
  if (!email) {
    return (
      <div className="mx-auto max-w-md rounded-card border border-slate-300 bg-white p-6 shadow-sm">
        <h1 className="text-center text-3xl font-semibold">Verifikasi Email</h1>
        <form className="mt-6 space-y-4" onSubmit={(e) => { e.preventDefault(); if (isEmail(emailInput)) setEmail(emailInput.trim().toLowerCase()); else setError('Format email tidak valid.'); }}>
          {error && <Alert tone="danger">{error}</Alert>}
          <FormField label="Email yang didaftarkan" name="email" type="email" value={emailInput} onChange={(e) => setEmailInput(e.target.value)} required placeholder="nama@gmail.com" />
          <Button type="submit" fullWidth>Lanjut</Button>
        </form>
      </div>
    );
  }

  return (
    <div className="mx-auto max-w-md rounded-card border border-slate-300 bg-white p-6 text-center shadow-sm">
      <h1 className="text-3xl font-semibold">Verifikasi Email</h1>
      <p className="mt-1 text-sm text-slate-600">Kami mengirim kode 6 digit ke <strong>{maskEmail(email)}</strong>.</p>

      <div className="mt-6 space-y-4">
        {error && <Alert tone="danger" className="text-left">{error}</Alert>}
        {info && <Alert tone="info" className="text-left">{info}</Alert>}
        <OtpInput value={kode} onChange={setKode} onComplete={verify} disabled={loading} error={Boolean(error)} />
        <p className="text-sm text-slate-600" aria-live="polite">
          {seconds > 0 ? `Kirim ulang kode dalam 00:${String(seconds).padStart(2, '0')}` : 'Belum menerima kode?'}
        </p>
        <Button fullWidth loading={loading} disabled={kode.length !== 6} onClick={() => verify(kode)}>Verifikasi</Button>
        <Button variant="ghost" fullWidth disabled={seconds > 0} onClick={resend}>Kirim ulang kode</Button>
        <p className="text-sm text-slate-600">Salah email? <Link to="/daftar" className="font-semibold text-primary">Ganti email</Link></p>
      </div>
    </div>
  );
}

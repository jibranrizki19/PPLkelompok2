import { useState } from 'react';
import { Link } from 'react-router-dom';
import * as authApi from '../api/auth.js';
import FormField from '../components/ui/FormField.jsx';
import Button from '../components/ui/Button.jsx';
import Alert from '../components/ui/Alert.jsx';
import { rules } from '../utils/validators.js';

/** UI-04 Panel atur ulang kata sandi (UC-03, F-02). Pesan selalu sama agar tidak membocorkan email terdaftar. */
export default function ForgotPasswordPage() {
  const [email, setEmail] = useState('');
  const [error, setError] = useState('');
  const [done, setDone] = useState(false);
  const [loading, setLoading] = useState(false);

  const submit = async (e) => {
    e.preventDefault();
    const msg = rules.email(email);
    setError(msg);
    if (msg) return;
    setLoading(true);
    try {
      await authApi.forgotPassword({ email });
      setDone(true);
    } catch (err) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="mx-auto max-w-md rounded-card border border-slate-300 bg-white p-6 shadow-sm">
      <h1 className="text-3xl font-semibold">Atur Ulang Kata Sandi</h1>
      <p className="mt-1 text-sm text-slate-600">Masukkan email akun Anda. Kami mengirim tautan atur ulang bila email terdaftar.</p>
      <form onSubmit={submit} noValidate className="mt-6 space-y-4">
        {done && <Alert tone="success">Tautan dikirim bila email terdaftar. Periksa kotak masuk dan folder spam Anda.</Alert>}
        <FormField label="Email" name="email" type="email" value={email} onChange={(e) => { setEmail(e.target.value); setError(''); }} error={error} required placeholder="nama@gmail.com" />
        <Button type="submit" fullWidth loading={loading}>Kirim Tautan Atur Ulang</Button>
        <p className="text-center text-sm"><Link to="/masuk" className="font-semibold text-primary">Kembali ke halaman masuk</Link></p>
      </form>
    </div>
  );
}

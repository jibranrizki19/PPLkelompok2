import { useAuth } from '../context/AuthContext.jsx';
import Alert from '../components/ui/Alert.jsx';
import Button from '../components/ui/Button.jsx';
import EmptyState from '../components/ui/EmptyState.jsx';
import { Link } from 'react-router-dom';

/**
 * UI-01 Beranda dan Katalog Buku - KERANGKA MINGGU 1.
 * Katalog sungguhan (pencarian, filter, kartu buku, paginasi) dikerjakan pada Minggu 3.
 */
export default function HomePage() {
  const { user } = useAuth();
  return (
    <div>
      <section className="rounded-card bg-primary-light px-6 py-10 text-center">
        <h1 className="text-2xl font-semibold md:text-3xl">Temukan buku kuliah, gratis atau tukar</h1>
        <p className="mt-2 text-slate-700">Hibah dan barter buku bekas antar mahasiswa kampus.</p>
        <div className="mx-auto mt-5 flex max-w-xl gap-2">
          <input disabled aria-label="Cari buku" placeholder="Cari judul, pengarang, atau mata kuliah" className="min-h-[44px] flex-1 rounded-lg border border-slate-300 bg-white px-3 text-base placeholder:text-slate-500 disabled:cursor-not-allowed" />
          <Button disabled>Cari</Button>
        </div>
        {!user && (
          <div className="mt-5 flex justify-center gap-2">
            <Link to="/daftar"><Button>Daftar Gratis</Button></Link>
            <Link to="/masuk"><Button variant="secondary">Masuk</Button></Link>
          </div>
        )}
      </section>

      <div className="mt-6 space-y-4">
        {user && <Alert tone="success">Halo, {user.nama}! Anda berhasil masuk.</Alert>}
        <Alert tone="info" title="Kerangka Minggu 1">Katalog buku, pencarian, dan filter dikerjakan pada Minggu 3 (UI-01 dan UI-07).</Alert>
        <EmptyState title="Katalog segera hadir" description="Buku yang tersedia akan tampil di sini." />
      </div>
    </div>
  );
}

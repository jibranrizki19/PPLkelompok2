import { Outlet } from 'react-router-dom';
import Navbar from './Navbar.jsx';
import BottomNav from './BottomNav.jsx';
import { useAuth } from '../../context/AuthContext.jsx';

/** Kerangka halaman publik dan mahasiswa: navbar atas, konten, dan navigasi bawah (mobile). */
export default function PublicLayout() {
  const { user } = useAuth();
  return (
    <div className="flex min-h-screen flex-col">
      <Navbar />
      <main className={`mx-auto w-full max-w-6xl flex-1 px-4 py-6 md:px-6 ${user?.peran === 'mahasiswa' ? 'pb-24 md:pb-6' : ''}`}>
        <Outlet />
      </main>
      <footer className="border-t border-slate-300 bg-white py-4 text-center text-sm text-slate-600">
        &copy; 2026 BookSwapping - STMIK El Rahma
      </footer>
      {user?.peran === 'mahasiswa' && <BottomNav />}
    </div>
  );
}

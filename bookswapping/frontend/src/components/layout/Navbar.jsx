import { useState } from 'react';
import { Link, NavLink, useNavigate } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext.jsx';
import Button from '../ui/Button.jsx';

const MAHASISWA_LINKS = [
  { to: '/', label: 'Beranda', end: true },
  { to: '/lemari-buku', label: 'Lemari Buku' }, // Minggu 2
  { to: '/wishlist', label: 'Wishlist' }, // Minggu 3
  { to: '/transaksi', label: 'Transaksi' }, // Minggu 4
];

const linkClass = ({ isActive }) =>
  `px-1 py-2 text-sm font-medium border-b-2 ${isActive ? 'border-primary text-primary' : 'border-transparent text-slate-600 hover:text-slate-900'}`;

/** Bilah navigasi atas (Tabel 3.2 pada dokumen UI/UX). */
export default function Navbar() {
  const { user, logout } = useAuth();
  const navigate = useNavigate();
  const [open, setOpen] = useState(false);

  const handleLogout = () => { logout(); setOpen(false); navigate('/'); };

  return (
    <header className="sticky top-0 z-30 border-b border-slate-300 bg-white">
      <div className="mx-auto flex h-14 max-w-6xl items-center justify-between px-4 md:px-6">
        <Link to="/" className="text-lg font-semibold text-primary">BookSwapping</Link>

        {user?.peran === 'mahasiswa' && (
          <nav className="hidden gap-6 md:flex" aria-label="Navigasi utama">
            {MAHASISWA_LINKS.map((l) => <NavLink key={l.to} to={l.to} end={l.end} className={linkClass}>{l.label}</NavLink>)}
          </nav>
        )}

        <div className="flex items-center gap-2">
          {!user ? (
            <>
              <Link to="/masuk" className="hidden sm:block"><Button variant="secondary" size="sm">Masuk</Button></Link>
              <Link to="/daftar"><Button size="sm">Daftar</Button></Link>
            </>
          ) : (
            <div className="relative">
              <button type="button" onClick={() => setOpen((o) => !o)} aria-haspopup="menu" aria-expanded={open}
                className="flex min-h-[44px] items-center gap-2 rounded-lg px-2 text-sm font-medium">
                <span className="flex h-8 w-8 items-center justify-center rounded-full bg-slate-200 text-sm font-semibold">{user.nama?.[0]?.toUpperCase() || '?'}</span>
                <span className="hidden max-w-[8rem] truncate sm:block">{user.nama}</span>
              </button>
              {open && (
                <div role="menu" className="absolute right-0 mt-1 w-44 rounded-card border border-slate-300 bg-white py-1 shadow-sm">
                  {user.peran === 'admin' && <Link role="menuitem" to="/admin" onClick={() => setOpen(false)} className="block px-4 py-2 text-sm hover:bg-slate-50">Dashboard Admin</Link>}
                  {user.peran === 'mahasiswa' && <Link role="menuitem" to="/profil" onClick={() => setOpen(false)} className="block px-4 py-2 text-sm hover:bg-slate-50">Profil</Link>}
                  <button role="menuitem" type="button" onClick={handleLogout} className="block w-full px-4 py-2 text-left text-sm text-danger hover:bg-slate-50">Keluar</button>
                </div>
              )}
            </div>
          )}
        </div>
      </div>
    </header>
  );
}

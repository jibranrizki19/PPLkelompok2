import { NavLink } from 'react-router-dom';

const ITEMS = [
  { to: '/', label: 'Beranda', end: true },
  { to: '/lemari-buku', label: 'Lemari' },
  { to: '/wishlist', label: 'Wishlist' },
  { to: '/transaksi', label: 'Transaksi' },
  { to: '/profil', label: 'Profil' },
];

/** Navigasi bawah lima ikon, hanya tampil di ponsel untuk mahasiswa (dokumen UI/UX Subbab 3.2). */
export default function BottomNav() {
  return (
    <nav aria-label="Navigasi bawah" className="fixed inset-x-0 bottom-0 z-30 flex border-t border-slate-300 bg-white md:hidden">
      {ITEMS.map((it) => (
        <NavLink key={it.to} to={it.to} end={it.end}
          className={({ isActive }) => `flex min-h-[56px] flex-1 flex-col items-center justify-center gap-1 text-xs font-medium ${isActive ? 'text-primary' : 'text-slate-600'}`}>
          <span aria-hidden="true" className="h-2 w-2 rounded-full bg-current" />
          {it.label}
        </NavLink>
      ))}
    </nav>
  );
}

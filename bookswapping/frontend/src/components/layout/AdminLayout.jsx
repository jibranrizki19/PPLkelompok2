import { useState } from 'react';
import { Link, Outlet } from 'react-router-dom';
import AdminSidebar from './AdminSidebar.jsx';
import { useAuth } from '../../context/AuthContext.jsx';
import Button from '../ui/Button.jsx';

/** Kerangka area admin: sidebar tetap di desktop, menu hamburger di mobile. */
export default function AdminLayout() {
  const { user, logout } = useAuth();
  const [open, setOpen] = useState(false);
  return (
    <div className="min-h-screen md:flex">
      <aside className="hidden w-60 shrink-0 border-r border-slate-300 bg-white md:block">
        <div className="border-b border-slate-300 px-4 py-4 text-lg font-semibold text-primary">BookSwapping Admin</div>
        <AdminSidebar />
      </aside>
      <div className="flex-1">
        <header className="flex h-14 items-center justify-between border-b border-slate-300 bg-white px-4">
          <button type="button" className="min-h-[44px] px-2 font-semibold md:hidden" onClick={() => setOpen((o) => !o)} aria-expanded={open} aria-label="Buka menu admin">&#9776; Menu</button>
          <Link to="/" className="hidden text-sm text-slate-600 md:block">Lihat situs</Link>
          <div className="flex items-center gap-3 text-sm">
            <span className="text-slate-600">{user?.nama}</span>
            <Button variant="secondary" size="sm" onClick={logout}>Keluar</Button>
          </div>
        </header>
        {open && <div className="border-b border-slate-300 bg-white md:hidden"><AdminSidebar onNavigate={() => setOpen(false)} /></div>}
        <main className="p-4 md:p-6"><Outlet /></main>
      </div>
    </div>
  );
}

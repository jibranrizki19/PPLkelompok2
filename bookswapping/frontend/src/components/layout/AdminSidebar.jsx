import { NavLink } from 'react-router-dom';

const ITEMS = [
  { to: '/admin', label: 'Dashboard', end: true },
  { to: '/admin/verifikasi-ktm', label: 'Verifikasi KTM' }, // Minggu 6
  { to: '/admin/moderasi', label: 'Moderasi Konten' }, // Minggu 6
  { to: '/admin/meeting-point', label: 'Meeting Point' }, // Minggu 6
  { to: '/admin/user', label: 'User & Master' }, // Minggu 6
];

export default function AdminSidebar({ onNavigate }) {
  return (
    <nav aria-label="Menu admin" className="flex flex-col gap-1 p-3">
      {ITEMS.map((it) => (
        <NavLink key={it.to} to={it.to} end={it.end} onClick={onNavigate}
          className={({ isActive }) => `rounded-lg px-3 py-2.5 text-sm font-medium ${isActive ? 'bg-primary-light text-primary' : 'text-slate-600 hover:bg-slate-100'}`}>
          {it.label}
        </NavLink>
      ))}
    </nav>
  );
}

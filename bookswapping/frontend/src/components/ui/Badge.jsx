// Warna dan teks mengikuti Tabel 4.1 (kontras >= 4,5:1). Lencana selalu berisi teks, tidak hanya warna.
const TONES = {
  tersedia: 'bg-green-100 text-green-800',
  proses: 'bg-amber-100 text-amber-800',
  selesai: 'bg-slate-200 text-slate-700',
  hibah: 'bg-teal-100 text-teal-800',
  barter: 'bg-indigo-100 text-indigo-800',
  verified: 'bg-blue-100 text-blue-800',
  danger: 'bg-red-100 text-red-800',
};

export function Badge({ tone = 'selesai', children, className = '' }) {
  return <span className={`inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ${TONES[tone]} ${className}`}>{children}</span>;
}

const STATUS = {
  tersedia: ['tersedia', 'Tersedia'], dalam_proses: ['proses', 'Dalam Proses'], selesai: ['selesai', 'Selesai'],
  menunggu: ['proses', 'Menunggu'], disetujui: ['tersedia', 'Disetujui'], ditolak: ['danger', 'Ditolak'], dibatalkan: ['selesai', 'Dibatalkan'],
};
/** Status buku atau transaksi (nilai sama dengan yang disimpan di basis data). */
export function StatusBadge({ status }) {
  const [tone, label] = STATUS[status] || ['selesai', status];
  return <Badge tone={tone}>{label}</Badge>;
}

export const TypeBadge = ({ type }) => (type === 'barter' ? <Badge tone="barter">Barter</Badge> : <Badge tone="hibah">Hibah</Badge>);
export const VerifiedBadge = () => <Badge tone="verified">Terverifikasi</Badge>;

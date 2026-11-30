import Alert from '../components/ui/Alert.jsx';

/** UI-11 Dashboard Admin - KERANGKA MINGGU 1; isi statistik dikerjakan pada Minggu 6. */
export default function AdminHomePage() {
  const cards = ['Buku terhibahkan', 'Barter sukses', 'Pengguna aktif', 'Antrean KTM'];
  return (
    <div>
      <h1 className="text-3xl font-semibold">Dashboard</h1>
      <div className="mt-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
        {cards.map((c) => (
          <div key={c} className="rounded-card border border-slate-300 bg-white p-4">
            <p className="text-3xl font-semibold text-primary">-</p>
            <p className="text-sm text-slate-600">{c}</p>
          </div>
        ))}
      </div>
      <Alert tone="info" className="mt-4" title="Kerangka Minggu 1">Statistik, grafik, dan antrean admin dikerjakan pada Minggu 6.</Alert>
    </div>
  );
}

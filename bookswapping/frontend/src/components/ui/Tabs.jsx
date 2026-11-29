/**
 * Tab untuk memfilter daftar pada halaman yang sama (Lemari Buku, Transaksi, Notifikasi, ...).
 * items: [{ key, label, count? }]  value: key aktif  onChange(key)
 */
export default function Tabs({ items, value, onChange, label = 'Tab' }) {
  return (
    <div role="tablist" aria-label={label} className="flex gap-1 overflow-x-auto border-b border-slate-300">
      {items.map((it) => {
        const active = it.key === value;
        return (
          <button
            key={it.key}
            type="button"
            role="tab"
            aria-selected={active}
            onClick={() => onChange?.(it.key)}
            className={`-mb-px min-h-[44px] whitespace-nowrap border-b-2 px-4 text-sm font-medium ${active ? 'border-primary text-primary' : 'border-transparent text-slate-600 hover:text-slate-900'}`}
          >
            {it.label}
            {typeof it.count === 'number' && <span className="ml-1 text-slate-500">({it.count})</span>}
          </button>
        );
      })}
    </div>
  );
}

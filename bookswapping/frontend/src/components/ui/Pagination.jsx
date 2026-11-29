import { pageList } from '../../utils/pagination.js';

/** Paginasi (sistem desain Subbab 4.4): dipakai bila data lebih dari satu halaman. */
export default function Pagination({ page, totalPages, onChange }) {
  if (!totalPages || totalPages <= 1) return null;
  const btn = 'min-h-[44px] min-w-[44px] rounded-lg border px-3 text-sm font-medium';
  return (
    <nav aria-label="Halaman" className="mt-4 flex flex-wrap items-center justify-center gap-1">
      <button type="button" disabled={page <= 1} onClick={() => onChange(page - 1)} className={`${btn} border-slate-300 bg-white disabled:opacity-40`} aria-label="Halaman sebelumnya">&lsaquo;</button>
      {pageList(page, totalPages).map((n, i) => (n === '...'
        ? <span key={`gap-${i}`} className="px-1 text-slate-500" aria-hidden="true">&hellip;</span>
        : (
          <button key={n} type="button" onClick={() => onChange(n)} aria-current={n === page ? 'page' : undefined}
            className={`${btn} ${n === page ? 'border-primary bg-primary text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'}`}>{n}</button>
        )))}
      <button type="button" disabled={page >= totalPages} onClick={() => onChange(page + 1)} className={`${btn} border-slate-300 bg-white disabled:opacity-40`} aria-label="Halaman berikutnya">&rsaquo;</button>
    </nav>
  );
}

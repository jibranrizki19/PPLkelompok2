export default function EmptyState({ title, description, action = null }) {
  return (
    <div className="flex flex-col items-center rounded-card border border-slate-300 bg-white px-6 py-10 text-center">
      <div className="mb-4 flex h-16 w-24 items-center justify-center rounded-lg bg-slate-200 text-xs text-slate-600" aria-hidden="true">Ilustrasi</div>
      <h3 className="text-xl font-medium">{title}</h3>
      {description && <p className="mt-1 max-w-sm text-sm text-slate-600">{description}</p>}
      {action && <div className="mt-4">{action}</div>}
    </div>
  );
}

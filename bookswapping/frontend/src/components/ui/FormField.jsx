import { useId } from 'react';

const base = 'block w-full rounded-lg border bg-white px-3 py-2.5 text-base text-slate-900 placeholder:text-slate-500 disabled:bg-slate-100';

/**
 * Kolom isian dengan label, bantuan, dan pesan galat (sistem desain Subbab 4.4).
 * as: 'input' | 'select' | 'textarea'. Untuk select, berikan <option> sebagai children.
 */
export default function FormField({
  label, name, as = 'input', type = 'text', value, onChange, onBlur, error = '', hint = '',
  required = false, right = null, className = '', children, ...rest
}) {
  const id = useId();
  const describedBy = error ? `${id}-err` : hint ? `${id}-hint` : undefined;
  const props = {
    id, name, value, onChange, onBlur, required,
    'aria-invalid': error ? 'true' : 'false',
    'aria-describedby': describedBy,
    className: `${base} ${error ? 'border-danger' : 'border-slate-300'} ${right ? 'pr-20' : ''}`,
    ...rest,
  };
  let control;
  if (as === 'select') control = <select {...props}>{children}</select>;
  else if (as === 'textarea') control = <textarea rows={3} {...props} />;
  else control = <input type={type} {...props} />;

  return (
    <div className={className}>
      <label htmlFor={id} className="mb-1 block text-sm font-semibold text-slate-900">
        {label}{required && <span aria-hidden="true"> *</span>}
      </label>
      <div className="relative">
        {control}
        {right && <div className="absolute inset-y-0 right-2 flex items-center">{right}</div>}
      </div>
      {error ? (
        <p id={`${id}-err`} role="alert" className="mt-1 text-sm text-danger">{error}</p>
      ) : hint ? (
        <p id={`${id}-hint`} className="mt-1 text-sm text-slate-600">{hint}</p>
      ) : null}
    </div>
  );
}
